@extends('layouts.app')
@section('title', "Masuk — Tan's Barbershop")
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center py-6">
    <!-- Left Editorial Showcase (Barberking Inspired) -->
    <div class="lg:col-span-7 space-y-6">
        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/25 text-amber-400 text-xs font-semibold tracking-wider uppercase">
            <span>The Art of Classic Grooming</span>
        </div>
        <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white leading-tight">
            Where Tradition Meets <span class="text-amber-400 italic">Modern Precision.</span>
        </h1>
        <p class="text-stone-400 text-base leading-relaxed max-w-xl">
            Nikmati pengalaman pangkas rambut premium tanpa perlu menunggu lama di ruang tunggu. Pesan slot jadwal Anda secara daring dengan sistem antrean terintegrasi.
        </p>

        <!-- Service Highlights -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
            <div class="bg-[#141417] border border-stone-800/90 p-4 rounded-xl">
                <div class="text-amber-400 font-display font-bold text-lg">Gentleman's Cut</div>
                <div class="text-xs text-stone-400 mt-1">Potongan presisi, keramas &amp; pijat relaksasi.</div>
                <div class="text-xs font-bold text-amber-500 mt-2">30 Menit &bull; Rp 55.000</div>
            </div>
            <div class="bg-[#141417] border border-stone-800/90 p-4 rounded-xl">
                <div class="text-amber-400 font-display font-bold text-lg">Royal Shave</div>
                <div class="text-xs text-stone-400 mt-1">Handuk hangat, cukur klasik &amp; aftershave balm.</div>
                <div class="text-xs font-bold text-amber-500 mt-2">30 Menit &bull; Rp 45.000</div>
            </div>
            <div class="bg-[#141417] border border-stone-800/90 p-4 rounded-xl">
                <div class="text-amber-400 font-display font-bold text-lg">Full Grooming</div>
                <div class="text-xs text-stone-400 mt-1">Paket lengkap haircut, beard trim &amp; hair tonic.</div>
                <div class="text-xs font-bold text-amber-500 mt-2">60 Menit &bull; Rp 85.000</div>
            </div>
        </div>
    </div>

    <!-- Right Login Card -->
    <div class="lg:col-span-5">
        <div class="bg-[#141417] border border-amber-500/20 rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-7 sm:p-8 border-b border-stone-800/80 text-center bg-gradient-to-b from-stone-900/90 to-[#141417]">
                <span class="text-[11px] uppercase tracking-[0.2em] text-amber-400 font-bold">Member &amp; Staff Portal</span>
                <h2 class="font-display text-2xl font-bold text-white mt-1.5">Akses Layanan Antrean</h2>
                <p class="text-xs text-stone-400 mt-1.5">Autentikasi Single Sign-On menggunakan OAuth 2.0 PKCE</p>
            </div>

            <div class="p-7 sm:p-8">
                <div id="login-status" class="text-xs text-center text-amber-400 font-medium mb-3"></div>

                <button id="btn-login" onclick="startPkceLogin()" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-stone-950 font-bold py-3.5 px-5 rounded-xl transition shadow-lg shadow-amber-500/20 flex items-center justify-center space-x-2.5 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                    <span>Masuk dengan Keycloak (OAuth 2.0)</span>
                </button>

                <div class="mt-6 pt-5 border-t border-stone-800">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400 mb-3">Kredensial Uji Peran (Password: <code class="text-amber-300">password123</code>)</p>
                    <div class="grid grid-cols-3 gap-2 text-xs">
                        <div class="bg-[#0b0b0c] border border-stone-800 p-2.5 rounded-lg">
                            <div class="font-bold text-white">raka</div>
                            <div class="text-amber-400 text-[11px]">Pelanggan</div>
                        </div>
                        <div class="bg-[#0b0b0c] border border-stone-800 p-2.5 rounded-lg">
                            <div class="font-bold text-white">tans</div>
                            <div class="text-emerald-400 text-[11px]">Kapster</div>
                        </div>
                        <div class="bg-[#0b0b0c] border border-stone-800 p-2.5 rounded-lg">
                            <div class="font-bold text-white">owner</div>
                            <div class="text-sky-400 text-[11px]">Pemilik</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function base64UrlEncode(buffer) {
        return btoa(String.fromCharCode(...new Uint8Array(buffer))).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }

    async function generatePkce() {
        const array = new Uint8Array(32);
        crypto.getRandomValues(array);
        const verifier = base64UrlEncode(array);
        const digest = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(verifier));
        return { verifier, challenge: base64UrlEncode(digest) };
    }

    async function startPkceLogin() {
        const { verifier, challenge } = await generatePkce();
        sessionStorage.setItem('pkce_verifier', verifier);
        const authUrl = new URL(`${window.OIDC_CONFIG.issuer}/protocol/openid-connect/auth`);
        authUrl.searchParams.set('client_id', window.OIDC_CONFIG.clientId);
        authUrl.searchParams.set('response_type', 'code');
        authUrl.searchParams.set('scope', window.OIDC_CONFIG.scopes);
        authUrl.searchParams.set('redirect_uri', window.OIDC_CONFIG.redirectUri);
        authUrl.searchParams.set('code_challenge', challenge);
        authUrl.searchParams.set('code_challenge_method', 'S256');
        window.location.href = authUrl.toString();
    }

    document.addEventListener('DOMContentLoaded', async () => {
        const params = new URLSearchParams(window.location.search);
        const oauthError = params.get('error_description') || params.get('error');
        if (oauthError) {
            window.showAlert('OAuth Error: ' + oauthError, 'error');
        }

        const authError = sessionStorage.getItem('auth_error');
        if (authError) {
            window.showAlert(authError, 'error');
            sessionStorage.removeItem('auth_error');
        }

        const code = params.get('code');
        if (!code) return;

        document.getElementById('login-status').textContent = 'Menukar authorization code dengan JWT token...';
        document.getElementById('btn-login').disabled = true;

        try {
            const body = new URLSearchParams({
                grant_type: 'authorization_code',
                client_id: window.OIDC_CONFIG.clientId,
                code: code,
                redirect_uri: window.OIDC_CONFIG.redirectUri,
                code_verifier: sessionStorage.getItem('pkce_verifier')
            });

            const res = await fetch(`${window.OIDC_CONFIG.issuer}/protocol/openid-connect/token`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: body.toString()
            });

            const tokenData = await res.json();
            if (!res.ok) throw new Error(tokenData.error_description || 'Gagal menukar kode PKCE.');

            sessionStorage.setItem('access_token', tokenData.access_token);
            if (tokenData.id_token) sessionStorage.setItem('id_token', tokenData.id_token);
            sessionStorage.removeItem('pkce_verifier');

            const profil = await window.apiFetch('/api/v1/saya');
            const user = profil.data || profil;
            const roles = user.peran || user.roles || [];

            window.location.href = (roles.includes('pemilik') && !roles.includes('kapster'))
                ? "{{ route('riwayat') }}"
                : "{{ route('pemesanan') }}";
        } catch (err) {
            window.showAlert('Login gagal: ' + err.message, 'error');
            document.getElementById('btn-login').disabled = false;
            document.getElementById('login-status').textContent = '';
        }
    });
</script>
@endpush
