<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\InteractsWithJwt;
use Tests\TestCase;

class AkunPenggunaAuditTest extends TestCase
{
    use InteractsWithJwt;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->siapkanJwksPalsu();
    }

    public function test_endpoint_saya_menampilkan_identitas_dan_peran_kapster(): void
    {
        $token = $this->buatToken('openid profile antrean:baca antrean:tulis', 'antrean-web', [
            'sub' => 'user-tans-01',
            'preferred_username' => 'tans',
            'realm_access' => ['roles' => ['kapster']],
        ]);

        $this->withToken($token)
            ->getJson('/api/v1/saya')
            ->assertOk()
            ->assertJsonPath('data.jenis', 'pengguna')
            ->assertJsonPath('data.username', 'tans')
            ->assertJsonPath('data.oleh', 'tans')
            ->assertJsonPath('data.peran', ['kapster'])
            ->assertJsonPath('data.klien', 'antrean-web');
    }

    public function test_kapster_membuat_reservasi_walk_in_dan_jejak_audit_tercatat(): void
    {
        Event::fake();

        $token = $this->buatToken('openid profile antrean:baca antrean:tulis', 'antrean-web', [
            'sub' => 'user-tans-01',
            'preferred_username' => 'tans',
            'realm_access' => ['roles' => ['kapster']],
        ]);

        $this->withToken($token)
            ->postJson('/api/v1/reservasi', [
                'tanggal' => '2026-11-25',
                'jam_mulai' => '10:00',
                'nama_pelanggan' => 'Budi Walk-In',
                'sumber' => 'walk-in',
            ])
            ->assertCreated()
            ->assertJsonPath('data.oleh', 'tans')
            ->assertJsonPath('data.klien', 'antrean-web');
    }

    public function test_pemilik_hanya_bisa_membaca_dan_ditolak_saat_menahan_slot(): void
    {
        $token = $this->buatToken('openid profile antrean:baca', 'antrean-web', [
            'sub' => 'user-owner-01',
            'preferred_username' => 'owner',
            'realm_access' => ['roles' => ['pemilik']],
        ]);

        $this->withToken($token)
            ->getJson('/api/v1/slot?tanggal=2026-11-25')
            ->assertOk();

        $this->withToken($token)
            ->postJson('/api/v1/reservasi', [
                'tanggal' => '2026-11-25',
                'jam_mulai' => '10:30',
                'nama_pelanggan' => 'Test Owner',
                'sumber' => 'online',
            ])
            ->assertForbidden();
    }
}
