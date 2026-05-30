<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRouteRequest;
use App\Http\Requests\UpdateRouteRequest;
use App\Models\Route;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function index(): View
    {
        $routes = Route::orderByDesc('created_at')->paginate(15);

        return view('admin.rute.index', compact('routes'));
    }

    public function create(): View
    {
        return view('admin.rute.create');
    }

    public function store(StoreRouteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active', true);

        Route::create($validated);

        return redirect()->route('admin.rute.index')->with('success', 'Rute berhasil ditambahkan.');
    }

    public function edit(Route $rute): View
    {
        return view('admin.rute.edit', ['route' => $rute]);
    }

    public function update(UpdateRouteRequest $request, Route $rute): RedirectResponse
    {
        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active', true);

        $rute->update($validated);

        return redirect()->route('admin.rute.index')->with('success', 'Rute berhasil diperbarui.');
    }

    public function destroy(Route $rute): RedirectResponse
    {
        $rute->delete();

        return redirect()->route('admin.rute.index')->with('success', 'Rute berhasil dihapus.');
    }
}
