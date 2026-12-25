@extends('layouts.app')

@section('title', 'Buat Laporan')

@section('content')
    <div class="max-w-2xl">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Buat Laporan Kerusakan</h1>
                <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Isi detail lokasi dan kendala supaya tim sarana bisa langsung menindaklanjuti.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200">
                Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/70 p-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="location_id" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Lokasi / Ruangan</label>
                    <select
                        id="location_id"
                        name="location_id"
                        required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
                    >
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc['id'] }}" @selected(old('location_id') == $loc['id'])>
                                {{ $loc['building'] }} · {{ $loc['room_name'] }} ({{ $loc['floor'] }})
                            </option>
                        @endforeach
                    </select>
                    @error('location_id') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Kategori Kerusakan</label>
                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat['id'] }}" @selected(old('category_id', $selectedCategoryId) == $cat['id'])>
                                {{ $cat['name'] }} (Target SLA {{ $cat['sla_hours'] }} jam)
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Judul Laporan</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
                    required
                    placeholder="Contoh: AC di Lab 204 menetes di atas meja"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
                >
                @error('title') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="priority" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Tingkat Urgensi</label>
                <select
                    id="priority"
                    name="priority"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
                >
                    <option value="">Otomatis sesuai kategori</option>
                    <option value="low" @selected(old('priority') === 'low')>Rendah (Tidak mengganggu kelas)</option>
                    <option value="medium" @selected(old('priority') === 'medium')>Sedang (Perlu segera dicek)</option>
                    <option value="high" @selected(old('priority') === 'high')>Tinggi (Mengganggu aktivitas)</option>
                    <option value="critical" @selected(old('priority') === 'critical')>Kritis (Berbahaya / Darurat)</option>
                </select>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Detail Kerusakan</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    required
                    placeholder="Jelaskan kondisi kerusakannya secara singkat dan jelas..."
                    class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20"
                >{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="photo" class="block text-sm font-medium text-slate-700">Foto Bukti Kerusakan (Opsional, maks. 2MB)</label>
                <input
                    id="photo"
                    name="photo"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="mt-1.5 block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-[#fdf2f2] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#b6252a] hover:file:bg-[#fce5e5]"
                >
                @error('photo') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button
                    type="submit"
                    class="rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold px-6 py-2.5 text-sm transition cursor-pointer"
                >
                    Kirim Laporan
                </button>
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-200 hover:bg-slate-50 px-5 py-2.5 text-sm font-medium text-slate-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
