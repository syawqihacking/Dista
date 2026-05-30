@extends('admin.layouts.admin')
@section('title', 'Tambah Kapal Baru')
@section('page-title', 'Tambah Kapal')

@section('content')
<div class="glass-card" style="max-width: 700px; margin: 0 auto; padding: 32px;">
    <h3 style="color: var(--navy-900); font-weight: 800; margin-bottom: 24px;">Formulir Tambah Kapal Baru</h3>

    @if($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 24px; color: #F87171; font-size: 0.85rem;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kapal.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Nama Kapal</label>
            <input type="text" name="name" class="form-input" placeholder="Contoh: KMP Dharma Kartika" required value="{{ old('name') }}">
        </div>

        <div class="form-group">
            <label>Tipe / Jenis Kapal</label>
            <input type="text" name="type" class="form-input" placeholder="Contoh: Kapal Cepat Ferry / RORO" required value="{{ old('type') }}">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Kapasitas Ekonomi</label>
                <input type="number" name="capacity_economy" class="form-input" min="0" required value="{{ old('capacity_economy', 0) }}">
            </div>
            <div class="form-group">
                <label>Kapasitas Bisnis</label>
                <input type="number" name="capacity_business" class="form-input" min="0" required value="{{ old('capacity_business', 0) }}">
            </div>
            <div class="form-group">
                <label>Kapasitas VIP</label>
                <input type="number" name="capacity_vip" class="form-input" min="0" required value="{{ old('capacity_vip', 0) }}">
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi Kapal (Opsional)</label>
            <textarea name="description" class="form-input" rows="4" placeholder="Tuliskan spesifikasi, fasilitas atau informasi tambahan lainnya...">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Foto Kapal (Opsional)</label>
            <input type="file" name="image" class="form-input" style="padding-top: 10px;" accept="image/*">
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked style="width: 18px; height: 18px; cursor: pointer;">
            <label for="is_active" style="cursor: pointer; margin-bottom: 0;">Aktifkan Kapal untuk Pelayaran</label>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 32px;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan Kapal</button>
            <a href="{{ route('admin.kapal.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
