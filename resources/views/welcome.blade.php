<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>LaporFasilitas — HelpDesk FIT</title>
    <script>
        (function () {
            if (localStorage.getItem('lf_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#fafafa] dark:bg-[#121214] text-slate-900 dark:text-zinc-100 antialiased transition-colors">
    {{-- Navbar --}}
    <header class="sticky top-0 z-40 bg-[#fafafa]/90 dark:bg-[#121214]/90 backdrop-blur-md border-b border-slate-200/70 dark:border-[#27272c]">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ asset('images/logo-light.png') }}" alt="LaporFasilitas FIT" class="h-10 w-auto object-contain dark:hidden">
                <img src="{{ asset('images/logo-dark.png') }}" alt="LaporFasilitas FIT" class="h-10 w-auto object-contain hidden dark:block">
            </a>

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    onclick="const d = document.documentElement.classList.toggle('dark'); localStorage.setItem('lf_theme', d ? 'dark' : 'light');"
                    class="w-9 h-9 rounded-full border border-slate-200 dark:border-[#2e2e34] flex items-center justify-center text-slate-600 dark:text-zinc-300 hover:bg-slate-100 dark:hover:bg-[#1a1a1d] transition cursor-pointer"
                    aria-label="Ubah tema"
                >
                    <svg class="w-4 h-4 dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                    <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </button>
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 dark:text-zinc-200 hover:text-[#b6252a] px-3 py-2 transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="rounded-full bg-[#b6252a] hover:bg-[#9e1c21] px-5 py-2 text-sm font-semibold text-white transition">
                    Daftar
                </a>
            </div>
        </div>
    </header>

    {{-- Main Hero: Editorial Split + Preview Antrean Tiket Nyata --}}
    <main class="max-w-6xl mx-auto px-5 sm:px-8 pt-14 pb-20 sm:pt-20 sm:pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-[1.12]">
                    Aduan fasilitas Gedung Selaru, dari laporan sampai selesai.
                </h1>

                <p class="text-base text-slate-600 dark:text-zinc-400 leading-relaxed max-w-xl">
                    Mahasiswa, dosen, dan staf Fakultas Ilmu Terapan dapat melaporkan kendala ruang kelas maupun laboratorium, melihat siapa teknisi yang bertugas, dan mengecek bukti perbaikannya.
                </p>

                <div class="pt-2 space-y-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('login') }}" class="rounded-full bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold px-6 py-3 text-sm transition whitespace-nowrap">
                            Masuk ke Portal
                        </a>
                        <a href="{{ route('register') }}" class="rounded-full border border-slate-300 dark:border-[#34343c] bg-white dark:bg-[#1a1a1d] hover:bg-slate-50 dark:hover:bg-[#232327] text-slate-800 dark:text-zinc-200 font-semibold px-6 py-3 text-sm transition whitespace-nowrap">
                            Buat Akun
                        </a>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-sm">
                        <a href="{{ url('/teknisi/login') }}" class="font-medium text-slate-600 dark:text-zinc-300 hover:text-[#b6252a] transition whitespace-nowrap">
                            Panel Teknisi →
                        </a>
                        <span class="text-slate-300 dark:text-zinc-600">|</span>
                        <a href="{{ url('/admin/login') }}" class="font-medium text-slate-500 dark:text-zinc-400 hover:text-[#b6252a] transition whitespace-nowrap">
                            Panel Admin →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Dual Futuristic Video Showcase --}}
            <div class="lg:col-span-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                    <div class="rounded-[1.75rem] overflow-hidden shadow-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-[#161012]">
                        <div class="relative aspect-[4/5]">
                            <video autoplay loop muted playsinline class="w-full h-full object-cover">
                                <source src="{{ asset('media/login-showcase.mp4') }}" type="video/mp4">
                            </video>
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-black/20"></div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <p class="text-xs font-bold tracking-tight">Pelacakan Tiket & SLA</p>
                                <p class="text-[11px] text-white/75 mt-0.5">Progres teknisi real-time</p>
                            </div>
                        </div>
                    </div>

                    <div class="sm:translate-y-6 rounded-[1.75rem] overflow-hidden shadow-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-[#0e0e12]">
                        <div class="relative aspect-[4/5]">
                            <video autoplay loop muted playsinline class="w-full h-full object-cover">
                                <source src="{{ asset('media/ai-assistant-showcase.mp4') }}" type="video/mp4">
                            </video>
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-black/20"></div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <p class="text-xs font-bold tracking-tight">Asisten AI 24/7</p>
                                <p class="text-[11px] text-white/75 mt-0.5">Deteksi ruang & Chat-to-Ticket</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar Target SLA Ringkas --}}
        <div class="mt-20 pt-12 border-t border-slate-200/80 dark:border-[#27272c] grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Target SLA Penanganan</h2>
                <p class="mt-1.5 text-sm text-slate-500 dark:text-zinc-400 leading-relaxed">
                    Batas waktu penyelesaian dihitung otomatis sejak laporan dikirim agar kendala mendesak diprioritaskan lebih dulu.
                </p>
            </div>

            <div class="lg:col-span-8 rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#1a1a1d] divide-y divide-slate-100 dark:divide-[#27272c]">
                @foreach ([
                    ['Kelistrikan', 'Stopkontak, lampu kelas, MCB lab', '4 jam'],
                    ['Sanitasi & Air', 'Keran, wastafel, saluran toilet', '4 jam'],
                    ['Jaringan & Proyektor', 'Access point WiFi, HDMI, proyektor', '6 jam'],
                    ['AC & Ventilasi', 'AC bocor, suhu ruang, exhaust', '12 jam'],
                    ['Furnitur & Ruangan', 'Kursi, meja lab, pintu ruangan', '24 jam'],
                ] as [$kat, $contoh, $sla])
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <span class="font-semibold text-slate-900 dark:text-white">{{ $kat }}</span>
                            <span class="hidden sm:inline text-slate-400 mx-2">—</span>
                            <span class="block sm:inline text-xs text-slate-500 dark:text-zinc-400">{{ $contoh }}</span>
                        </div>
                        <span class="shrink-0 font-mono text-xs font-semibold text-[#b6252a] dark:text-red-300">{{ $sla }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-200/70 dark:border-[#27272c] py-6">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500 dark:text-zinc-400">
            <p>LaporFasilitas · Fakultas Ilmu Terapan, Telkom University</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('login') }}" class="hover:text-[#b6252a]">Masuk</a>
                <a href="{{ route('register') }}" class="hover:text-[#b6252a]">Daftar</a>
                <a href="{{ url('/admin/login') }}" class="hover:text-[#b6252a]">Panel Admin</a>
            </div>
        </div>
    </footer>
</body>
</html>
