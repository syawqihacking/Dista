@extends('admin.layouts.admin')
@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal')

@section('content')
<div class="glass-card" style="max-width: 800px; margin: 0 auto; padding: 32px;">
    <h3 style="color: var(--navy-900); font-weight: 800; margin-bottom: 24px;">Formulir Edit Jadwal Pelayaran</h3>

    @if($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 24px; color: #F87171; font-size: 0.85rem;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.update', $schedule->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Pilih Kapal Armada</label>
                <select name="ship_id" class="form-input" required id="shipSelect" onchange="autoFillCapacity()">
                    @foreach($ships as $ship)
                        <option value="{{ $ship->id }}" 
                            {{ $schedule->ship_id == $ship->id ? 'selected' : '' }}
                            data-eco="{{ $ship->capacity_economy }}" 
                            data-bus="{{ $ship->capacity_business }}" 
                            data-vip="{{ $ship->capacity_vip }}">
                            {{ $ship->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Pilih Rute Pelayaran</label>
                <select name="route_id" class="form-input" required>
                    @foreach($routes as $route)
                        <option value="{{ $route->id }}" {{ $schedule->route_id == $route->id ? 'selected' : '' }}>
                            {{ $route->origin_port }} → {{ $route->destination_port }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Tanggal Keberangkatan</label>
                <input type="date" name="departure_date" class="form-input" required value="{{ old('departure_date', $schedule->departure_date->format('Y-m-d')) }}">
            </div>
            <div class="form-group">
                <label>Jam Keberangkatan</label>
                <input type="text" name="departure_time" class="form-input" required value="{{ old('departure_time', $schedule->departure_time) }}">
            </div>
            <div class="form-group">
                <label>Jam Kedatangan (Tiba)</label>
                <input type="text" name="arrival_time" class="form-input" value="{{ old('arrival_time', $schedule->arrival_time) }}">
            </div>
        </div>

        <div style="border-top: 1px solid var(--glass-border); padding-top: 20px; margin-top: 20px;">
            <h4 style="color: var(--navy-900); font-weight: 800; margin-bottom: 16px; font-size: 1rem;">Harga Tiket per Kelas (Rupiah)</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Harga Tiket Ekonomi</label>
                    <input type="number" name="price_economy" class="form-input" required min="0" value="{{ old('price_economy', $schedule->price_economy) }}">
                </div>
                <div class="form-group">
                    <label>Harga Tiket Bisnis</label>
                    <input type="number" name="price_business" class="form-input" required min="0" value="{{ old('price_business', $schedule->price_business) }}">
                </div>
                <div class="form-group">
                    <label>Harga Tiket VIP</label>
                    <input type="number" name="price_vip" class="form-input" required min="0" value="{{ old('price_vip', $schedule->price_vip) }}">
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid var(--glass-border); padding-top: 20px; margin-top: 20px;">
            <h4 style="color: var(--navy-900); font-weight: 800; margin-bottom: 16px; font-size: 1rem;">Sisa Kursi Tersedia</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Sisa Ekonomi</label>
                    <input type="number" name="available_economy" id="available_economy" class="form-input" required min="0" value="{{ old('available_economy', $schedule->available_economy) }}">
                </div>
                <div class="form-group">
                    <label>Sisa Bisnis</label>
                    <input type="number" name="available_business" id="available_business" class="form-input" required min="0" value="{{ old('available_business', $schedule->available_business) }}">
                </div>
                <div class="form-group">
                    <label>Sisa VIP</label>
                    <input type="number" name="available_vip" id="available_vip" class="form-input" required min="0" value="{{ old('available_vip', $schedule->available_vip) }}">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Status Jadwal</label>
            <select name="status" class="form-input" required>
                <option value="aktif" {{ $schedule->status === 'aktif' ? 'selected' : '' }}>Aktif / Tersedia</option>
                <option value="penuh" {{ $schedule->status === 'penuh' ? 'selected' : '' }}>Penuh</option>
                <option value="dibatalkan" {{ $schedule->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 32px;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Perbarui Jadwal</button>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function autoFillCapacity() {
        const select = document.getElementById('shipSelect');
        const activeOption = select.options[select.selectedIndex];
        if (activeOption) {
            const eco = activeOption.getAttribute('data-eco') || 0;
            const bus = activeOption.getAttribute('data-bus') || 0;
            const vip = activeOption.getAttribute('data-vip') || 0;
            
            document.getElementById('available_economy').value = eco;
            document.getElementById('available_business').value = bus;
            document.getElementById('available_vip').value = vip;
        }
    }
</script>
@endpush
