@props(['schedule'])

<div class="glass-card" style="padding: 24px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <strong>{{ $schedule->route->origin_port }} → {{ $schedule->route->destination_port }}</strong>
        <span class="badge badge-info">{{ $schedule->ship->type }}</span>
    </div>
    <div style="font-size:0.85rem;color:var(--slate-500);margin-bottom:12px;">
        {{ $schedule->ship->name }} • {{ $schedule->departure_date->translatedFormat('d M Y') }} • {{ $schedule->departure_time }} WIB
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <span class="price-value">Rp {{ number_format($schedule->price_economy, 0, ',', '.') }}</span>
        <a href="{{ route('jadwal.show', $schedule) }}" class="btn btn-primary btn-sm">Pesan</a>
    </div>
</div>
