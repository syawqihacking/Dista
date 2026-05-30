<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display the schedule listing with filters.
     */
    public function index(Request $request)
    {
        $routes = Route::active()->get();

        $schedules = Schedule::with(['ship', 'route'])
            ->active()
            ->upcoming()
            ->when($request->filled('route_id'), fn ($q) => $q->where('route_id', $request->route_id))
            ->when($request->filled('date'), fn ($q) => $q->where('departure_date', $request->date))
            ->orderBy('departure_date')
            ->orderBy('departure_time')
            ->paginate(10)
            ->withQueryString();

        return view('pages.jadwal.index', compact('schedules', 'routes'));
    }

    /**
     * Display a specific schedule detail.
     */
    public function show(Schedule $schedule)
    {
        $schedule->load(['ship', 'route']);

        return view('pages.jadwal.show', compact('schedule'));
    }
}
