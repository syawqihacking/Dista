<header class="admin-topbar">
    <h1>{{ $title ?? 'Dashboard' }}</h1>
    <div style="display:flex;align-items:center;gap:12px">
        <span style="font-size:.85rem;color:var(--slate-500)">{{ auth()->user()->name }}</span>
    </div>
</header>
