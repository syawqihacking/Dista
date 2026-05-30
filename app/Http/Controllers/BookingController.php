<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Passenger;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Show the booking creation form.
     */
    public function create(Request $request): View
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
        ]);

        $schedule = Schedule::with(['ship', 'route'])->findOrFail($validated['schedule_id']);

        return view('pages.pemesanan.create', compact('schedule'));
    }

    /**
     * Store a new booking.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $schedule = Schedule::findOrFail($validated['schedule_id']);
        $ticketClass = $validated['ticket_class'];
        $passengerCount = count($validated['passengers']);

        $available = $schedule->getAvailableForClass($ticketClass);
        if ($passengerCount > $available) {
            return back()->withErrors(['passengers' => 'Kursi tidak mencukupi untuk kelas yang dipilih.'])->withInput();
        }

        $pricePerPerson = $schedule->getPriceForClass($ticketClass);
        $subtotal = $pricePerPerson * $passengerCount;
        $serviceFee = 15000;
        $totalAmount = $subtotal + $serviceFee;

        $booking = DB::transaction(function () use ($validated, $schedule, $ticketClass, $passengerCount, $subtotal, $serviceFee, $totalAmount) {
            $booking = Booking::create([
                'booking_code' => Booking::generateBookingCode(),
                'user_id' => auth()->id(),
                'schedule_id' => $schedule->id,
                'ticket_class' => $ticketClass,
                'passenger_count' => $passengerCount,
                'subtotal' => $subtotal,
                'service_fee' => $serviceFee,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'expires_at' => now()->addHours(24),
            ]);

            foreach ($validated['passengers'] as $passengerData) {
                $passenger = Passenger::create([
                    'user_id' => auth()->id(),
                    'name' => $passengerData['name'],
                    'nik' => $passengerData['nik'],
                    'phone' => $passengerData['phone'] ?? null,
                    'type' => $passengerData['type'],
                ]);

                $booking->passengers()->attach($passenger->id);
            }

            // Decrease available seats
            $field = Schedule::getSeatsColumn($ticketClass);
            $schedule->decrement($field, $passengerCount);

            return $booking;
        });

        return redirect()->route('pemesanan.pembayaran', $booking->booking_code);
    }

    /**
     * Display booking success page.
     */
    public function success(Booking $booking): View
    {
        $this->authorize('view', $booking);

        $booking->load(['schedule.ship', 'schedule.route', 'passengers', 'tickets', 'payment']);

        return view('pages.pemesanan.sukses', compact('booking'));
    }

    /**
     * Display user booking history.
     */
    public function history(): View
    {
        $bookings = Booking::with(['schedule.route', 'schedule.ship', 'payment'])
            ->whereBelongsTo(auth()->user())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pages.riwayat', compact('bookings'));
    }
}
