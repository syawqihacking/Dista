@props(['routes' => collect()])

<div class="search-box glass-card">
    <form action="{{ route('jadwal.index') }}" method="GET">
        <div class="search-grid">
            <div class="search-field">
                <label>Pelabuhan Asal</label>
                <select name="route_id">
                    <option value="">Semua Rute</option>
                    @foreach($routes as $route)
                        <option value="{{ $route->id }}">{{ $route->origin_port }} → {{ $route->destination_port }}</option>
                    @endforeach
                </select>
            </div>
            <div class="search-field">
                <label>Tanggal Keberangkatan</label>
                <input type="date" name="date" min="{{ date('Y-m-d') }}">
            </div>
            <div class="search-field">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary btn-block">
                    <i data-lucide="search" style="width:18px;height:18px"></i> Cari Jadwal
                </button>
            </div>
        </div>
    </form>
</div>
