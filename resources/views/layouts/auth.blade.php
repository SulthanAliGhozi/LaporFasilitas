<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') — LaporFasilitas</title>
    <script>
        (function () {
            const saved = localStorage.getItem('lf_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f5f7] dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased flex items-center justify-center p-4 transition-colors">
    <div class="w-full max-w-4xl bg-white dark:bg-slate-900 rounded-3xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-12 border border-slate-200/70 dark:border-slate-800">
        <div class="md:col-span-5 bg-gradient-to-br from-[#b6252a] via-[#9e1c21] to-[#7c1418] text-white p-8 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2.5 bg-white/15 px-3 py-1.5 rounded-full text-xs font-medium tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-white"></span>
                    Helpdesk Kampus
                </div>
                <h1 class="mt-6 text-2xl font-bold tracking-tight">LaporFasilitas</h1>
                <p class="mt-2 text-sm text-white/85 leading-relaxed">
                    Laporkan kerusakan ruang kelas, lab, AC, atau jaringan langsung ke bagian sarana dan pantau progres perbaikannya.
                </p>
            </div>
            <div class="mt-8 pt-6 border-t border-white/15 text-xs text-white/75 space-y-1">
                <p class="font-medium text-white">Akun Demo Pelapor:</p>
                <p>Email: ghozi@laporfasilitas.test</p>
                <p>Sandi: password123</p>
            </div>
        </div>

        <div class="md:col-span-7 p-8 sm:p-10">
            @yield('content')
        </div>
    </div>
</body>
</html>
