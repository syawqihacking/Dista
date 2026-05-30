@extends('layouts.app')
@section('title', 'Masuk - PT Sumekar')
@section('content')
<div class="auth-wrapper">
    <div class="auth-brand">
        <div style="position:relative;z-index:2">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:40px"><i data-lucide="ship" style="width:36px;height:36px;color:var(--ocean-400)"></i><span style="font-family:var(--font-heading);font-size:1.6rem;font-weight:800">PT Sumekar</span></div>
            <h1>Set Sail to<br>Great Adventures</h1>
            <p style="margin-top:16px">Pesan tiket kapal laut dengan mudah. Perjalanan impian dimulai dari sini.</p>
        </div>
    </div>
    <div class="auth-form-side">
        <div class="auth-box">
            <h2>Selamat Datang</h2>
            <p class="subtitle">Masuk ke akun Anda untuk melanjutkan</p>

            @if($errors->any())
                <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:var(--radius-md);padding:12px 16px;margin-bottom:20px;color:#F87171;font-size:.85rem">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" placeholder="Masukkan email Anda" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" class="form-input" placeholder="Masukkan kata sandi" required>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
                    <label style="display:flex;align-items:center;gap:6px;font-size:.85rem;color:var(--slate-500);cursor:pointer">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
            </form>
            <p style="text-align:center;margin-top:24px;color:var(--slate-500);font-size:.9rem">
                Belum punya akun? <a href="{{ route('register') }}" class="form-link">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
