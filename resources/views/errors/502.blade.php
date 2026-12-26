<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>502 Bad Gateway — LaporFasilitas</title>
    <script>
        (function () {
            if (localStorage.getItem('lf_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f5f7] dark:bg-[#121214] text-slate-800 dark:text-zinc-100 flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white dark:bg-[#1a1a1d] rounded-3xl shadow-lg border border-slate-200 dark:border-[#2e2e34] p-8 text-center">
        <div class="mx-auto w-14 h-14 rounded-2xl bg-[#fdf2f2] dark:bg-[#b6252a]/20 text-[#ed1e28] flex items-center justify-center font-bold text-xl">
            502
        </div>
        <h1 class="mt-5 text-xl font-bold text-slate-900 dark:text-white">Layanan Backend Tidak Terhubung</h1>
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400 leading-relaxed">
            {{ $exception->getMessage() ?: 'Server REST API backend tidak merespons. Pastikan layanan backend sedang berjalan.' }}
        </p>
        <div class="mt-6 flex items-center justify-center gap-3">
            <button type="button" onclick="window.location.reload()" class="rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold px-4 py-2.5 text-sm transition cursor-pointer">
                Coba Muat Ulang
            </button>
            <a href="{{ route('login') }}" class="rounded-xl border border-slate-300 dark:border-[#383840] hover:bg-slate-50 dark:hover:bg-[#232327] text-slate-700 dark:text-zinc-200 font-medium px-4 py-2.5 text-sm transition">
                Ke Halaman Masuk
            </a>
        </div>
    </div>
</body>
</html>
