@extends('admin.layouts.admin')
@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan')

@section('content')
<div class="glass-card" style="padding: 28px; max-width: 760px;">
    <h3 style="margin-bottom: 12px;">Informasi Perusahaan</h3>
    <p style="color: var(--slate-500); margin-bottom: 20px;">Halaman ini menampilkan konfigurasi dasar yang dapat diubah pada tahap berikutnya.</p>

    <div class="form-group">
        <label>Nama Perusahaan</label>
        <input type="text" class="form-input" value="PT Sumekar" disabled>
    </div>

    <div class="form-group">
        <label>Email Customer Service</label>
        <input type="text" class="form-input" value="cs@ptsumekar.id" disabled>
    </div>

    <div class="form-group">
        <label>No. Telepon CS</label>
        <input type="text" class="form-input" value="0811-2233-4455" disabled>
    </div>

    <div class="form-group">
        <label>Alamat Kantor</label>
        <textarea class="form-input" rows="3" disabled>Jl. Trunojoyo No.137, Sumenep</textarea>
    </div>

    <div style="margin-top: 16px;">
        <span class="badge badge-info">Pengaturan akan diaktifkan pada iterasi berikutnya.</span>
    </div>
</div>
@endsection
