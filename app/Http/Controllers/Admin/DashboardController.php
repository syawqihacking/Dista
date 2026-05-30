<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        Booking::cancelExpiredBookings();

        $stats = [
            'totalBookings' => Booking::count(),
            'totalRevenue' => Booking::confirmed()->sum('total_amount'),
            'activeRoutes' => Route::active()->count(),
            'passengersToday' => Booking::whereHas('schedule', fn ($q) => $q->where('departure_date', today()))->sum('passenger_count'),
        ];

        $recentBookings = Booking::with(['user', 'schedule.route', 'payment'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $pendingPayments = Payment::pending()->count();

        $monthlyRevenue = Booking::confirmed()
            ->select('created_at', 'total_amount')
            ->get()
            ->groupBy(fn ($booking) => $booking->created_at->format('Y-m'))
            ->map(fn ($group, $month) => (object) [
                'month' => $month,
                'revenue' => $group->sum('total_amount'),
                'bookings' => $group->count(),
            ])
            ->values()
            ->take(6);

        $bookingsByShip = Booking::confirmed()
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->join('ships', 'schedules.ship_id', '=', 'ships.id')
            ->select('ships.name', DB::raw('COUNT(*) as total'))
            ->groupBy('ships.name')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentBookings',
            'pendingPayments',
            'monthlyRevenue',
            'bookingsByShip',
        ));
    }
}
