@extends('layouts.app')
@section('title', 'Metode Pembayaran - PT Sumekar')

@section('content')
<section class="section">
    <div class="section-inner" style="max-width: 1000px;">
        {{-- Stepper --}}
        <div class="stepper">
            <div class="stepper-step completed">
                <span class="step-num">1</span>
                <span class="step-text">Data Diri</span>
            </div>
            <div class="stepper-line completed"></div>
            <div class="stepper-step active">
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
            {{-- Payment Form Column --}}
            <div style="display: flex; flex-direction: column; gap: 24px;">
                {{-- Bank Accounts Card --}}
                <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl);">
                    <h2 style="font-size: 1.5rem; color: var(--navy-900); margin-bottom: 12px; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                        <i data-lucide="wallet" style="color: var(--ocean-500); width: 26px; height: 26px;"></i>
                        <span>Rekening Tujuan Transfer</span>
                    </h2>
                    <p style="font-size: 0.9rem; color: var(--slate-600); margin-bottom: 24px; line-height: 1.6;">Silakan selesaikan pembayaran dengan mentransfer ke salah satu rekening bank atau memindai QRIS resmi PT Sumekar di bawah ini:</p>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        {{-- BCA --}}
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #F8FAFC; border: 1px solid var(--slate-200); border-radius: var(--radius-lg); flex-wrap: wrap; gap: 16px;">
                            <div>
                                <span style="font-weight: 800; color: var(--navy-900); font-size: 1.1rem; display: block;">Bank BCA</span>
                                <div style="font-size: 0.9rem; color: var(--slate-700); margin-top: 6px;">No. Rekening: <strong style="color: var(--navy-900); font-size: 1.05rem;">8390 1234 56</strong></div>
                                <div style="font-size: 0.85rem; color: var(--slate-500); margin-top: 2px;">Atas Nama: PT Sumekar Utama</div>
                            </div>
                            <button class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full); padding: 8px 18px;" onclick="copyToClipboard('8390123456', this)">Salin Rekening</button>
                        </div>

                        {{-- Mandiri --}}
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #F8FAFC; border: 1px solid var(--slate-200); border-radius: var(--radius-lg); flex-wrap: wrap; gap: 16px;">
                            <div>
                                <span style="font-weight: 800; color: var(--navy-900); font-size: 1.1rem; display: block;">Bank Mandiri</span>
                                <div style="font-size: 0.9rem; color: var(--slate-700); margin-top: 6px;">No. Rekening: <strong style="color: var(--navy-900); font-size: 1.05rem;">142 00 9876 5432</strong></div>
                                <div style="font-size: 0.85rem; color: var(--slate-500); margin-top: 2px;">Atas Nama: PT Sumekar Utama</div>
                            </div>
                            <button class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full); padding: 8px 18px;" onclick="copyToClipboard('1420098765432', this)">Salin Rekening</button>
                        </div>

                        {{-- QRIS --}}
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #F8FAFC; border: 1px solid var(--slate-200); border-radius: var(--radius-lg); flex-wrap: wrap; gap: 16px;">
                            <div>
                                <span style="font-weight: 800; color: var(--navy-900); font-size: 1.1rem; display: block;">QRIS QR-Payment</span>
                                <div style="font-size: 0.9rem; color: var(--slate-600); margin-top: 4px;">Dukung pembayaran instan GoPay, OVO, Dana, LinkAja, & Mobile Banking</div>
                            </div>
                            <span class="badge badge-info" style="font-weight: 700;">Instan</span>
                        </div>
                    </div>
                </div>

                {{-- Upload Form --}}
                <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl);">
                    <h3 style="font-size: 1.3rem; color: var(--navy-900); margin-bottom: 20px; font-weight: 800; display: flex; align-items: center; gap: 10px;">
                        <i data-lucide="upload-cloud" style="color: var(--ocean-500); width: 24px; height: 24px;"></i>
                        <span>Unggah Bukti Pembayaran</span>
                    </h3>

                    <form action="{{ route('pemesanan.pembayaran.store', $booking->booking_code) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">Metode Pembayaran</label>
                            <select name="method" class="form-input" required style="border-radius: var(--radius-md);">
                                <option value="bank_transfer">Transfer Bank Resmi</option>
                                <option value="ewallet">E-Wallet (GoPay/OVO/Dana)</option>
                                <option value="qris">QRIS Instan</option>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">Nama Bank Pengirim / Aplikasi Dompet</label>
                            <input type="text" name="bank_name" class="form-input" placeholder="Contoh: Bank Mandiri / Bank Jatim / OVO" required style="border-radius: var(--radius-md);">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">Nama Pengirim / Pemilik Rekening</label>
                                <input type="text" name="account_name" class="form-input" placeholder="Nama lengkap pengirim" required style="border-radius: var(--radius-md);">
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 6px; display: block;">No. Rekening / No. HP Pengirim</label>
                                <input type="text" name="account_number" class="form-input" placeholder="No. rekening / No. telepon" required style="border-radius: var(--radius-md);">
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 28px;">
                            <label style="color: var(--slate-700); font-weight: 600; margin-bottom: 8px; display: block;">Foto / Screenshot Bukti Transfer (Format JPG, JPEG, PNG | Maks 5MB)</label>
                            <input type="file" name="proof_image" id="proofImageSelect" class="form-input" style="padding-top: 12px; border-radius: var(--radius-md);" required accept="image/*" onchange="previewImage(event)">
                            
                            <div id="proofPreview" style="display:none; margin-top: 16px;">
                                <span style="font-size: 0.8rem; color: var(--slate-500); display: block; margin-bottom: 6px; font-weight: 600;">PRATINJAU BUKTI TRANSFER:</span>
                                <img id="previewImg" alt="Preview bukti pembayaran" style="max-width: 100%; height: auto; border-radius: var(--radius-md); border: 1px solid var(--slate-200); max-height: 250px; object-fit: contain; display: block;">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg" style="border-radius: var(--radius-full); font-weight: 800;">
                            Kirim Bukti Pembayaran <i data-lucide="check" style="width: 20px; height: 20px;"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Summary Sidebar --}}
            <div class="glass-card" style="padding: 32px 24px; position: sticky; top: 100px; border-radius: var(--radius-xl);">
                <h3 style="font-size: 1.25rem; color: var(--navy-900); margin-bottom: 16px; border-bottom: 1px solid var(--slate-200); padding-bottom: 16px; font-weight: 800;">Detail Tagihan</h3>

                <div style="font-size: 0.95rem; margin-bottom: 20px; text-align: center; background: #F8FAFC; padding: 16px; border-radius: var(--radius-lg); border: 1px solid var(--slate-200);">
                    <div style="font-size: 0.8rem; color: var(--slate-500); margin-bottom: 4px; font-weight: 600; text-transform: uppercase;">Kode Pemesanan</div>
                    <div style="font-weight: 900; color: var(--navy-900); font-size: 1.4rem; letter-spacing: 1px;">{{ $booking->booking_code }}</div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.9rem; border-bottom: 1px solid var(--slate-200); padding-bottom: 20px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--slate-500); font-weight: 500;">Rute Pelayaran</span>
                        <span style="color: var(--navy-900); font-weight: 700;">{{ $booking->schedule->route->origin_code }} → {{ $booking->schedule->route->destination_code }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--slate-500); font-weight: 500;">Kelas Kabin</span>
                        <span style="color: var(--navy-900); font-weight: 700; text-transform: capitalize;">{{ $booking->ticket_class }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--slate-500); font-weight: 500;">Total Penumpang</span>
                        <span style="color: var(--navy-900); font-weight: 700;">{{ $booking->passenger_count }} Orang</span>
                    </div>
                </div>

                <div style="font-size: 0.9rem;">
                    <div style="display: flex; justify-content: space-between; font-size: 1.1rem; align-items: center;">
                        <span style="color: var(--navy-900); font-weight: 800;">Total Bayar</span>
                        <span style="color: var(--ocean-600); font-weight: 900; font-size: 1.25rem;">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div style="margin-top: 28px; background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.2); border-radius: var(--radius-lg); padding: 18px; font-size: 0.85rem; color: #D97706; display: flex; gap: 10px;">
                    <i data-lucide="hourglass" style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;"></i>
                    <div style="flex: 1;">
                        Selesaikan pembayaran sebelum:<br>
                        <strong style="display: block; margin-top: 2px; color: var(--navy-900);">{{ $booking->expires_at->translatedFormat('d M Y, H:i') }} WIB</strong>
                        <span style="display:block;margin-top:8px;font-size:0.8rem;" id="countdownContainer" data-time="{{ $booking->expires_at->toIso8601String() }}">
                            Sisa waktu: <strong id="countdownTimer" style="color: #DC2626;">--:--:--</strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function copyToClipboard(text, button) {
        navigator.clipboard.writeText(text).then(() => {
            const originalText = button.innerText;
            button.innerText = 'Tersalin!';
            button.classList.add('copied');
            setTimeout(() => {
                button.innerText = originalText;
                button.classList.remove('copied');
            }, 2000);
        });
    }

    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('proofPreview');
        const img = document.getElementById('previewImg');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Countdown Timer logic
    function startCountdown() {
        const container = document.getElementById('countdownContainer');
        const timerText = document.getElementById('countdownTimer');
        if (!container || !timerText) return;

        const targetTimeStr = container.getAttribute('data-time');
        const targetDate = new Date(targetTimeStr).getTime();

        const interval = setInterval(() => {
            const now = new Date().getTime();
            const diff = targetDate - now;

            if (diff <= 0) {
                clearInterval(interval);
                timerText.innerText = "Waktu Habis";
                timerText.style.color = "#EF4444";
                return;
            }

            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            const displayHours = hours.toString().padStart(2, '0');
            const displayMinutes = minutes.toString().padStart(2, '0');
            const displaySeconds = seconds.toString().padStart(2, '0');

            timerText.innerText = `${displayHours}:${displayMinutes}:${displaySeconds}`;
        }, 1000);
    }

    document.addEventListener('DOMContentLoaded', () => {
        startCountdown();
    });
</script>
@endpush
