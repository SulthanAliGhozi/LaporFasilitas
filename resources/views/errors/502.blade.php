<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>502 Bad Gateway — LaporFasilitas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f5f7] dark:bg-slate-950 text-slate-800 dark:text-slate-100 flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white dark:bg-slate-900 rounded-3xl shadow-lg border border-slate-200 dark:border-slate-800 p-8 text-center">
        <div class="mx-auto w-14 h-14 rounded-2xl bg-[#fdf2f2] dark:bg-[#b6252a]/20 text-[#ed1e28] flex items-center justify-center font-bold text-xl">
            502
        </div>
        <h1 class="mt-5 text-xl font-bold text-slate-900 dark:text-white">Layanan Backend Tidak Terhubung</h1>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
            {{ $exception->getMessage() ?: 'Server REST API backend tidak merespons. Pastikan layanan backend sedang berjalan.' }}
        </p>
        <div class="mt-6 flex items-center justify-center gap-3">
            <a href="{{ url()->current() }}" class="rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold px-4 py-2.5 text-sm transition">
                Coba Muat Ulang
            </a>
            <a href="{{ route('login') }}" class="rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium px-4 py-2.5 text-sm transition">
                Ke Halaman Masuk
            </a>
        </div>
    </div>
</body>
</html>
