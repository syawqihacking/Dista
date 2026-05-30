@extends('layouts.app')
@section('title', 'Pemesanan Tiket - PT Sumekar')

@section('content')
<section class="section">
    <div class="section-inner" style="max-width: 1000px;">
        {{-- Stepper --}}
        <div class="stepper">
            <div class="stepper-step active">
                <span class="step-num">1</span>
                <span class="step-text">Data Diri</span>
            </div>
            <div class="stepper-line"></div>
            <div class="stepper-step">
                <span class="step-num">2</span>
                <span class="step-text">Pembayaran</span>
            </div>
            <div class="stepper-line"></div>
            <div class="stepper-step">
                <span class="step-num">3</span>
                <span class="step-text">E-Tiket Siap</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
            {{-- Form Column --}}
            <div class="glass-card" style="padding: 36px 32px; border-radius: var(--radius-xl);">
                <h2 style="font-size: 1.6rem; color: var(--navy-900); margin-bottom: 24px; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="users" style="color: var(--ocean-500); width: 26px; height: 26px;"></i>
                    <span>Informasi Penumpang</span>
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

                <form action="{{ route('pemesanan.store') }}" method="POST" id="bookingForm">
                    @csrf
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                    {{-- Class Selector --}}
                    <div class="form-group" style="margin-bottom: 28px;">
                        <label style="color: var(--slate-700); font-weight: 700; margin-bottom: 10px; display: block; font-size: 0.95rem;">PILIH KELAS TIKET</label>
                        <select name="ticket_class" id="ticketClassSelect" class="form-input" required onchange="updatePrices()" style="border-radius: var(--radius-md); font-family: var(--font-body); padding: 14px; font-weight: 600;">
                            <option value="ekonomi" data-price="{{ $schedule->price_economy }}" data-avail="{{ $schedule->available_economy }}">Ekonomi (Rp {{ number_format($schedule->price_economy, 0, ',', '.') }})</option>
                            @if($schedule->price_business > 0)
                                <option value="bisnis" data-price="{{ $schedule->price_business }}" data-avail="{{ $schedule->available_business }}">Bisnis (Rp {{ number_format($schedule->price_business, 0, ',', '.') }})</option>
                            @endif
                            @if($schedule->price_vip > 0)
                                <option value="vip" data-price="{{ $schedule->price_vip }}" data-avail="{{ $schedule->available_vip }}">VIP Class (Rp {{ number_format($schedule->price_vip, 0, ',', '.') }})</option>
                            @endif
                        </select>
                    </div>

                    {{-- Dynamic Passenger Form --}}
                    <div id="passengerContainer">
                        {{-- First Passenger Form --}}
                        <div class="passenger-card" style="border: 1px solid var(--slate-200); border-radius: var(--radius-lg); padding: 24px; background: #F8FAFC; margin-bottom: 24px;" id="passenger-0">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--slate-200); padding-bottom: 12px;">
                                <h4 style="color: var(--navy-900); font-size: 1.05rem; font-weight: 800;">Penumpang #1</h4>
                                <span class="badge badge-info">Pemesan Utama</span>
                            </div>

                            <div class="form-group" style="margin-bottom: 20px;">
                                <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">Nama Lengkap (Sesuai KTP/SIM)</label>
                                <input type="text" name="passengers[0][name]" class="form-input" placeholder="Contoh: Budi Santoso" required value="{{ auth()->user()->name }}" style="border-radius: var(--radius-md);">
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">NIK / No. Identitas</label>
                                    <input type="text" name="passengers[0][nik]" class="form-input" placeholder="16 digit NIK" required maxlen="16" style="border-radius: var(--radius-md);">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">Kategori Umur</label>
                                    <select name="passengers[0][type]" class="form-input" required style="border-radius: var(--radius-md);">
                                        <option value="dewasa">Dewasa (> 2 tahun)</option>
                                        <option value="anak">Anak (2-12 tahun)</option>
                                        <option value="bayi">Bayi (&lt; 2 tahun)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">No. Handphone (Untuk E-Tiket)</label>
                                <input type="text" name="passengers[0][phone]" class="form-input" placeholder="08xxxxxxxxxx" value="{{ auth()->user()->phone }}" style="border-radius: var(--radius-md);">
                            </div>
                        </div>
                    </div>

                    {{-- Add Passenger Button --}}
                    <button type="button" class="btn btn-ghost btn-sm btn-block" style="margin-bottom: 32px; border-radius: var(--radius-full); padding: 12px 20px;" onclick="addPassenger()">
                        <i data-lucide="plus-circle" style="width: 18px; height: 18px; color: var(--ocean-600);"></i> Tambah Penumpang Lain
                    </button>

                    <button type="submit" class="btn btn-primary btn-block btn-lg" style="border-radius: var(--radius-full); font-weight: 800;">
                        Lanjut ke Pembayaran <i data-lucide="arrow-right" style="width: 20px; height: 20px;"></i>
                    </button>
                </form>
            </div>

            {{-- Summary Sidebar --}}
            <div class="glass-card" style="padding: 32px 24px; position: sticky; top: 100px; border-radius: var(--radius-xl);">
                <h3 style="font-size: 1.25rem; color: var(--navy-900); margin-bottom: 16px; border-bottom: 1px solid var(--slate-200); padding-bottom: 16px; font-weight: 800;">Detail Perjalanan</h3>
                
                <div style="font-size: 0.95rem; margin-bottom: 20px;">
                    <div style="color: var(--navy-900); font-weight: 800; font-size: 1.1rem;">{{ $schedule->route->origin_port }} → {{ $schedule->route->destination_port }}</div>
                    <span style="font-size: 0.85rem; color: var(--ocean-600); font-weight: 700; text-transform: uppercase; display: block; margin-top: 4px;">{{ $schedule->ship->name }} ({{ $schedule->ship->type }})</span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.85rem; color: var(--slate-600); margin-bottom: 24px; border-bottom: 1px solid var(--slate-200); padding-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="calendar" style="width: 16px; height: 16px; color: var(--ocean-500);"></i>
                        <span>Tanggal: <strong>{{ $schedule->departure_date->translatedFormat('d F Y') }}</strong></span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i data-lucide="clock" style="width: 16px; height: 16px; color: var(--ocean-500);"></i>
                        <span>Waktu: <strong>{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB</strong></span>
                    </div>
                </div>

                <div>
                    <h4 style="color: var(--navy-900); margin-bottom: 16px; font-size: 1.05rem; font-weight: 800;">Rincian Harga</h4>
                    <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.9rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--slate-500); font-weight: 500;">Harga Tiket (<span id="passengerCountLabel" style="font-weight: 700; color: var(--navy-900);">1</span>x)</span>
                            <span style="color: var(--navy-900); font-weight: 700;" id="subtotalLabel">Rp 0</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--slate-500); font-weight: 500;">Biaya Layanan</span>
                            <span style="color: var(--navy-900); font-weight: 700;">Rp 15.000</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-top: 1px solid var(--slate-200); padding-top: 16px; font-size: 1.15rem; margin-top: 8px;">
                            <span style="color: var(--navy-900); font-weight: 800;">Total Bayar</span>
                            <span style="color: var(--ocean-600); font-weight: 900;" id="totalLabel">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    let passengerCount = 1;

    function updatePrices() {
        const select = document.getElementById('ticketClassSelect');
        const activeOption = select.options[select.selectedIndex];
        const price = parseFloat(activeOption.getAttribute('data-price'));
        
        const subtotal = price * passengerCount;
        const serviceFee = 15000;
        const total = subtotal + serviceFee;

        document.getElementById('passengerCountLabel').innerText = passengerCount;
        document.getElementById('subtotalLabel').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('totalLabel').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    function updatePassengerIndices() {
        const cards = document.querySelectorAll('#passengerContainer .passenger-card');
        passengerCount = cards.length;
        
        cards.forEach((card, idx) => {
            card.id = `passenger-${idx}`;
            
            const title = card.querySelector('h4');
            if (title) {
                title.innerText = `Penumpang #${idx + 1}`;
            }
            
            const nameInput = card.querySelector('input[name*="[name]"]');
            if (nameInput) {
                nameInput.name = `passengers[${idx}][name]`;
            }
            
            const nikInput = card.querySelector('input[name*="[nik]"]');
            if (nikInput) {
                nikInput.name = `passengers[${idx}][nik]`;
            }
            
            const typeSelect = card.querySelector('select[name*="[type]"]');
            if (typeSelect) {
                typeSelect.name = `passengers[${idx}][type]`;
            }
            
            const phoneInput = card.querySelector('input[name*="[phone]"]');
            if (phoneInput) {
                phoneInput.name = `passengers[${idx}][phone]`;
            }
            
            const deleteBtn = card.querySelector('.btn-danger');
            if (deleteBtn) {
                deleteBtn.setAttribute('onclick', `removePassenger(${idx})`);
            }
        });
        
        updatePrices();
    }

    function addPassenger() {
        if (passengerCount >= 10) {
            alert('Maksimal pemesanan adalah untuk 10 penumpang.');
            return;
        }

        const container = document.getElementById('passengerContainer');
        const div = document.createElement('div');
        div.className = 'passenger-card';
        div.style = 'border: 1px solid var(--slate-200); border-radius: var(--radius-lg); padding: 24px; background: #F8FAFC; margin-bottom: 24px; margin-top: 16px;';
        
        div.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--slate-200); padding-bottom: 12px;">
                <h4 style="color: var(--navy-900); font-size: 1.05rem; font-weight: 800;">Penumpang</h4>
                <button type="button" class="btn btn-danger btn-sm" style="padding: 6px 14px; font-size: 0.8rem; border-radius: var(--radius-full);">
                    Hapus
                </button>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">Nama Lengkap (Sesuai KTP/SIM)</label>
                <input type="text" name="" class="form-input" placeholder="Contoh: Jane Doe" required style="border-radius: var(--radius-md);">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">NIK / No. Identitas</label>
                    <input type="text" name="" class="form-input" placeholder="16 digit NIK" required maxlen="16" style="border-radius: var(--radius-md);">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">Kategori Umur</label>
                    <select name="" class="form-input" required style="border-radius: var(--radius-md);">
                        <option value="dewasa">Dewasa (> 2 tahun)</option>
                        <option value="anak">Anak (2-12 tahun)</option>
                        <option value="bayi">Bayi (&lt; 2 tahun)</option>
                    </select>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">No. Handphone (Opsional)</label>
                <input type="text" name="" class="form-input" placeholder="08xxxxxxxxxx" style="border-radius: var(--radius-md);">
            </div>
        `;

        container.appendChild(div);
        
        updatePassengerIndices();
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    function removePassenger(index) {
        const div = document.getElementById(`passenger-${index}`);
        if (div) {
            div.remove();
            updatePassengerIndices();
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updatePassengerIndices();
    });
</script>
@endpush
