<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Tan's Barbershop — Layanan Antrean")</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-slate-900 text-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <span class="font-bold text-lg tracking-wide text-amber-400">Tan's Barbershop</span>
                <div id="nav-links" class="hidden space-x-4 text-sm">
                    <a id="menu-pemesanan" href="{{ route('pemesanan') }}" class="hover:text-amber-300 hidden">Pemesanan (POS)</a>
                    <a id="menu-riwayat" href="{{ route('riwayat') }}" class="hover:text-amber-300 hidden">Buku Reservasi</a>
                </div>
            </div>
            <div id="user-info" class="hidden items-center space-x-4 text-sm">
                <span id="user-badge" class="bg-slate-800 border border-slate-700 px-3 py-1 rounded-full text-xs"></span>
                <button onclick="logoutKeycloak()" class="bg-rose-600 hover:bg-rose-700 px-3 py-1.5 rounded text-xs font-medium">Logout</button>
            </div>
        </div>
    </nav>
    <div class="max-w-5xl w-full mx-auto px-4 mt-4">
        <div id="global-alert" class="hidden p-4 rounded-lg border text-sm font-medium"></div>
    </div>
    <main class="max-w-5xl w-full mx-auto px-4 py-6 flex-grow">
        @yield('content')
    </main>
    <footer class="bg-white border-t py-3 text-center text-xs text-slate-500">
        Tan's Barbershop &mdash; Sistem Layanan Antrean &amp; Reservasi (API Client)
    </footer>
    <script>
        window.OIDC_CONFIG = {
            issuer: "{{ config('services.oidc.issuer', 'http://localhost:8080/realms/tans-barbershop') }}",
            clientId: "antrean-web",
            redirectUri: "{{ url('/login') }}",
            scopes: "openid profile email antrean:baca antrean:tulis"
        };
        window.showAlert = function (message, type = 'error') {
            const el = document.getElementById('global-alert');
            el.className = 'p-4 rounded-lg border text-sm font-medium mb-4 ' + (type === 'success' ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-rose-50 border-rose-300 text-rose-800');
            el.textContent = message;
            el.classList.remove('hidden');
        };
        window.apiFetch = async function (url, options = {}) {
            const token = sessionStorage.getItem('access_token');
            const headers = { 'Accept': 'application/json', 'Content-Type': 'application/json', ...(options.headers || {}) };
            if (token) headers['Authorization'] = 'Bearer ' + token;
            const response = await fetch(url, { ...options, headers });
            const data = await response.json().catch(() => ({}));
            if (response.status === 401) {
                sessionStorage.removeItem('access_token');
                sessionStorage.setItem('auth_error', 'Sesi berakhir atau token tidak valid (401). Silakan login kembali.');
                window.location.href = "{{ route('login') }}";
                throw new Error('Unauthorized (401)');
            }
            if (!response.ok) {
                const detail = data.detail || data.message || `Terjadi kesalahan (HTTP ${response.status})`;
                window.showAlert(`[HTTP ${response.status}] ${detail}`, 'error');
                throw { status: response.status, data };
            }
            return data;
        };
        window.logoutKeycloak = function () {
            const idToken = sessionStorage.getItem('id_token');
            sessionStorage.clear();
            const logoutUrl = new URL(`${window.OIDC_CONFIG.issuer}/protocol/openid-connect/logout`);
            logoutUrl.searchParams.set('post_logout_redirect_uri', window.OIDC_CONFIG.redirectUri);
            logoutUrl.searchParams.set('client_id', window.OIDC_CONFIG.clientId);
            if (idToken) logoutUrl.searchParams.set('id_token_hint', idToken);
            window.location.href = logoutUrl.toString();
        };
        document.addEventListener('DOMContentLoaded', async () => {
            const isLoginPage = window.location.pathname === '/login';
            const token = sessionStorage.getItem('access_token');
            if (!token) { if (!isLoginPage) window.location.href = "{{ route('login') }}"; return; }
            if (!isLoginPage) {
                try {
                    const profil = await window.apiFetch('/api/v1/saya');
                    window.CURRENT_USER = profil.data || profil;
                    const roles = window.CURRENT_USER.peran || window.CURRENT_USER.roles || [];
                    const username = window.CURRENT_USER.username || window.CURRENT_USER.preferred_username || 'Pengguna';
                    document.getElementById('nav-links').classList.replace('hidden', 'flex');
                    document.getElementById('user-info').classList.replace('hidden', 'flex');
                    document.getElementById('user-badge').textContent = `${username} (${roles.join(', ')})`;
                    if (roles.includes('pelanggan') || roles.includes('kapster')) document.getElementById('menu-pemesanan').classList.remove('hidden');
                    if (roles.includes('kapster') || roles.includes('pemilik')) document.getElementById('menu-riwayat').classList.remove('hidden');
                    if (typeof window.onUserReady === 'function') window.onUserReady(window.CURRENT_USER, roles);
                } catch (e) { console.error(e); }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
