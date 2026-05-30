<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Show the payment page for a booking.
     */
    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        $booking->load(['schedule.ship', 'schedule.route', 'passengers']);

        return view('pages.pemesanan.pembayaran', compact('booking'));
    }

    /**
     * Store payment proof for a booking.
     */
    public function store(StorePaymentRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorize('view', $booking);

        if ($booking->payment) {
            return redirect()->route('pemesanan.sukses', $booking->booking_code)
                ->with('success', 'Bukti pembayaran sudah tersimpan dan menunggu verifikasi.');
        }

        $validated = $request->validated();

        $proofPath = $request->file('proof_image')->store('payment-proofs', 'public');

        Payment::create([
            'booking_id' => $booking->id,
            'method' => $validated['method'],
            'bank_name' => $validated['bank_name'] ?? null,
            'account_name' => $validated['account_name'],
            'account_number' => $validated['account_number'],
            'amount' => $booking->total_amount,
            'proof_image_path' => $proofPath,
            'status' => 'pending',
        ]);

        return redirect()->route('pemesanan.sukses', $booking->booking_code)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }
}
