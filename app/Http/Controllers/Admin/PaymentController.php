<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['booking.user', 'booking.schedule.route'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.pembayaran.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['booking.user', 'booking.schedule.ship', 'booking.schedule.route', 'booking.passengers']);

        return view('admin.pembayaran.show', compact('payment'));
    }

    /**
     * Verify (approve) a payment and generate tickets.
     */
    public function verify(Request $request, Payment $payment)
    {
        $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $payment) {
            $payment->update([
                'status' => 'verified',
                'admin_notes' => $request->admin_notes,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            $booking = $payment->booking;
            $booking->update(['status' => 'confirmed']);

            // Generate tickets for each passenger
            foreach ($booking->passengers as $passenger) {
                Ticket::create([
                    'booking_id' => $booking->id,
                    'passenger_id' => $passenger->id,
                    'ticket_code' => Ticket::generateTicketCode(),
                    'status' => 'active',
                ]);
            }
        });

        return redirect()->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran diverifikasi dan tiket berhasil diterbitkan.');
    }

    /**
     * Reject a payment.
     */
    public function reject(Request $request, Payment $payment)
    {
        $request->validate([
            'admin_notes' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $payment) {
            $payment->update([
                'status' => 'rejected',
                'admin_notes' => $request->admin_notes,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            $booking = $payment->booking;
            $booking->update(['status' => 'cancelled']);

            // Restore available seats
            $field = \App\Models\Schedule::getSeatsColumn($booking->ticket_class);
            $booking->schedule->increment($field, $booking->passenger_count);
        });

        return redirect()->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran ditolak dan kursi dikembalikan.');
    }
}
