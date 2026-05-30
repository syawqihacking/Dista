@props(['id', 'title' => 'Konfirmasi', 'message' => 'Apakah Anda yakin?'])

<div id="{{ $id }}" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);align-items:center;justify-content:center;z-index:9999;">
    <div class="glass-card" style="max-width:420px;width:100%;">
        <h3 style="margin-bottom:12px;">{{ $title }}</h3>
        <p style="color:var(--slate-500);margin-bottom:20px;">{{ $message }}</p>
        <div style="display:flex;gap:10px;justify-content:flex-end;">
            <button type="button" class="btn btn-ghost btn-sm" data-modal-close>Batalkan</button>
            <button type="button" class="btn btn-danger btn-sm" data-modal-confirm>Ya, Lanjutkan</button>
        </div>
    </div>
</div>
