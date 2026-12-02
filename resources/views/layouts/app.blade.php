<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Tan's Barbershop — Classic Grooming & Queue")</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; color-scheme: dark; }
        .font-display { font-family: 'Playfair Display', serif; }
        input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(0.85) sepia(0.4) saturate(3) hue-rotate(5deg); cursor: pointer; }
    </style>
</head>
<body class="bg-[#0b0b0c] text-stone-100 min-h-screen flex flex-col selection:bg-amber-500 selection:text-stone-950">
    <!-- Top Accent Strip -->
    <div class="bg-gradient-to-r from-amber-700 via-amber-500 to-amber-700 text-stone-950 text-[11px] font-bold tracking-[0.2em] uppercase text-center py-1.5 px-4">
        Est. 2026 &bull; Precision Haircuts &amp; Classic Shaves &bull; Online Queue System
    </div>

    <!-- Navbar -->
    <nav class="bg-[#121214]/95 backdrop-blur-md border-b border-amber-500/15 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-8">
                <a href="{{ route('login') }}" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 rounded-full border-2 border-amber-500/80 bg-stone-900 flex items-center justify-center text-amber-400 shadow-lg shadow-amber-500/10 group-hover:bg-amber-500 group-hover:text-stone-950 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                        </svg>
                    </div>
                    <div>
                        <span class="font-display font-bold text-xl tracking-wide text-white block leading-none">TAN'S <span class="text-amber-400">BARBERSHOP</span></span>
                        <span class="text-[10px] uppercase tracking-[0.25em] text-stone-400 font-semibold mt-1 block">Gentleman's Grooming</span>
                    </div>
                </a>

                <div id="nav-links" class="hidden items-center space-x-2 text-sm font-medium">
                    <a id="menu-pemesanan" href="{{ route('pemesanan') }}" class="hidden px-4 py-2 rounded-lg text-stone-300 hover:text-amber-400 hover:bg-stone-900 transition">
                        Pemesanan &amp; POS
                    </a>
                    <a id="menu-riwayat" href="{{ route('riwayat') }}" class="hidden px-4 py-2 rounded-lg text-stone-300 hover:text-amber-400 hover:bg-stone-900 transition">
                        Buku Reservasi
                    </a>
                </div>
            </div>

            <div id="user-info" class="hidden items-center space-x-3 text-sm">
                <div class="hidden sm:flex items-center space-x-2 bg-stone-900 border border-amber-500/25 px-3.5 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span id="user-badge" class="text-xs font-semibold text-amber-200 tracking-wide"></span>
                </div>
                <button onclick="logoutKeycloak()" class="bg-rose-950/60 hover:bg-rose-600 text-rose-300 hover:text-white border border-rose-500/30 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">
                    Logout
                </button>
            </div>
        </div>
    </nav>

    <!-- Global Alert -->
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 mt-5">
        <div id="global-alert" class="hidden p-4 rounded-xl border text-sm font-medium shadow-xl"></div>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#121214] border-t border-stone-800/90 py-5 text-xs text-stone-500 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span class="font-display text-stone-400 text-sm">Tan's Barbershop &mdash; <span class="italic text-amber-500/80">Sharp Look, Timeless Style</span></span>
            <span class="tracking-wider uppercase text-[11px] text-stone-500">OAuth 2.0 PKCE &bull; Laravel API &bull; RabbitMQ</span>
        </div>
    </footer>

    <script>
        window.OIDC_CONFIG = {
            issuer: "{{ config('services.oidc.issuer', 'http://localhost:8080/realms/tans-barbershop') }}",
            clientId: "antrean-web",
            redirectUri: "{{ url('/login') }}",
            scopes: "openid profile antrean:baca antrean:tulis"
        };

        window.showAlert = function (message, type = 'error') {
            const el = document.getElementById('global-alert');
            el.className = 'p-4 rounded-xl border text-sm font-medium mb-4 flex items-center justify-between shadow-xl ' + (
                type === 'success'
                    ? 'bg-emerald-950/90 border-emerald-500/40 text-emerald-300'
                    : 'bg-rose-950/90 border-rose-500/50 text-rose-300'
            );
            el.innerHTML = `<span>${message}</span><button onclick="this.parentElement.classList.add('hidden')" class="ml-4 text-base opacity-70 hover:opacity-100 cursor-pointer">&times;</button>`;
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
                sessionStorage.setItem('auth_error', 'Sesi berakhir atau token tidak valid (HTTP 401). Silakan login kembali.');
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

            if (!token) {
                if (!isLoginPage) window.location.href = "{{ route('login') }}";
                return;
            }

            if (!isLoginPage) {
                try {
                    const profil = await window.apiFetch('/api/v1/saya');
                    window.CURRENT_USER = profil.data || profil;
                    const roles = window.CURRENT_USER.peran || window.CURRENT_USER.roles || [];
                    const username = window.CURRENT_USER.username || window.CURRENT_USER.preferred_username || 'Pengguna';

                    document.getElementById('nav-links').classList.replace('hidden', 'flex');
                    document.getElementById('user-info').classList.replace('hidden', 'flex');
                    document.getElementById('user-badge').textContent = `${username.toUpperCase()} • ${roles.join(', ')}`;

                    const menuPemesanan = document.getElementById('menu-pemesanan');
                    const menuRiwayat = document.getElementById('menu-riwayat');

                    if (roles.includes('pelanggan') || roles.includes('kapster')) {
                        menuPemesanan.classList.remove('hidden');
                        if (window.location.pathname === '/pemesanan') {
                            menuPemesanan.classList.add('bg-amber-500/15', 'text-amber-400', 'border', 'border-amber-500/30');
                        }
                    }
                    if (roles.includes('kapster') || roles.includes('pemilik')) {
                        menuRiwayat.classList.remove('hidden');
                        if (window.location.pathname === '/riwayat') {
                            menuRiwayat.classList.add('bg-amber-500/15', 'text-amber-400', 'border', 'border-amber-500/30');
                        }
                    }

                    if (typeof window.onUserReady === 'function') {
                        window.onUserReady(window.CURRENT_USER, roles);
                    }
                } catch (e) {
                    console.error(e);
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
