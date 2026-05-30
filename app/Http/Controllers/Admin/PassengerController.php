<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Passenger;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PassengerController extends Controller
{
    public function index(Request $request): View
    {
        $passengers = Passenger::query()
            ->with('user')
            ->withCount('bookings')
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when(
                $request->filled('search'),
                function ($q) use ($request) {
                    $term = $request->search;

                    $q->where(function ($sub) use ($term) {
                        $sub->where('name', 'like', "%{$term}%")
                            ->orWhere('nik', 'like', "%{$term}%");
                    });
                }
            )
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.penumpang.index', compact('passengers'));
    }
}
