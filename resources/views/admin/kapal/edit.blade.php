@extends('admin.layouts.admin')
@section('title', 'Edit Kapal')
@section('page-title', 'Edit Kapal')

@section('content')
<div class="glass-card" style="max-width: 700px; margin: 0 auto; padding: 32px;">
    <h3 style="color: var(--navy-900); font-weight: 800; margin-bottom: 24px;">Formulir Edit Kapal: {{ $ship->name }}</h3>

    @if($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 24px; color: #F87171; font-size: 0.85rem;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kapal.update', $ship->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kapal</label>
            <input type="text" name="name" class="form-input" required value="{{ old('name', $ship->name) }}">
        </div>

        <div class="form-group">
            <label>Tipe / Jenis Kapal</label>
            <input type="text" name="type" class="form-input" required value="{{ old('type', $ship->type) }}">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Kapasitas Ekonomi</label>
                <input type="number" name="capacity_economy" class="form-input" min="0" required value="{{ old('capacity_economy', $ship->capacity_economy) }}">
            </div>
            <div class="form-group">
                <label>Kapasitas Bisnis</label>
                <input type="number" name="capacity_business" class="form-input" min="0" required value="{{ old('capacity_business', $ship->capacity_business) }}">
            </div>
            <div class="form-group">
                <label>Kapasitas VIP</label>
                <input type="number" name="capacity_vip" class="form-input" min="0" required value="{{ old('capacity_vip', $ship->capacity_vip) }}">
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi Kapal (Opsional)</label>
            <textarea name="description" class="form-input" rows="4">{{ old('description', $ship->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Foto Kapal (Opsional)</label>
            @if($ship->image_path)
                <div style="margin-bottom: 12px;">
                    <img src="{{ asset('storage/' . $ship->image_path) }}" alt="{{ $ship->name }}" style="width: 150px; height: 100px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--glass-border);">
                </div>
            @endif
            <input type="file" name="image" class="form-input" style="padding-top: 10px;" accept="image/*">
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ $ship->is_active ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
            <label for="is_active" style="cursor: pointer; margin-bottom: 0;">Aktifkan Kapal untuk Pelayaran</label>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 32px;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Perbarui Kapal</button>
            <a href="{{ route('admin.kapal.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
