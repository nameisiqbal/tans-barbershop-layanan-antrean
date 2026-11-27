@extends('layouts.app')
@section('title', "Buku Reservasi — Tan's Barbershop")
@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <h1 class="text-xl font-bold text-slate-900 mb-1">Buku Riwayat Reservasi</h1>
    <p class="text-sm text-slate-500 mb-6">Pantau daftar reservasi per tanggal dan periksa detail serta jejak audit pelaku transaksi.</p>
    <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-800">
        Kerangka halaman <strong>Buku Riwayat Reservasi</strong> siap dikembangkan di file <code>resources/views/layanan/riwayat.blade.php</code>.
    </div>
</div>
@endsection
@push('scripts')
<script>
    window.onUserReady = function (user, roles) { console.log('Buku Reservasi siap:', user, roles); };
</script>
@endpush
