<?php

namespace App\Http\Middleware;

use App\Http\Problem;
use Closure;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class VerifyJwtToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Authorization', '');
        if (! str_starts_with($header, 'Bearer ')) {
            return $this->unauthorized($request, 'Token Bearer wajib disertakan pada header Authorization.');
        }

        $token = trim(substr($header, 7));
        if ($token === '') {
            return $this->unauthorized($request, 'Token Bearer tidak boleh kosong.');
        }

        try {
            $jwksUrl = (string) config('services.oidc.jwks_url');
            $ttl = (int) config('services.oidc.jwks_cache_ttl', 3600);

            $jwks = Cache::remember('oidc_jwks_'.md5($jwksUrl), $ttl, function () use ($jwksUrl) {
                return Http::timeout(5)->get($jwksUrl)->throw()->json();
            });

            $keySet = JWK::parseKeySet($jwks);
            $payload = (array) JWT::decode($token, $keySet);

            $expectedIssuer = rtrim((string) config('services.oidc.issuer'), '/');
            $tokenIssuer = rtrim((string) ($payload['iss'] ?? ''), '/');
            if ($expectedIssuer !== '' && $tokenIssuer !== $expectedIssuer) {
                return $this->unauthorized($request, 'Issuer token tidak sesuai.');
            }

            $expectedAudience = (string) config('services.oidc.audience');
            $audiences = (array) ($payload['aud'] ?? []);
            if ($expectedAudience !== '' && ! in_array($expectedAudience, $audiences, true)) {
                return $this->unauthorized($request, 'Audience token tidak sesuai.');
            }

            $klien = (string) ($payload['azp'] ?? ($payload['client_id'] ?? 'tidak-diketahui'));
            $username = $payload['preferred_username'] ?? null;
            $sub = $payload['sub'] ?? null;

            $realmAccess = is_object($payload['realm_access'] ?? null)
                ? (array) $payload['realm_access']
                : (array) ($payload['realm_access'] ?? []);
            $semuaPeran = array_values((array) ($realmAccess['roles'] ?? []));
            $peranAplikasi = array_values(array_intersect($semuaPeran, ['pelanggan', 'kapster', 'pemilik']));

            $adalahMesin = is_string($username) && str_starts_with($username, 'service-account-');
            $jenis = ($username && ! $adalahMesin) ? 'pengguna' : 'klien';
            $oleh = $jenis === 'pengguna' ? (string) $username : 'klien:'.$klien;

            $scopes = array_values(array_filter(explode(' ', (string) ($payload['scope'] ?? ''))));

            $request->attributes->set('jwt_claims', $payload);
            $request->attributes->set('jwt_client_id', $klien);
            $request->attributes->set('pelaku', [
                'jenis' => $jenis,
                'sub' => $sub,
                'username' => $jenis === 'pengguna' ? $username : null,
                'oleh' => $oleh,
                'peran' => $peranAplikasi,
                'scope' => $scopes,
                'klien' => $klien,
            ]);
        } catch (Throwable $e) {
            return $this->unauthorized($request, 'Token tidak valid atau sudah kedaluwarsa.');
        }

        return $next($request);
    }

    private function unauthorized(Request $request, string $detail): Response
    {
        return Problem::response(
            $request,
            401,
            'tidak-terautentikasi',
            'Tidak Terautentikasi',
            $detail,
        )->withHeaders(['WWW-Authenticate' => 'Bearer realm="layanan-antrean"']);
    }
}
