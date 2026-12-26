<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>@yield('title', 'Masuk') — LaporFasilitas</title>
    <script>
        (function () {
            if (localStorage.getItem('lf_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .lf-auth-backdrop {
            background-color: #f3e9ea;
            background-image:
                radial-gradient(at 15% 15%, rgba(182, 37, 42, 0.22) 0px, transparent 48%),
                radial-gradient(at 88% 82%, rgba(237, 30, 40, 0.16) 0px, transparent 45%),
                radial-gradient(rgba(182, 37, 42, 0.12) 1px, transparent 1px);
            background-size: auto, auto, 24px 24px;
        }
        html.dark .lf-auth-backdrop {
            background-color: #121214;
            background-image:
                radial-gradient(at 15% 15%, rgba(182, 37, 42, 0.28) 0px, transparent 50%),
                radial-gradient(at 88% 82%, rgba(237, 30, 40, 0.16) 0px, transparent 45%),
                radial-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: auto, auto, 24px 24px;
        }
    </style>
</head>
<body class="lf-auth-backdrop min-h-screen text-slate-800 dark:text-zinc-100 antialiased flex items-center justify-center p-4 sm:p-6 transition-colors">
    <div class="w-full max-w-5xl bg-white dark:bg-[#1a1a1d] rounded-[2rem] shadow-[0_28px_80px_-18px_rgba(124,20,24,0.28)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 border border-white/80 dark:border-[#2e2e34]">
        {{-- Kiri: Form Autentikasi --}}
        <div class="lg:col-span-6 p-8 sm:p-12 flex flex-col justify-center">
            @yield('content')
        </div>

        {{-- Kanan: Panel Video Showcase --}}
        <div class="hidden lg:block lg:col-span-6">
            <x-auth-illustration badge="Portal Pelapor & Teknisi" />
        </div>
    </div>
</body>
</html>
