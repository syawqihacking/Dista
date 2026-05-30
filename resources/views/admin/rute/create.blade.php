@extends('admin.layouts.admin')
@section('title', 'Tambah Rute Baru')
@section('page-title', 'Tambah Rute')

@section('content')
<div class="glass-card" style="max-width: 700px; margin: 0 auto; padding: 32px;">
    <h3 style="color: var(--navy-900); font-weight: 800; margin-bottom: 24px;">Formulir Tambah Rute Baru</h3>

    @if($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 24px; color: #F87171; font-size: 0.85rem;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.rute.store') }}" method="POST">
        @csrf

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Nama Pelabuhan Asal</label>
                <input type="text" name="origin_port" class="form-input" placeholder="Contoh: Kalianget" required value="{{ old('origin_port') }}">
            </div>
            <div class="form-group">
                <label>Kode Pelabuhan Asal</label>
                <input type="text" name="origin_code" class="form-input" placeholder="Contoh: KNG" required value="{{ old('origin_code') }}">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Nama Pelabuhan Tujuan</label>
                <input type="text" name="destination_port" class="form-input" placeholder="Contoh: Kangean" required value="{{ old('destination_port') }}">
            </div>
            <div class="form-group">
                <label>Kode Pelabuhan Tujuan</label>
                <input type="text" name="destination_code" class="form-input" placeholder="Contoh: KGN" required value="{{ old('destination_code') }}">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Estimasi Durasi (Menit)</label>
                <input type="number" name="estimated_duration_minutes" class="form-input" min="1" placeholder="Contoh: 360" required value="{{ old('estimated_duration_minutes') }}">
            </div>
            <div class="form-group">
                <label>Jarak Pelayaran (KM)</label>
                <input type="number" name="distance_km" step="0.1" class="form-input" min="0" placeholder="Contoh: 120" value="{{ old('distance_km') }}">
            </div>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked style="width: 18px; height: 18px; cursor: pointer;">
            <label for="is_active" style="cursor: pointer; margin-bottom: 0;">Aktifkan Rute ini untuk Jadwal Pelayaran</label>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 32px;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan Rute</button>
            <a href="{{ route('admin.rute.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
