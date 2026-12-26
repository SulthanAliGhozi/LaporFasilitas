<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>@yield('title', 'Dashboard') — LaporFasilitas</title>
    <script>
        (function () {
            if (localStorage.getItem('lf_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f5f7] dark:bg-[#121214] text-slate-800 dark:text-zinc-100 antialiased transition-colors">
    @php
        $user = session('api_user', []);
        $isTechnician = ($user['role'] ?? 'reporter') === 'technician';
        $initials = collect(explode(' ', $user['name'] ?? 'U'))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row p-2 sm:p-4 gap-4 max-w-[1440px] mx-auto">
        {{-- Sidebar Kiri Tel-U Maroon --}}
        <aside class="lf-sidebar-shell w-full lg:w-64 shrink-0 rounded-3xl text-white p-5 flex flex-col justify-between shadow-xl">
            <div class="relative z-10">
                <div class="flex items-center gap-3 px-1">
                    <div class="w-10 h-10 rounded-2xl bg-[#1a1a1d] ring-1 ring-white/25 p-1.5 flex items-center justify-center shadow-md shrink-0">
                        <img src="{{ asset('images/icon.png') }}" alt="LaporFasilitas" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <p class="font-bold text-base leading-tight tracking-tight">LaporFasilitas</p>
                        <p class="text-[11px] text-white/80">HelpDesk FIT</p>
                    </div>
                </div>

                {{-- CTA Utama --}}
                <div class="mt-6">
                    @if ($isTechnician)
                        <a
                            href="{{ route('tickets.index', ['status' => 'in_progress']) }}"
                            class="flex items-center justify-center gap-2 w-full rounded-2xl bg-white text-[#b6252a] hover:bg-slate-50 font-semibold py-2.5 px-4 text-sm leading-none shadow-md hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" />
                            </svg>
                            <span>Tugas Aktif</span>
                        </a>
                    @else
                        <a
                            href="{{ route('tickets.create') }}"
                            class="flex items-center justify-center gap-2 w-full rounded-2xl bg-white text-[#b6252a] hover:bg-slate-50 font-semibold py-2.5 px-4 text-sm leading-none shadow-md hover:-translate-y-0.5 hover:shadow-lg transition-all duration-200"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Buat Laporan</span>
                        </a>
                    @endif
                </div>

                {{-- Menu Navigasi --}}
                <nav class="mt-6 space-y-1.5 text-sm">
                    <a
                        href="{{ route('dashboard') }}"
                        class="lf-nav-item flex items-center gap-3 px-4 py-2.5 rounded-2xl {{ request()->routeIs('dashboard') ? 'lf-nav-active font-semibold' : 'text-white/85 hover:bg-white/15 hover:text-white hover:translate-x-1' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        Dashboard
                    </a>

                    <a
                        href="{{ route('tickets.index') }}"
                        class="lf-nav-item flex items-center gap-3 px-4 py-2.5 rounded-2xl {{ request()->routeIs('tickets.index', 'tickets.show') ? 'lf-nav-active font-semibold' : 'text-white/85 hover:bg-white/15 hover:text-white hover:translate-x-1' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                        {{ $isTechnician ? 'Tugas Perbaikan' : 'Tiket Saya' }}
                    </a>

                    <a
                        href="{{ route('chat.index') }}"
                        class="lf-nav-item flex items-center gap-3 px-4 py-2.5 rounded-2xl {{ request()->routeIs('chat.*') ? 'lf-nav-active font-semibold' : 'text-white/85 hover:bg-white/15 hover:text-white hover:translate-x-1' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                        </svg>
                        Asisten AI
                    </a>

                    <a
                        href="{{ route('profile.edit') }}"
                        class="lf-nav-item flex items-center gap-3 px-4 py-2.5 rounded-2xl {{ request()->routeIs('profile.*') ? 'lf-nav-active font-semibold' : 'text-white/85 hover:bg-white/15 hover:text-white hover:translate-x-1' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Profil Saya
                    </a>
                </nav>
            </div>

            {{-- Kartu Support 24/7 di Kiri Bawah --}}
            <div class="relative z-10 mt-8 rounded-2xl bg-white/10 backdrop-blur-md p-4 border border-white/20 shadow-inner">
                <p class="text-xs font-semibold text-white">Bantuan AI 24/7</p>
                <p class="mt-1 text-[11px] text-white/80 leading-relaxed">
                    Cek status tiket atau tanya langkah penanganan awal sebelum melapor.
                </p>
                <a
                    href="{{ route('chat.index') }}"
                    class="mt-3 flex items-center justify-center w-full rounded-xl bg-white/20 hover:bg-white/30 text-white text-xs font-semibold leading-none py-2.5 px-3 transition"
                >
                    Tanya Asisten AI
                </a>
            </div>
        </aside>

        {{-- Konten Utama Putih / Warm Charcoal Rounded (Terpisah) --}}
        <div class="flex-1 bg-white dark:bg-[#1a1a1d] rounded-3xl shadow-sm border border-slate-200/70 dark:border-[#2a2a30] flex flex-col overflow-hidden transition-colors">
            {{-- Topbar --}}
            <header class="px-6 py-4 border-b border-slate-100 dark:border-[#27272c] flex flex-wrap items-center justify-between gap-4">
                <form method="GET" action="{{ route('tickets.index') }}" class="relative w-full sm:w-80">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode atau judul tiket..."
                        class="w-full rounded-full bg-slate-100 dark:bg-[#232327] border-transparent pl-10 pr-4 py-2 text-sm text-slate-700 dark:text-zinc-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-[#232327] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
                    >
                </form>

                <div class="flex items-center gap-2.5 ml-auto">
                    <button
                        type="button"
                        onclick="toggleLfTheme()"
                        title="Ganti Mode Terang / Gelap"
                        class="w-9 h-9 rounded-full border border-slate-200 dark:border-[#383840] hover:bg-slate-50 dark:hover:bg-[#232327] flex items-center justify-center text-slate-600 dark:text-zinc-300 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                        <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>
                    </button>

                    {{-- Dropdown Lonceng Notifikasi --}}
                    <div class="relative" id="notif-dropdown-wrapper">
                        <button
                            type="button"
                            onclick="toggleNotifDropdown()"
                            title="Notifikasi"
                            class="relative w-9 h-9 rounded-full border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 transition cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            @if (($headerUnreadCount ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#ed1e28] text-white text-[10px] font-bold flex items-center justify-center">
                                    {{ $headerUnreadCount }}
                                </span>
                            @endif
                        </button>

                        <div
                            id="notif-dropdown-menu"
                            class="hidden absolute right-0 mt-2 w-80 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-xl z-50 overflow-hidden"
                        >
                            <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white">Notifikasi</span>
                                <span class="text-[11px] font-semibold text-[#b6252a]">{{ $headerUnreadCount ?? 0 }} belum dibaca</span>
                            </div>
                            <div class="max-h-80 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
                                @forelse ($headerNotifications ?? [] as $notif)
                                    <a
                                        href="{{ route('notifications.open', ['id' => $notif['id'], 'code' => $notif['ticket_code'] ?? null]) }}"
                                        class="block px-4 py-3 hover:bg-[#fdf2f2]/60 dark:hover:bg-slate-800 transition {{ empty($notif['is_read']) ? 'bg-[#fdf2f2]/30 dark:bg-[#b6252a]/10' : '' }}"
                                    >
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-semibold text-slate-800 dark:text-slate-100 line-clamp-1">{{ $notif['title'] }}</span>
                                            @if (empty($notif['is_read']))
                                                <span class="w-2 h-2 rounded-full bg-[#ed1e28] shrink-0"></span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $notif['message'] }}</p>
                                        <span class="mt-1 block text-[10px] text-slate-400">{{ $notif['created_at_human'] ?? '' }}</span>
                                    </a>
                                @empty
                                    <div class="px-4 py-8 text-center text-xs text-slate-400">
                                        Belum ada notifikasi baru.
                                    </div>
                                @endforelse
                            </div>
                            <a
                                href="{{ route('notifications.index') }}"
                                class="block px-4 py-2.5 text-center text-xs font-semibold text-[#b6252a] bg-slate-50 dark:bg-slate-800/70 hover:bg-slate-100 dark:hover:bg-slate-800 transition"
                            >
                                Lihat Semua Notifikasi →
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        @if (!empty($user['avatar_url']))
                            <img src="{{ $user['avatar_url'] }}" alt="{{ $user['name'] ?? 'User' }}" class="w-9 h-9 rounded-full object-cover ring-2 ring-[#b6252a]/20">
                        @else
                            <div class="w-9 h-9 rounded-full bg-[#b6252a] text-white flex items-center justify-center text-xs font-bold">
                                {{ $initials }}
                            </div>
                        @endif
                        <div class="hidden sm:block text-left">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 leading-tight">{{ $user['name'] ?? 'Pelapor' }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $user['unit_name'] ?? 'Civitas Kampus' }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-600 dark:text-slate-300 transition cursor-pointer"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Isi Halaman (SPA Container) --}}
            <main id="lf-spa-content" class="flex-1 p-6 sm:p-8 bg-[#fcfcfd] dark:bg-[#1a1a1d] transition-colors">
                @if (session('status'))
                    <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <div id="lf-spa-bar" style="position: fixed; top: 0; left: 0; height: 3px; width: 0; background: #ed1e28; z-index: 9999; transition: width 0.25s ease, opacity 0.2s ease; opacity: 0;"></div>

    <script>
        function toggleLfTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('lf_theme', isDark ? 'dark' : 'light');
        }

        function toggleNotifDropdown() {
            const menu = document.getElementById('notif-dropdown-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        document.addEventListener('click', function (e) {
            const wrapper = document.getElementById('notif-dropdown-wrapper');
            const menu = document.getElementById('notif-dropdown-menu');
            if (wrapper && menu && !wrapper.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        // SPA Navigation untuk Portal Pelapor
        (function () {
            const bar = document.getElementById('lf-spa-bar');

            function updateActiveSidebar(targetUrl) {
                const path = new URL(targetUrl, window.location.origin).pathname;
                document.querySelectorAll('aside nav a').forEach(function (link) {
                    const hrefPath = new URL(link.href, window.location.origin).pathname;
                    const isActive = (hrefPath === path) || (hrefPath === '/tickets' && path.startsWith('/tickets') && path !== '/tickets/create');
                    const activeClasses = ['lf-nav-active', 'font-semibold'];
                    const inactiveClasses = ['text-white/85', 'hover:bg-white/15', 'hover:text-white', 'hover:translate-x-1'];

                    if (isActive) {
                        link.classList.remove(...inactiveClasses);
                        link.classList.add(...activeClasses);
                    } else {
                        link.classList.remove(...activeClasses);
                        link.classList.add(...inactiveClasses);
                    }
                });
            }

            async function navigateSpa(url, pushState = true) {
                const notifMenu = document.getElementById('notif-dropdown-menu');
                if (notifMenu) {
                    notifMenu.classList.add('hidden');
                }
                if (bar) {
                    bar.style.opacity = '1';
                    bar.style.width = '45%';
                }
                try {
                    const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    if (res.redirected && res.url.includes('/login')) {
                        window.location.href = res.url;
                        return;
                    }
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextMain = doc.getElementById('lf-spa-content');
                    const currentMain = document.getElementById('lf-spa-content');

                    if (!nextMain || !currentMain) {
                        window.location.href = url;
                        return;
                    }

                    currentMain.style.opacity = '0';
                    currentMain.style.transform = 'translateY(6px)';
                    currentMain.innerHTML = nextMain.innerHTML;
                    currentMain.querySelectorAll('script').forEach(function (oldScript) {
                        const newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(function (attr) {
                            newScript.setAttribute(attr.name, attr.value);
                        });
                        newScript.textContent = oldScript.textContent;
                        oldScript.replaceWith(newScript);
                    });
                    document.dispatchEvent(new CustomEvent('lf:navigated'));
                    requestAnimationFrame(function () {
                        currentMain.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                        currentMain.style.opacity = '1';
                        currentMain.style.transform = 'translateY(0)';
                    });
                    document.title = doc.title;
                    if (pushState) {
                        window.history.pushState({}, '', res.url || url);
                    }
                    updateActiveSidebar(res.url || url);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } catch (err) {
                    window.location.href = url;
                } finally {
                    if (bar) {
                        bar.style.width = '100%';
                        setTimeout(function () {
                            bar.style.opacity = '0';
                            bar.style.width = '0';
                        }, 200);
                    }
                }
            }

            document.addEventListener('click', function (e) {
                const link = e.target.closest('a');
                if (!link) return;
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                if (link.target === '_blank' || link.hasAttribute('download')) return;

                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

                const targetUrl = new URL(link.href, window.location.origin);
                if (targetUrl.origin !== window.location.origin) return;
                if (
                    targetUrl.pathname.startsWith('/admin')
                    || targetUrl.pathname.startsWith('/teknisi')
                    || (targetUrl.pathname.startsWith('/notifications/') && targetUrl.pathname.includes('/open'))
                ) return;

                e.preventDefault();
                navigateSpa(targetUrl.href, true);
            });

            window.addEventListener('popstate', function () {
                navigateSpa(window.location.href, false);
            });
        })();
    </script>
</body>
</html>
