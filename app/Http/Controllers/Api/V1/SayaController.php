<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SayaController extends Controller
{
    // GET /api/v1/saya
    public function show(Request $request)
    {
        $pelaku = (array) $request->attributes->get('pelaku', []);

        return response()->json([
            'data' => [
                'jenis' => $pelaku['jenis'] ?? 'klien',
                'sub' => $pelaku['sub'] ?? null,
                'username' => $pelaku['username'] ?? null,
                'oleh' => $pelaku['oleh'] ?? 'tidak-diketahui',
                'peran' => $pelaku['peran'] ?? [],
                'scope' => $pelaku['scope'] ?? [],
                'klien' => $pelaku['klien'] ?? 'tidak-diketahui',
            ],
        ]);
    }
}
