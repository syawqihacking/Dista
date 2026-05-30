@extends('admin.layouts.admin')
@section('title', 'Kelola Jadwal')
@section('page-title', 'Daftar Jadwal')

@section('content')
<div class="admin-table-card">
    <div class="admin-table-header">
        <h3>Jadwal Keberangkatan Kapal</h3>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Tambah Jadwal Baru
        </a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Rute Pelayaran</th>
                <th>Kapal</th>
                <th>Tanggal Keberangkatan</th>
                <th>Keberangkatan & Kedatangan</th>
                <th>Harga Tiket (Eko / Bis / VIP)</th>
                <th>Sisa Kursi (Eko / Bis / VIP)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($schedules as $schedule)
                <tr>
                    <td><strong>{{ $schedule->route->origin_port }} → {{ $schedule->route->destination_port }}</strong></td>
                    <td>{{ $schedule->ship->name }}</td>
                    <td>{{ $schedule->departure_date->translatedFormat('d M Y') }}</td>
                    <td>
                        <div style="font-weight: 600; color: var(--navy-900);">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB</div>
                        <div style="font-size: 0.8rem; color: var(--slate-500);">Tiba: {{ $schedule->arrival_time ? \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') : '-' }} WIB</div>
                    </td>
                    <td>
                        <div style="font-size: 0.8rem; color: var(--slate-400);">E: Rp{{ number_format($schedule->price_economy, 0, ',', '.') }}</div>
                        @if($schedule->price_business > 0)
                            <div style="font-size: 0.8rem; color: var(--slate-400);">B: Rp{{ number_format($schedule->price_business, 0, ',', '.') }}</div>
                        @endif
                        @if($schedule->price_vip > 0)
                            <div style="font-size: 0.8rem; color: var(--slate-400);">V: Rp{{ number_format($schedule->price_vip, 0, ',', '.') }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-info">E: {{ $schedule->available_economy }}</span>
                        <span class="badge badge-warning">B: {{ $schedule->available_business }}</span>
                        <span class="badge badge-success">V: {{ $schedule->available_vip }}</span>
                    </td>
                    <td>
                        @if($schedule->status === 'aktif')
                            <span class="badge badge-success">Aktif / Tersedia</span>
                        @elseif($schedule->status === 'penuh')
                            <span class="badge badge-warning">Penuh</span>
                        @else
                            <span class="badge badge-danger">Dibatalkan</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.jadwal.edit', $schedule->id) }}" class="btn btn-ghost btn-sm" style="padding: 6px 12px; font-size: 0.8rem;">
                                Edit
                            </a>
                            <form action="{{ route('admin.jadwal.destroy', $schedule->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal keberangkatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 6px 12px; font-size: 0.8rem;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: var(--slate-500);">
                        Belum ada jadwal pelayaran terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($schedules->hasPages())
    <div class="pagination">
        {{ $schedules->links() }}
    </div>
@endif
@endsection
