<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Route;
use App\Models\Ship;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->buildReportQuery($request);

        $summary = [
            'totalBookings' => (clone $query)->count(),
            'totalRevenue' => (clone $query)->sum('total_amount'),
        ];

        $bookings = $query
            ->with(['user', 'schedule.route', 'schedule.ship'])
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $routes = Route::active()->orderBy('origin_port')->get();
        $ships = Ship::active()->orderBy('name')->get();

        return view('admin.laporan.index', compact('bookings', 'routes', 'ships', 'summary'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->buildReportQuery($request)
            ->with(['user', 'schedule.route', 'schedule.ship'])
            ->orderByDesc('created_at');

        $fileName = 'laporan-pemesanan-'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Kode',
                'Nama',
                'Email',
                'Rute',
                'Kapal',
                'Tanggal',
                'Kelas',
                'Jumlah Penumpang',
                'Total',
                'Status',
            ]);

            $query->chunk(200, function ($bookings) use ($handle) {
                foreach ($bookings as $booking) {
                    fputcsv($handle, [
                        $booking->booking_code,
                        $booking->user->name,
                        $booking->user->email,
                        $booking->schedule->route->display_name,
                        $booking->schedule->ship->name,
                        $booking->created_at->format('Y-m-d'),
                        $booking->ticket_class,
                        $booking->passenger_count,
                        $booking->total_amount,
                        $booking->status,
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function buildReportQuery(Request $request): Builder
    {
        $query = Booking::confirmed();

        if ($request->filled('start_date')) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $query->where('created_at', '>=', $start);
        }

        if ($request->filled('end_date')) {
            $end = Carbon::parse($request->end_date)->endOfDay();
            $query->where('created_at', '<=', $end);
        }

        if ($request->filled('route_id') || $request->filled('ship_id')) {
            $query->whereHas('schedule', function ($scheduleQuery) use ($request) {
                if ($request->filled('route_id')) {
                    $scheduleQuery->where('route_id', $request->route_id);
                }

                if ($request->filled('ship_id')) {
                    $scheduleQuery->where('ship_id', $request->ship_id);
                }
            });
        }

        return $query;
    }
}
