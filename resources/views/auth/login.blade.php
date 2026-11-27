@extends('layouts.app')
@section('title', "Masuk — Tan's Barbershop")
@section('content')
<div class="max-w-md mx-auto mt-12 bg-white p-8 rounded-xl shadow-sm border border-slate-200 text-center">
    <h1 class="text-2xl font-bold text-slate-900 mb-2">Tan's Barbershop</h1>
    <p class="text-sm text-slate-500 mb-6">Masuk menggunakan akun Keycloak untuk mengakses layanan antrean.</p>
    <div id="login-status" class="text-xs text-slate-500 mb-4"></div>
    <button id="btn-login" onclick="startPkceLogin()" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 px-4 rounded-lg transition">
        Masuk dengan Keycloak (OAuth 2.0)
    </button>
    <div class="mt-6 pt-4 border-t text-left text-xs text-slate-500 space-y-1">
        <p class="font-semibold text-slate-700">Akun Demo Tersedia:</p>
        <p>• <code class="bg-slate-100 px-1 rounded">raka</code> — Role: Pelanggan</p>
        <p>• <code class="bg-slate-100 px-1 rounded">tans</code> — Role: Kapster</p>
        <p>• <code class="bg-slate-100 px-1 rounded">owner</code> — Role: Pemilik</p>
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
        const authError = sessionStorage.getItem('auth_error');
        if (authError) { window.showAlert(authError, 'error'); sessionStorage.removeItem('auth_error'); }
        const code = new URLSearchParams(window.location.search).get('code');
        if (!code) return;
        document.getElementById('login-status').textContent = 'Memproses token autentikasi...';
        document.getElementById('btn-login').disabled = true;
        try {
            const body = new URLSearchParams({
                grant_type: 'authorization_code', client_id: window.OIDC_CONFIG.clientId,
                code: code, redirect_uri: window.OIDC_CONFIG.redirectUri,
                code_verifier: sessionStorage.getItem('pkce_verifier')
            });
            const res = await fetch(`${window.OIDC_CONFIG.issuer}/protocol/openid-connect/token`, {
                method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: body.toString()
            });
            const tokenData = await res.json();
            if (!res.ok) throw new Error(tokenData.error_description || 'Gagal menukar kode PKCE.');
            sessionStorage.setItem('access_token', tokenData.access_token);
            if (tokenData.id_token) sessionStorage.setItem('id_token', tokenData.id_token);
            sessionStorage.removeItem('pkce_verifier');
            const profil = await window.apiFetch('/api/v1/saya');
            const user = profil.data || profil;
            const roles = user.peran || user.roles || [];
            window.location.href = (roles.includes('pemilik') && !roles.includes('kapster')) ? "{{ route('riwayat') }}" : "{{ route('pemesanan') }}";
        } catch (err) {
            window.showAlert('Login gagal: ' + err.message, 'error');
            document.getElementById('btn-login').disabled = false;
            document.getElementById('login-status').textContent = '';
        }
    });
</script>
@endpush
