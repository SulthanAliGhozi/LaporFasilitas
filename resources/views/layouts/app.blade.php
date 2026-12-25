<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — LaporFasilitas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f5f7] text-slate-800 antialiased">
    @php
        $user = session('api_user', []);
        $initials = collect(explode(' ', $user['name'] ?? 'U'))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row p-2 sm:p-4 gap-4 max-w-[1440px] mx-auto">
        {{-- Sidebar Kiri Tel-U Maroon --}}
        <aside class="w-full lg:w-64 shrink-0 rounded-3xl bg-gradient-to-b from-[#b6252a] to-[#8f1a1e] text-white p-5 flex flex-col justify-between shadow-lg">
            <div>
                <div class="flex items-center gap-3 px-1">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center font-bold text-sm tracking-tight">
                        LF
                    </div>
                    <div>
                        <p class="font-bold text-base leading-tight">LaporFasilitas</p>
                        <p class="text-[11px] text-white/75">Helpdesk Kampus</p>
                    </div>
                </div>

                {{-- CTA Utama ala Referensi UI --}}
                <a
                    href="{{ route('tickets.create') }}"
                    class="mt-6 flex items-center justify-center gap-2 w-full rounded-full bg-white text-[#b6252a] hover:bg-slate-50 font-semibold py-2.5 px-4 text-sm shadow-sm transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Buat Laporan
                </a>

                {{-- Menu Navigasi --}}
                <nav class="mt-6 space-y-1.5 text-sm">
                    <a
                        href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-white text-[#b6252a] font-semibold shadow-sm' : 'text-white/85 hover:bg-white/12' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        Dashboard
                    </a>

                    <a
                        href="{{ route('tickets.index') }}"
                        class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('tickets.index', 'tickets.show') ? 'bg-white text-[#b6252a] font-semibold shadow-sm' : 'text-white/85 hover:bg-white/12' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                        Tiket Saya
                    </a>

                    <a
                        href="{{ route('notifications.index') }}"
                        class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('notifications.*') ? 'bg-white text-[#b6252a] font-semibold shadow-sm' : 'text-white/85 hover:bg-white/12' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                        Notifikasi
                    </a>

                    <a
                        href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-white text-[#b6252a] font-semibold shadow-sm' : 'text-white/85 hover:bg-white/12' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Profil Saya
                    </a>
                </nav>
            </div>

            {{-- Kartu Support 24/7 di Kiri Bawah ala Referensi Gambar 1 --}}
            <div class="mt-8 rounded-2xl bg-white/12 p-4 border border-white/15">
                <p class="text-xs font-semibold text-white">Bantuan AI 24/7</p>
                <p class="mt-1 text-[11px] text-white/80 leading-relaxed">
                    Cek status tiket atau tanya langkah penanganan awal sebelum melapor.
                </p>
                <a
                    href="{{ route('tickets.index') }}"
                    class="mt-3 inline-flex items-center justify-center w-full rounded-xl bg-white/20 hover:bg-white/30 text-white text-xs font-semibold py-2 transition"
                >
                    Pantau Tiket
                </a>
            </div>
        </aside>

        {{-- Konten Utama Putih Rounded --}}
        <div class="flex-1 bg-white rounded-3xl shadow-sm border border-slate-200/70 flex flex-col overflow-hidden">
            {{-- Topbar --}}
            <header class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <form method="GET" action="{{ route('tickets.index') }}" class="relative w-full sm:w-80">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode atau judul tiket..."
                        class="w-full rounded-full bg-slate-100 border-transparent pl-10 pr-4 py-2 text-sm text-slate-700 placeholder:text-slate-400 focus:bg-white focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
                    >
                </form>

                <div class="flex items-center gap-3 ml-auto">
                    <a
                        href="{{ route('notifications.index') }}"
                        title="Notifikasi"
                        class="w-9 h-9 rounded-full border border-slate-200 hover:bg-slate-50 flex items-center justify-center text-slate-600 transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </a>

                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-[#b6252a] text-white flex items-center justify-center text-xs font-bold">
                            {{ $initials }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-sm font-semibold text-slate-800 leading-tight">{{ $user['name'] ?? 'Pelapor' }}</p>
                            <p class="text-[11px] text-slate-500">{{ $user['unit_name'] ?? 'Civitas Kampus' }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-xl border border-slate-200 hover:bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 transition cursor-pointer"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Isi Halaman --}}
            <main class="flex-1 p-6 sm:p-8 bg-[#fcfcfd]">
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
</body>
</html>
