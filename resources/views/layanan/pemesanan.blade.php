@extends('layouts.app')
@section('title', "Pemesanan & Tahan Slot — Tan's Barbershop")
@section('content')
<div class="space-y-6">
    <!-- Hero Header -->
    <div class="bg-[#141417] border border-amber-500/20 rounded-2xl p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 shadow-xl">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-400">Reservation &amp; Point of Sale</span>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">Pemesanan &amp; Tahan Slot Layanan</h1>
            <p class="text-sm text-stone-400 mt-1">Pilih tanggal layanan, lihat ketersediaan kursi secara real-time, dan terbitkan kode antrean.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <!-- Quick Stats -->
            <div class="flex items-center space-x-3 bg-[#0b0b0c] px-4 py-2 rounded-xl border border-stone-800 text-xs">
                <div>
                    <span class="text-stone-500 block text-[10px] uppercase">Tersedia</span>
                    <span id="stat-tersedia" class="font-bold text-emerald-400 text-sm">-</span>
                </div>
                <div class="h-6 w-px bg-stone-800"></div>
                <div>
                    <span class="text-stone-500 block text-[10px] uppercase">Terisi</span>
                    <span id="stat-terisi" class="font-bold text-amber-400 text-sm">-</span>
                </div>
            </div>
            <!-- Date Picker -->
            <div class="flex items-center space-x-2 bg-[#0b0b0c] p-2 rounded-xl border border-stone-800">
                <label for="tanggal" class="text-xs font-semibold uppercase tracking-wider text-stone-400 pl-2">Tanggal:</label>
                <input type="date" id="tanggal" class="bg-stone-900 border border-stone-700 text-amber-300 rounded-lg px-3 py-1.5 text-sm font-semibold focus:outline-none focus:border-amber-500">
                <button onclick="muatSlot()" class="bg-amber-500 hover:bg-amber-400 text-stone-950 px-4 py-1.5 rounded-lg text-sm font-bold transition cursor-pointer">
                    Muat
                </button>
            </div>
        </div>
    </div>

    <!-- 3-Column Full-Width Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Column 1 (Left - 3 cols): Katalog Layanan Barberking Style -->
        <div class="lg:col-span-3 bg-[#141417] border border-stone-800/90 rounded-2xl p-5 shadow-xl flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-400">Service Menu</span>
                <h2 class="font-display text-lg font-bold text-white mt-0.5 mb-4 pb-3 border-b border-stone-800">Daftar Paket Layanan</h2>

                <div class="space-y-3 text-xs">
                    <button type="button" onclick="pilihPaket(this, 'Gentleman\'s Cut', 'Rp 55K')"
                        class="paket-card w-full text-left p-3.5 rounded-xl bg-[#0b0b0c] border border-stone-800 hover:border-amber-500/50 transition cursor-pointer">
                        <div class="flex items-center justify-between font-bold text-white">
                            <span>Gentleman's Cut</span>
                            <span class="text-amber-400">Rp 55K</span>
                        </div>
                        <p class="text-stone-500 mt-1 leading-relaxed">Konsultasi gaya, haircut presisi, keramas &amp; hot towel.</p>
                    </button>

                    <button type="button" onclick="pilihPaket(this, 'Royal Classic Shave', 'Rp 45K')"
                        class="paket-card w-full text-left p-3.5 rounded-xl bg-[#0b0b0c] border border-stone-800 hover:border-amber-500/50 transition cursor-pointer">
                        <div class="flex items-center justify-between font-bold text-white">
                            <span>Royal Classic Shave</span>
                            <span class="text-amber-400">Rp 45K</span>
                        </div>
                        <p class="text-stone-500 mt-1 leading-relaxed">Cukur jenggot klasik, handuk hangat &amp; aftershave balm.</p>
                    </button>

                    <button type="button" onclick="pilihPaket(this, 'King Full Grooming', 'Rp 85K')"
                        class="paket-card w-full text-left p-3.5 rounded-xl bg-[#0b0b0c] border border-stone-800 hover:border-amber-500/50 transition cursor-pointer">
                        <div class="flex items-center justify-between font-bold text-white">
                            <span>King Full Grooming</span>
                            <span class="text-amber-400">Rp 85K</span>
                        </div>
                        <p class="text-stone-500 mt-1 leading-relaxed">Paket lengkap haircut, beard trim, hair tonic &amp; styling.</p>
                    </button>

                    <button type="button" onclick="pilihPaket(this, 'Junior / Student Cut', 'Rp 40K')"
                        class="paket-card w-full text-left p-3.5 rounded-xl bg-[#0b0b0c] border border-stone-800 hover:border-amber-500/50 transition cursor-pointer">
                        <div class="flex items-center justify-between font-bold text-white">
                            <span>Junior / Student Cut</span>
                            <span class="text-amber-400">Rp 40K</span>
                        </div>
                        <p class="text-stone-500 mt-1 leading-relaxed">Potongan rapi untuk pelajar &amp; mahasiswa.</p>
                    </button>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-stone-800 text-[11px] text-stone-400 flex items-center justify-between">
                <span>Jam Operasional</span>
                <span class="font-bold text-amber-400">10:00 &ndash; 20:00 WIB</span>
            </div>
        </div>

        <!-- Column 2 (Center - 5 cols): Slot Grid -->
        <div class="lg:col-span-5 bg-[#141417] border border-stone-800/90 rounded-2xl p-5 sm:p-6 shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5 pb-3 border-b border-stone-800">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-400">Real-Time Availability</span>
                    <h2 class="font-display text-lg font-bold text-white mt-0.5">Pilih Slot Jam Kursi</h2>
                </div>
                <div class="flex items-center space-x-3 text-[11px]">
                    <span class="flex items-center gap-1 text-emerald-400"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Kosong</span>
                    <span class="flex items-center gap-1 text-amber-400"><span class="w-2 h-2 rounded-full bg-amber-400"></span> Dipilih</span>
                    <span class="flex items-center gap-1 text-stone-500"><span class="w-2 h-2 rounded-full bg-stone-700"></span> Terisi</span>
                </div>
            </div>

            <div id="slot-container" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <div class="col-span-full text-center text-stone-400 py-12 text-sm">Memuat ketersediaan slot dari server...</div>
            </div>
        </div>

        <!-- Column 3 (Right - 4 cols): Form Booking -->
        <div class="lg:col-span-4 bg-[#141417] border border-amber-500/25 rounded-2xl p-5 sm:p-6 shadow-xl flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-400">Booking Confirmation</span>
                <h2 class="font-display text-lg font-bold text-white mt-0.5 mb-4 pb-3 border-b border-stone-800">Detail Reservasi Pelanggan</h2>

                <form id="form-reservasi" onsubmit="submitReservasi(event)" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-400 mb-1.5">Paket Layanan Terpilih</label>
                        <input type="text" id="paket_layanan" readonly placeholder="Klik paket layanan di sebelah kiri"
                            class="w-full bg-[#0b0b0c] border border-stone-700 rounded-xl px-4 py-2.5 text-sm font-semibold text-amber-300 placeholder-stone-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-400 mb-1.5">Jam Mulai Terpilih</label>
                        <input type="text" id="jam_mulai" readonly required placeholder="Klik salah satu slot jam"
                            class="w-full bg-[#0b0b0c] border border-stone-700 rounded-xl px-4 py-2.5 text-sm font-bold text-amber-400 placeholder-stone-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-400 mb-1.5">Nama Pelanggan</label>
                        <input type="text" id="nama_pelanggan" required placeholder="Contoh: Budi Santoso"
                            class="w-full bg-[#0b0b0c] border border-stone-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-stone-600 focus:outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-400 mb-1.5">Kanal / Sumber Pemesanan</label>
                        <input type="text" id="sumber" readonly
                            class="w-full bg-[#0b0b0c] border border-stone-800 rounded-xl px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-stone-400">
                    </div>

                    <button type="submit" id="btn-submit"
                        class="w-full mt-2 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-stone-950 font-bold py-3 px-5 rounded-xl transition shadow-lg shadow-amber-500/20 cursor-pointer">
                        Simpan &amp; Tahan Slot Reservasi
                    </button>
                </form>
            </div>

            <div class="mt-5 pt-4 border-t border-stone-800 text-[11px] text-stone-500 leading-relaxed">
                Sistem otomatis menerapkan header <code class="text-amber-400/80">Idempotency-Key</code> &amp; memublikasikan event ke <code class="text-amber-400/80">RabbitMQ</code>.
            </div>
        </div>
    </div>

    <!-- Ticket Card Result -->
    <div id="hasil-tiket" class="hidden bg-gradient-to-r from-emerald-950/85 via-[#141417] to-[#141417] border border-emerald-500/40 rounded-2xl p-6 shadow-2xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-400">Tiket Reservasi Berhasil Diterbitkan</span>
                    <div class="font-display text-2xl font-extrabold text-white mt-0.5" id="tiket-kode">-</div>
                    <div class="text-sm text-stone-300 mt-1" id="tiket-detail">-</div>
                </div>
            </div>
            <a id="link-cek-riwayat" href="{{ route('riwayat') }}" class="hidden bg-emerald-500 hover:bg-emerald-400 text-stone-950 px-5 py-2.5 rounded-xl text-sm font-bold transition text-center">
                Cek di Buku Reservasi &rarr;
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let slotTerpilih = null;
    let paketTerpilih = null;

    function pilihPaket(el, namaPaket, hargaPaket) {
        document.querySelectorAll('.paket-card').forEach(card => {
            card.classList.remove('ring-2', 'ring-amber-400', 'border-amber-400', 'bg-amber-500/10');
            card.classList.add('border-stone-800', 'bg-[#0b0b0c]');
        });
        el.classList.remove('border-stone-800', 'bg-[#0b0b0c]');
        el.classList.add('ring-2', 'ring-amber-400', 'border-amber-400', 'bg-amber-500/10');
        paketTerpilih = `${namaPaket} (${hargaPaket})`;
        document.getElementById('paket_layanan').value = paketTerpilih;
    }

    window.onUserReady = function (user, roles) {
        const isKapster = roles.includes('kapster');
        document.getElementById('sumber').value = isKapster ? 'walk-in (Kasir POS)' : 'online (Web)';
        if (isKapster) {
            document.getElementById('link-cek-riwayat').classList.remove('hidden');
        } else {
            document.getElementById('nama_pelanggan').value = user.name || user.username || '';
        }

        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tanggal').value = today;
        muatSlot();
    };

    async function muatSlot() {
        const tanggal = document.getElementById('tanggal').value;
        const container = document.getElementById('slot-container');
        slotTerpilih = null;
        document.getElementById('jam_mulai').value = '';
        container.innerHTML = '<div class="col-span-full text-center text-stone-400 py-10 text-sm">Memuat jadwal slot...</div>';

        try {
            const res = await window.apiFetch(`/api/v1/slot?tanggal=${tanggal}`);
            const daftarSlot = res.data || [];

            if (!daftarSlot.length) {
                container.innerHTML = '<div class="col-span-full text-center text-stone-400 py-10 text-sm">Tidak ada slot tersedia untuk tanggal ini.</div>';
                return;
            }

            let countTersedia = 0;
            let countTerisi = 0;
            container.innerHTML = '';

            daftarSlot.forEach(item => {
                const jam = item.jam_mulai || item.jam || item.waktu;
                const tersedia = item.tersedia !== undefined ? Boolean(item.tersedia) : (item.kosong !== undefined ? Boolean(item.kosong) : ['tersedia', 'kosong'].includes(String(item.status || '').toLowerCase()));
                if (tersedia) countTersedia++; else countTerisi++;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.disabled = !tersedia;
                btn.className = tersedia
                    ? 'slot-btn py-3 px-2 rounded-xl border border-emerald-500/35 bg-emerald-950/30 hover:bg-emerald-900/40 hover:border-emerald-400 text-emerald-300 font-bold text-sm transition text-center cursor-pointer'
                    : 'py-3 px-2 rounded-xl border border-stone-800 bg-[#0b0b0c] text-stone-600 font-semibold text-sm text-center cursor-not-allowed';

                btn.innerHTML = `
                    <div class="text-sm tracking-wide">${jam}</div>
                    <div class="text-[9px] uppercase tracking-widest mt-0.5 ${tersedia ? 'text-emerald-400' : 'text-stone-600'}">
                        ${tersedia ? 'Tersedia' : 'Terisi'}
                    </div>
                `;

                if (tersedia) {
                    btn.onclick = () => {
                        document.querySelectorAll('.slot-btn').forEach(b => {
                            b.classList.remove('ring-2', 'ring-amber-400', 'bg-amber-500/20', 'border-amber-400', 'text-amber-300');
                            b.classList.add('border-emerald-500/35', 'bg-emerald-950/30', 'text-emerald-300');
                        });
                        btn.classList.remove('border-emerald-500/35', 'bg-emerald-950/30', 'text-emerald-300');
                        btn.classList.add('ring-2', 'ring-amber-400', 'bg-amber-500/20', 'border-amber-400', 'text-amber-300');
                        slotTerpilih = jam;
                        document.getElementById('jam_mulai').value = jam;
                    };
                }

                container.appendChild(btn);
            });

            document.getElementById('stat-tersedia').textContent = countTersedia + ' Slot';
            document.getElementById('stat-terisi').textContent = countTerisi + ' Slot';
        } catch (err) {
            container.innerHTML = '<div class="col-span-full text-center text-rose-400 py-8 text-sm">Gagal memuat ketersediaan slot.</div>';
        }
    }

    async function submitReservasi(e) {
        e.preventDefault();
        if (!slotTerpilih) {
            window.showAlert('Silakan klik salah satu slot jam yang tersedia terlebih dahulu.', 'error');
            return;
        }

        const btn = document.getElementById('btn-submit');
        btn.disabled = true;
        btn.textContent = 'Memproses reservasi...';

        try {
            const payload = {
                tanggal: document.getElementById('tanggal').value,
                jam_mulai: slotTerpilih,
                nama_pelanggan: document.getElementById('nama_pelanggan').value,
                sumber: document.getElementById('sumber').value.includes('walk-in') ? 'walk-in' : 'online'
            };

            const res = await window.apiFetch('/api/v1/reservasi', {
                method: 'POST',
                headers: { 'Idempotency-Key': 'ui-' + Date.now() },
                body: JSON.stringify(payload)
            });

            const rsv = res.data || res;
            window.showAlert('Reservasi berhasil dibuat dan slot telah ditahan!', 'success');

            document.getElementById('tiket-kode').textContent = rsv.kode_reservasi || rsv.kode || 'RSV-BARU';
            const infoPaket = paketTerpilih ? ` • Paket: ${paketTerpilih}` : '';
            document.getElementById('tiket-detail').textContent =
                `Pelanggan: ${rsv.nama_pelanggan}${infoPaket} • Jadwal: ${rsv.tanggal} pukul ${rsv.jam_mulai} • Status: ${(rsv.status || 'ditahan').toUpperCase()}`;
            document.getElementById('hasil-tiket').classList.remove('hidden');

            await muatSlot();
        } catch (err) {
            console.error(err);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Simpan & Tahan Slot Reservasi';
        }
    }
</script>
@endpush
