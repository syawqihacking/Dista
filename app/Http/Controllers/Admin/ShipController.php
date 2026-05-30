<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipRequest;
use App\Http\Requests\UpdateShipRequest;
use App\Models\Ship;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShipController extends Controller
{
    public function index(): View
    {
        $ships = Ship::orderByDesc('created_at')->paginate(15);

        return view('admin.kapal.index', compact('ships'));
    }

    public function create(): View
    {
        return view('admin.kapal.create');
    }

    public function store(StoreShipRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('ships', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        Ship::create($validated);

        return redirect()->route('admin.kapal.index')->with('success', 'Kapal berhasil ditambahkan.');
    }

    public function edit(Ship $kapal): View
    {
        return view('admin.kapal.edit', ['ship' => $kapal]);
    }

    public function update(UpdateShipRequest $request, Ship $kapal): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('ships', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $kapal->update($validated);

        return redirect()->route('admin.kapal.index')->with('success', 'Kapal berhasil diperbarui.');
    }

    public function destroy(Ship $kapal): RedirectResponse
    {
        $kapal->delete();

        return redirect()->route('admin.kapal.index')->with('success', 'Kapal berhasil dihapus.');
    }
}
