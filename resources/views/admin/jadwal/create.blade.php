@extends('admin.layouts.admin')
@section('title', 'Tambah Jadwal Baru')
@section('page-title', 'Tambah Jadwal')

@section('content')
<div class="glass-card" style="max-width: 800px; margin: 0 auto; padding: 32px;">
    <h3 style="color: var(--navy-900); font-weight: 800; margin-bottom: 24px;">Formulir Tambah Jadwal Pelayaran</h3>

    @if($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 12px 16px; margin-bottom: 24px; color: #F87171; font-size: 0.85rem;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.store') }}" method="POST">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Pilih Kapal Armada</label>
                <select name="ship_id" class="form-input" required id="shipSelect" onchange="autoFillCapacity()">
                    <option value="">-- Pilih Kapal --</option>
                    @foreach($ships as $ship)
                        <option value="{{ $ship->id }}" 
                            data-eco="{{ $ship->capacity_economy }}" 
                            data-bus="{{ $ship->capacity_business }}" 
                            data-vip="{{ $ship->capacity_vip }}">
                            {{ $ship->name }} (E:{{ $ship->capacity_economy }} | B:{{ $ship->capacity_business }} | V:{{ $ship->capacity_vip }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Pilih Rute Pelayaran</label>
                <select name="route_id" class="form-input" required>
                    <option value="">-- Pilih Rute --</option>
                    @foreach($routes as $route)
                        <option value="{{ $route->id }}">{{ $route->origin_port }} → {{ $route->destination_port }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label>Tanggal Keberangkatan</label>
                <input type="date" name="departure_date" class="form-input" required min="{{ date('Y-m-d') }}" value="{{ old('departure_date') }}">
            </div>
            <div class="form-group">
                <label>Jam Keberangkatan</label>
                <input type="text" name="departure_time" class="form-input" placeholder="Contoh: 08:00" required value="{{ old('departure_time') }}">
            </div>
            <div class="form-group">
                <label>Jam Kedatangan (Tiba)</label>
                <input type="text" name="arrival_time" class="form-input" placeholder="Contoh: 14:00" value="{{ old('arrival_time') }}">
            </div>
        </div>

        <div style="border-top: 1px solid var(--glass-border); padding-top: 20px; margin-top: 20px;">
            <h4 style="color: var(--navy-900); font-weight: 800; margin-bottom: 16px; font-size: 1rem;">Harga Tiket per Kelas (Rupiah)</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Harga Tiket Ekonomi</label>
                    <input type="number" name="price_economy" class="form-input" required min="0" value="{{ old('price_economy', 0) }}">
                </div>
                <div class="form-group">
                    <label>Harga Tiket Bisnis</label>
                    <input type="number" name="price_business" class="form-input" required min="0" value="{{ old('price_business', 0) }}">
                </div>
                <div class="form-group">
                    <label>Harga Tiket VIP</label>
                    <input type="number" name="price_vip" class="form-input" required min="0" value="{{ old('price_vip', 0) }}">
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid var(--glass-border); padding-top: 20px; margin-top: 20px;">
            <h4 style="color: var(--navy-900); font-weight: 800; margin-bottom: 16px; font-size: 1rem;">Kapasitas Kursi Dialokasikan</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Kapasitas Ekonomi</label>
                    <input type="number" name="available_economy" id="available_economy" class="form-input" required min="0" value="{{ old('available_economy', 0) }}">
                </div>
                <div class="form-group">
                    <label>Kapasitas Bisnis</label>
                    <input type="number" name="available_business" id="available_business" class="form-input" required min="0" value="{{ old('available_business', 0) }}">
                </div>
                <div class="form-group">
                    <label>Kapasitas VIP</label>
                    <input type="number" name="available_vip" id="available_vip" class="form-input" required min="0" value="{{ old('available_vip', 0) }}">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Status Jadwal</label>
            <select name="status" class="form-input" required>
                <option value="aktif">Aktif / Tersedia</option>
                <option value="penuh">Penuh</option>
                <option value="dibatalkan">Dibatalkan</option>
            </select>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 32px;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan Jadwal</button>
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
