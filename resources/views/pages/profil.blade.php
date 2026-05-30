@extends('layouts.app')
@section('title', 'Profil Saya - PT Sumekar')

@section('content')
<section class="section">
    <div class="section-inner" style="max-width: 720px;">
        <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl);">
            <h2 style="font-size: 1.6rem; color: var(--navy-900); margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="user-cog" style="color: var(--ocean-500);"></i>
                <span>Profil Saya</span>
            </h2>

            @if($errors->any())
                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 24px; color: #DC2626; font-size: 0.85rem;">
                    <strong>Terjadi Kesalahan:</strong>
                    <ul style="margin-left: 20px; margin-top: 4px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profil.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label style="color: var(--slate-700); font-weight: 600;">Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label style="color: var(--slate-700); font-weight: 600;">Email</label>
                    <input type="email" class="form-input" value="{{ $user->email }}" disabled style="background: #E2E8F0; color: var(--slate-500); cursor: not-allowed;">
                </div>

                <div class="form-group">
                    <label style="color: var(--slate-700); font-weight: 600;">No. Handphone</label>
                    <input type="text" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                </div>

                <div style="border-top: 1px solid var(--glass-border); padding-top: 20px; margin-top: 24px;">
                    <h3 style="font-size: 1.1rem; color: var(--navy-900); margin-bottom: 16px;">Ubah Password</h3>
                    
                    <div class="form-group">
                        <label style="color: var(--slate-700); font-weight: 600;">Password Baru</label>
                        <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter">
                    </div>
                    
                    <div class="form-group">
                        <label style="color: var(--slate-700); font-weight: 600;">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary" style="border-radius: var(--radius-full);">Simpan Perubahan</button>
                    <a href="{{ route('home') }}" class="btn btn-ghost" style="border-radius: var(--radius-full);">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
