@props(['route'])

<a href="{{ route('jadwal.index', ['route_id' => $route->id]) }}" class="glass-card route-card">
    <div class="route-card-body">
        <div class="route-card-header">
            <span class="route-name">{{ $route->origin_port }} → {{ $route->destination_port }}</span>
            <span class="route-code">{{ $route->origin_code }}→{{ $route->destination_code }}</span>
        </div>
        <p style="font-size:.85rem;color:var(--slate-500)"><i data-lucide="clock" style="width:14px;height:14px;display:inline"></i> {{ $route->formatted_duration }}</p>
        <div class="route-price">
            <span class="price-label">Mulai dari</span>
            <span class="price-value">Rp {{ number_format($route->schedules->min('price_economy') ?? 0, 0, ',', '.') }}</span>
        </div>
    </div>
</a>
