@extends('layouts.app')
@section('title', 'Daftar - PT Sumekar')
@section('content')
<div class="auth-wrapper">
    <div class="auth-brand">
        <div style="position:relative;z-index:2">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:40px"><i data-lucide="ship" style="width:36px;height:36px;color:var(--ocean-400)"></i><span style="font-family:var(--font-heading);font-size:1.6rem;font-weight:800">PT Sumekar</span></div>
            <h1>Gabung Bersama<br>PT Sumekar</h1>
            <p style="margin-top:16px">Buat akun dan mulai perjalanan laut Anda hari ini.</p>
        </div>
    </div>
    <div class="auth-form-side">
        <div class="auth-box">
            <h2>Buat Akun Baru</h2>
            <p class="subtitle">Isi data diri Anda untuk mendaftar</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" placeholder="Sesuai KTP/Paspor" value="{{ old('name') }}" required>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="phone" class="form-input" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                </div>
                <div class="form-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter" required>
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi kata sandi" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Daftar Akun</button>
            </form>
            <p style="text-align:center;margin-top:24px;color:var(--slate-500);font-size:.9rem">
                Sudah punya akun? <a href="{{ route('login') }}" class="form-link">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
