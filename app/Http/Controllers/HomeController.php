<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Schedule;
use App\Models\Ship;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        $popularRoutes = Route::active()
            ->withCount('schedules')
            ->orderByDesc('schedules_count')
            ->limit(6)
            ->get();

        $upcomingSchedules = Schedule::with(['ship', 'route'])
            ->active()
            ->upcoming()
            ->orderBy('departure_date')
            ->orderBy('departure_time')
            ->limit(5)
            ->get();

        $totalShips = Ship::active()->count();
        $totalRoutes = Route::active()->count();
        $totalUsers = User::where('role', 'user')->count();

        return view('pages.home', compact(
            'popularRoutes',
            'upcomingSchedules',
            'totalShips',
            'totalRoutes',
            'totalUsers',
        ));
    }
}
