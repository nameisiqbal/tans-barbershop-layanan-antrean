@extends('layouts.app')
@section('title', "Buku Riwayat Reservasi — Tan's Barbershop")
@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-[#141417] border border-amber-500/20 rounded-2xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xl">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-400">Audit &amp; Transaction Log</span>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">Buku Riwayat Reservasi</h1>
            <p class="text-sm text-stone-400 mt-1">Catatan seluruh transaksi penahanan slot pelanggan secara terpusat.</p>
        </div>
        <button onclick="muatRiwayat()" class="bg-amber-500 hover:bg-amber-400 text-stone-950 px-5 py-2.5 rounded-xl text-sm font-bold transition shadow-lg shadow-amber-500/15 cursor-pointer">
            Refresh Data
        </button>
    </div>

    <!-- Table Card -->
    <div class="bg-[#141417] border border-stone-800/90 rounded-2xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#0b0b0c] border-b border-stone-800 text-amber-400/90 uppercase text-[11px] tracking-wider">
                        <th class="py-4 px-5">Kode Reservasi</th>
                        <th class="py-4 px-5">Tanggal &amp; Jam</th>
                        <th class="py-4 px-5">Nama Pelanggan</th>
                        <th class="py-4 px-5">Sumber</th>
                        <th class="py-4 px-5">Dibuat Oleh</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-riwayat" class="divide-y divide-stone-800/80 text-stone-200">
                    <tr><td colspan="7" class="py-10 text-center text-stone-500">Memuat data buku reservasi...</td></tr>
                </tbody>
            </table>
        </div>

        <!-- RBAC Negative Test Section for Owner -->
        <div id="uji-rbac-pemilik" class="hidden p-5 bg-rose-950/20 border-t border-rose-500/25 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-rose-400">Pengujian Keamanan OAuth 2.0 Scope (RBAC)</div>
                <p class="text-xs text-stone-400 mt-0.5">Akun Pemilik hanya memiliki scope <code class="text-amber-300">antrean:baca</code> tanpa <code class="text-rose-300">antrean:tulis</code>.</p>
            </div>
            <button onclick="ujiAksesTulisDitolak()" class="bg-rose-600 hover:bg-rose-500 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-lg shadow-rose-600/20 shrink-0 cursor-pointer">
                Simulasi Buat Reservasi via API (Uji 403)
            </button>
        </div>
    </div>

    <!-- Detail Modal / Panel -->
    <div id="panel-detail" class="hidden bg-[#141417] border border-amber-500/30 rounded-2xl p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-stone-800">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-amber-400">API Response Inspector</span>
                <h2 class="font-display text-lg font-bold text-white">Detail Transaksi Reservasi (<code id="detail-id" class="text-amber-400"></code>)</h2>
            </div>
            <button onclick="document.getElementById('panel-detail').classList.add('hidden')" class="text-xs text-stone-400 hover:text-white bg-stone-800 px-3 py-1.5 rounded-lg cursor-pointer">Tutup &times;</button>
        </div>
        <pre id="detail-json" class="bg-[#0b0b0c] border border-stone-800 text-emerald-400 p-4 rounded-xl text-xs overflow-x-auto leading-relaxed"></pre>
    </div>
</div>

<!-- Modal Struk Pembayaran -->
<div id="modal-struk" class="hidden fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4">
  <div class="bg-[#141417] border border-amber-500/40 rounded-2xl p-6 max-w-md w-full shadow-2xl space-y-4">
    <div class="flex items-center justify-between border-b border-stone-800 pb-3">
      <div>
        <div class="text-[10px] uppercase tracking-widest text-amber-400 font-bold">Struk Reservasi</div>
        <h3 id="struk-kode" class="font-display text-lg font-bold text-white">STR-XXXX</h3>
      </div>
      <button onclick="document.getElementById('modal-struk').classList.add('hidden')" class="text-xs bg-stone-800 text-stone-300 px-3 py-1.5 rounded-lg cursor-pointer">Tutup</button>
    </div>
    <div id="struk-detail" class="text-xs text-stone-300 space-y-1.5"></div>
  </div>
</div>

@endsection

@push('scripts')
<script>
    let isKapster = false;
    window.onUserReady = function (user, roles) {
        isKapster = Array.isArray(roles) && roles.includes('kapster');
        if (roles.includes('pemilik')) {
            document.getElementById('uji-rbac-pemilik').classList.remove('hidden');
        }
        muatRiwayat();
    };

    async function muatRiwayat() {
        const alertBox = document.getElementById('global-alert');
        if (alertBox) alertBox.classList.add('hidden');
        const tbody = document.getElementById('tabel-riwayat');
        tbody.innerHTML = '<tr><td colspan="7" class="py-10 text-center text-stone-500">Memuat data...</td></tr>';

        try {
            const res = await window.apiFetch('/api/v1/reservasi');
            const list = res.data || [];

            if (!list.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="py-10 text-center text-stone-500">Belum ada transaksi reservasi tercatat.</td></tr>';
                return;
            }

            tbody.innerHTML = list.map(r => {
            const kode = r.kode_reservasi || r.kode || '-';
            const isSelesai = r.status === 'SELESAI';
            const badgeHtml = isSelesai
                ? `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-500/15 text-amber-300 border border-amber-500/30">SELESAI${r.no_struk ? ` &bull; ${r.no_struk}` : ''}</span>`
                : `<span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">${r.status || 'DITAHAN'}</span>`;
            const btnSelesai = (!isSelesai && isKapster)
                ? `<button onclick="selesaikanReservasi('${kode}')" class="text-xs bg-amber-500 hover:bg-amber-400 text-stone-950 px-3 py-1.5 rounded-lg font-bold transition cursor-pointer mr-1.5">Selesaikan Pesanan</button>`
                : '';
            return `
                <tr class="hover:bg-stone-900/70 transition">
                    <td class="py-3.5 px-5 font-bold text-amber-400">${kode}</td>
                    <td class="py-3.5 px-5 text-stone-300">${r.tanggal} &bull; <span class="font-semibold text-white">${r.jam_mulai}</span></td>
                    <td class="py-3.5 px-5 font-medium text-white">${r.nama_pelanggan}</td>
                    <td class="py-3.5 px-5 uppercase text-xs text-stone-400">${r.sumber || '-'}</td>
                    <td class="py-3.5 px-5 text-xs text-stone-400">${r.dibuat_oleh || r.oleh || '-'}</td>
                    <td class="py-3.5 px-5">${badgeHtml}</td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        ${btnSelesai}
                        <button onclick="lihatDetail('${kode}')" class="text-xs bg-stone-800 hover:bg-amber-500 text-stone-200 hover:text-stone-950 px-3.5 py-1.5 rounded-lg font-semibold transition cursor-pointer">
                            Detail
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
        } catch (err) {
            tbody.innerHTML = '<tr><td colspan="7" class="py-8 text-center text-rose-400">Gagal memuat buku reservasi.</td></tr>';
        }
    }

    
async function selesaikanReservasi(kode) {
    const metode = prompt('Metode pembayaran (tunai / qris / transfer):', 'tunai');
    if (!metode) return;
    try {
        const res = await window.apiFetch(`/api/v1/reservasi/${kode}/selesaikan`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ metode_pembayaran: metode.trim() })
        });
        const data = res.data || res;
        document.getElementById('struk-kode').textContent = data.no_struk || kode;
        document.getElementById('struk-detail').innerHTML = `
            <div>Kode: <strong class="text-white">${kode}</strong></div>
            <div>Status: <strong class="text-amber-300">${data.status || 'SELESAI'}</strong></div>
            <div>Metode: <strong class="text-white">${data.metode_pembayaran || metode}</strong></div>
            <div>Diselesaikan oleh: <strong class="text-white">${data.diselesaikan_oleh || '-'}</strong></div>
        `;
        document.getElementById('modal-struk').classList.remove('hidden');
        await muatRiwayat();
    } catch (err) {
        alert(err?.message || 'Gagal menyelesaikan reservasi.');
    }
}

    async function lihatDetail(kode) {
        try {
            const res = await window.apiFetch(`/api/v1/reservasi/${kode}`);
            document.getElementById('detail-id').textContent = kode;
            document.getElementById('detail-json').textContent = JSON.stringify(res.data || res, null, 2);
            document.getElementById('panel-detail').classList.remove('hidden');
        } catch (err) {
            console.error(err);
        }
    }

    async function ujiAksesTulisDitolak() {
        try {
            await window.apiFetch('/api/v1/reservasi', {
                method: 'POST',
                headers: { 'Idempotency-Key': 'uji-403-' + Date.now() },
                body: JSON.stringify({
                    tanggal: new Date().toISOString().split('T')[0],
                    jam_mulai: '19:30',
                    nama_pelanggan: 'Uji Pemilik Tanpa Izin',
                    sumber: 'online'
                })
            });
        } catch (err) {
            // Alert HTTP 403 otomatis tampil di atas halaman
        }
    }
</script>
@endpush
