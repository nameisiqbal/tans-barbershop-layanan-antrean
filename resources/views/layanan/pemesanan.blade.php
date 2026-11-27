@extends('layouts.app')
@section('title', "Pemesanan Slot (POS) — Tan's Barbershop")
@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-1">Pemesanan &amp; Tahan Slot (POS)</h1>
    <p class="text-sm text-slate-500 mb-6">Pilih tanggal layanan untuk melihat ketersediaan jam dan membuat reservasi baru.</p>
    <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-800">
        Kerangka halaman <strong>Pemesanan (POS)</strong> siap dikembangkan di file <code>resources/views/layanan/pemesanan.blade.php</code>.
    </div>
</div>
@endsection
@push('scripts')
<script>
    window.onUserReady = function (user, roles) { console.log('Pemesanan siap:', user, roles); };
</script>
@endpush
