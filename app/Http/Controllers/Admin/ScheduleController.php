<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Ship;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = Schedule::with(['ship', 'route'])
            ->orderByDesc('departure_date')
            ->paginate(15);

        return view('admin.jadwal.index', compact('schedules'));
    }

    public function create(): View
    {
        $ships = Ship::active()->get();
        $routes = Route::active()->get();

        return view('admin.jadwal.create', compact('ships', 'routes'));
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Schedule::create($validated);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $jadwal): View
    {
        $ships = Ship::active()->get();
        $routes = Route::active()->get();

        return view('admin.jadwal.edit', ['schedule' => $jadwal, 'ships' => $ships, 'routes' => $routes]);
    }

    public function update(UpdateScheduleRequest $request, Schedule $jadwal): RedirectResponse
    {
        $validated = $request->validated();

        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
