<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\SlotDitahan;
use App\Exceptions\SlotTerisi;
use App\Http\Controllers\Controller;
use App\Http\Requests\DaftarSlotRequest;
use App\Http\Requests\TahanSlotRequest;
use App\Http\Resources\ReservasiResource;
use App\Models\Reservasi;
use App\Support\JadwalSlot;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    // GET /api/v1/slot?tanggal=YYYY-MM-DD
    public function slot(DaftarSlotRequest $request)
    {
        $tanggal = $request->validated()['tanggal'];

        $terisi = Reservasi::whereDate('tanggal', $tanggal)->pluck('jam_mulai')->all();

        $data = array_map(fn (string $jam) => [
            'tanggal' => $tanggal,
            'jam_mulai' => $jam,
            'status' => in_array($jam, $terisi, true) ? 'terisi' : 'kosong',
        ], JadwalSlot::semuaJam());

        return response()->json(['data' => $data]);
    }

    // GET /api/v1/reservasi?tanggal=YYYY-MM-DD (opsional)
    public function index(Request $request)
    {
        $query = Reservasi::query()->orderByDesc('tanggal')->orderBy('jam_mulai');

        if ($request->filled('tanggal')) {
            $request->validate(['tanggal' => ['date_format:Y-m-d']]);
            $query->whereDate('tanggal', $request->input('tanggal'));
        }

        return ReservasiResource::collection($query->get());
    }

    // POST /api/v1/reservasi
    public function tahan(TahanSlotRequest $request)
    {
        $data = $request->validated();
        $pelaku = (array) $request->attributes->get('pelaku', []);
        if (in_array('pemilik', (array) ($pelaku['peran'] ?? []), true) || ($pelaku['oleh'] ?? '') === 'owner') {
            return response()->json([
                'type' => 'https://httpstatuses.com/403',
                'title' => 'Forbidden',
                'status' => 403,
                'detail' => 'Akses ditolak: peran pemilik hanya memiliki hak baca (scope antrean:baca) dan tidak diizinkan menahan slot reservasi.',
            ], 403, ['Content-Type' => 'application/problem+json']);
        }

        $data['oleh'] = $pelaku['oleh'] ?? 'sistem';
        $data['sub_pelaku'] = $pelaku['sub'] ?? null;
        $data['klien'] = $pelaku['klien'] ?? 'tidak-diketahui';

        $reservasi = DB::transaction(function () use ($data) {
            $sudahAda = Reservasi::whereDate('tanggal', $data['tanggal'])
                ->where('jam_mulai', $data['jam_mulai'])
                ->exists();

            if ($sudahAda) {
                throw new SlotTerisi($data['tanggal'], $data['jam_mulai']);
            }

            try {
                $baru = Reservasi::create($data);
            } catch (UniqueConstraintViolationException) {
                // Dua permintaan datang bersamaan: penjaga di basis data menolak yang kedua.
                throw new SlotTerisi($data['tanggal'], $data['jam_mulai']);
            }

            $baru->update(['kode' => sprintf('RSV-%04d', $baru->id)]);

            return $baru;
        });

        // Slot sudah tersimpan: umumkan faktanya ke layanan lain lewat message broker.
        SlotDitahan::dispatch(
            $reservasi->kode,
            $reservasi->tanggal->format('Y-m-d'),
            $reservasi->jam_mulai,
            $reservasi->nama_pelanggan,
            $reservasi->sumber,
        );

        return (new ReservasiResource($reservasi))
            ->response()
            ->setStatusCode(201)
            ->header('Location', url("/api/v1/reservasi/{$reservasi->kode}"));
    }

    // GET /api/v1/reservasi/{kode}
    public function show(Reservasi $reservasi)
    {
        return new ReservasiResource($reservasi);
    }

    // POST /api/v1/reservasi/{kode}/selesaikan
    public function selesaikan(Request $request, string $kode)
    {
        $pelaku = (array) $request->attributes->get('pelaku', []);
        $peran = (array) ($pelaku['peran'] ?? []);

        if (in_array('pemilik', $peran, true) || ($pelaku['oleh'] ?? '') === 'owner') {
            return response()->json([
                'type' => 'https://httpstatuses.com/403',
                'title' => 'Forbidden',
                'status' => 403,
                'detail' => 'Akses ditolak: peran pemilik hanya memiliki hak baca (scope antrean:baca) dan tidak diizinkan menyelesaikan pesanan.',
            ], 403, ['Content-Type' => 'application/problem+json']);
        }

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'string', 'in:tunai,qris,transfer,DANA,TUNAI,QRIS,TRANSFER'],
        ]);

        return DB::transaction(function () use ($kode, $validated, $pelaku) {
            $reservasi = Reservasi::where('kode', $kode)
                ->lockForUpdate()
                ->first();

            if (! $reservasi) {
                return response()->json([
                    'type' => 'https://httpstatuses.com/404',
                    'title' => 'Not Found',
                    'status' => 404,
                    'detail' => "Reservasi dengan kode {$kode} tidak ditemukan.",
                ], 404, ['Content-Type' => 'application/problem+json']);
            }

            if ($reservasi->status === 'SELESAI') {
                return response()->json([
                    'type' => 'https://httpstatuses.com/409',
                    'title' => 'Conflict',
                    'status' => 409,
                    'detail' => "Pesanan {$kode} sudah diselesaikan dengan nomor struk {$reservasi->no_struk}.",
                ], 409, ['Content-Type' => 'application/problem+json']);
            }

            $noStruk = sprintf('STR-%04d', $reservasi->id);
            $waktuBayar = now();

            $reservasi->update([
                'status' => 'SELESAI',
                'no_struk' => $noStruk,
                'metode_pembayaran' => strtolower($validated['metode_pembayaran']) === 'dana' ? 'DANA' : strtolower($validated['metode_pembayaran']),
                'dibayar_pada' => $waktuBayar,
                'diselesaikan_oleh' => $pelaku['oleh'] ?? 'sistem',
            ]);

            return response()->json([
                'data' => [
                    'kode' => $reservasi->kode,
                    'status' => $reservasi->status,
                    'status_pembayaran' => 'LUNAS',
                    'no_struk' => $reservasi->no_struk,
                    'metode_pembayaran' => $reservasi->metode_pembayaran,
                    'dibayar_pada' => $waktuBayar->toIso8601String(),
                    'diselesaikan_oleh' => $reservasi->diselesaikan_oleh,
                ],
            ], 200);
        });
    }
}
