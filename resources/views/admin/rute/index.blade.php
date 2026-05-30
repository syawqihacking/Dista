@extends('admin.layouts.admin')
@section('title', 'Kelola Rute')
@section('page-title', 'Daftar Rute')

@section('content')
<div class="admin-table-card">
    <div class="admin-table-header">
        <h3>Daftar Rute Pelayaran</h3>
        <a href="{{ route('admin.rute.create') }}" class="btn btn-primary btn-sm">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Tambah Rute Baru
        </a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Pelabuhan Asal</th>
                <th>Kode Asal</th>
                <th>Pelabuhan Tujuan</th>
                <th>Kode Tujuan</th>
                <th>Durasi Estimasi</th>
                <th>Jarak (KM)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($routes as $route)
                <tr>
                    <td><strong>{{ $route->origin_port }}</strong></td>
                    <td><span class="badge badge-info">{{ $route->origin_code }}</span></td>
                    <td><strong>{{ $route->destination_port }}</strong></td>
                    <td><span class="badge badge-warning">{{ $route->destination_code }}</span></td>
                    <td>{{ $route->formatted_duration }}</td>
                    <td>{{ $route->distance_km ?? '-' }} km</td>
                    <td>
                        @if($route->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.rute.edit', $route->id) }}" class="btn btn-ghost btn-sm" style="padding: 6px 12px; font-size: 0.8rem;">
                                Edit
                            </a>
                            <form action="{{ route('admin.rute.destroy', $route->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus rute ini?')">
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
                        Belum ada rute pelayaran terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($routes->hasPages())
    <div class="pagination">
        {{ $routes->links() }}
    </div>
@endif
@endsection
