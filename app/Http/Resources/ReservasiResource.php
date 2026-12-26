<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservasiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'kode' => $this->kode,
            'tanggal' => optional($this->tanggal)->format('Y-m-d') ?? (string) $this->tanggal,
            'jam_mulai' => $this->jam_mulai,
            'nama_pelanggan' => $this->nama_pelanggan,
            'sumber' => $this->sumber,
            'status' => $this->status ?? 'DITAHAN',
            'no_struk' => $this->no_struk,
            'metode_pembayaran' => $this->metode_pembayaran,
            'dibayar_pada' => $this->dibayar_pada,
            'diselesaikan_oleh' => $this->diselesaikan_oleh,
            'oleh' => $this->oleh,
            'klien' => $this->klien,
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
