@extends('admin.layouts.admin')
@section('title', 'Kelola Kapal')
@section('page-title', 'Daftar Kapal')

@section('content')
<div class="admin-table-card">
    <div class="admin-table-header">
        <h3>Armada Kapal PT Sumekar</h3>
        <a href="{{ route('admin.kapal.create') }}" class="btn btn-primary btn-sm">
            <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Tambah Kapal Baru
        </a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama Kapal</th>
                <th>Tipe Kapal</th>
                <th>Kapasitas Kursi (Eko / Bisnis / VIP)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ships as $ship)
                <tr>
                    <td>
                        @if($ship->image_path)
                            <img src="{{ asset('storage/' . $ship->image_path) }}" alt="{{ $ship->name }}" style="width: 60px; height: 40px; object-fit: cover; border-radius: var(--radius-sm);">
                        @else
                            <div style="width: 60px; height: 40px; background: rgba(255,255,255,0.05); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="ship" style="width: 18px; height: 18px; color: var(--slate-500);"></i>
                            </div>
                        @endif
                    </td>
                    <td><strong>{{ $ship->name }}</strong></td>
                    <td>{{ $ship->type }}</td>
                    <td>
                        <span class="badge badge-info">E: {{ $ship->capacity_economy }}</span>
                        <span class="badge badge-warning">B: {{ $ship->capacity_business }}</span>
                        <span class="badge badge-success">V: {{ $ship->capacity_vip }}</span>
                    </td>
                    <td>
                        @if($ship->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.kapal.edit', $ship->id) }}" class="btn btn-ghost btn-sm" style="padding: 6px 12px; font-size: 0.8rem;">
                                Edit
                            </a>
                            <form action="{{ route('admin.kapal.destroy', $ship->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kapal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 6px 12px; font-size: 0.8rem;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--slate-500);">
                        Belum ada armada kapal terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($ships->hasPages())
    <div class="pagination">
        {{ $ships->links() }}
    </div>
@endif
@endsection
