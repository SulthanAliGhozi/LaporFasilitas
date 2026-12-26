@extends('layouts.app')

@section('title', 'Buat Laporan')

@section('content')
    <div class="lf-animate">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Buat Laporan Kerusakan</h1>
                <p class="mt-0.5 text-sm text-slate-500 dark:text-zinc-400">Lengkapi lokasi, kategori, dan foto agar tim sarana bisa langsung menangani.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="rounded-xl border border-slate-200 dark:border-[#383840] hover:bg-slate-50 dark:hover:bg-[#232327] px-4 py-2 text-sm font-medium text-slate-600 dark:text-zinc-300 transition">
                Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
            @csrf

            {{-- Kolom Kiri: Detail Laporan --}}
            <div class="lg:col-span-7 space-y-5 rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-6">
                <div class="pb-3 border-b border-slate-100 dark:border-[#2e2e34]">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Informasi Keluhan</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Pilih ruangan dan jenis kerusakan yang ditemukan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="location_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Lokasi / Ruangan</label>
                        <select
                            id="location_id"
                            name="location_id"
                            required
                            class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition"
                        >
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc['id'] }}" @selected(old('location_id', $selectedLocationId ?? null) == $loc['id'])>
                                    {{ $loc['building'] }} · {{ $loc['room_name'] }} ({{ $loc['floor'] }})
                                </option>
                            @endforeach
                        </select>
                        @error('location_id') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Kategori</label>
                            <span id="sla-badge" class="hidden text-[11px] font-semibold px-2 py-0.5 rounded-full bg-[#fdf2f2] dark:bg-[#b6252a]/20 text-[#b6252a] dark:text-red-300"></span>
                        </div>
                        <select
                            id="category_id"
                            name="category_id"
                            required
                            onchange="updateSlaBadge(this)"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition"
                        >
                            <option value="" data-sla="">-- Pilih Kategori --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat['id'] }}" data-sla="{{ $cat['sla_hours'] }}" @selected(old('category_id', $selectedCategoryId) == $cat['id'])>
                                    {{ $cat['name'] }} (SLA {{ $cat['sla_hours'] }} jam)
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Judul Laporan</label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title', $prefillTitle ?? '') }}"
                        required
                        placeholder="Contoh: AC di Lab OPERA (D1) menetes di atas meja"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition"
                    >
                    @error('title') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="priority" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Tingkat Urgensi</label>
                    <select
                        id="priority"
                        name="priority"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition"
                    >
                        <option value="">Otomatis sesuai kategori</option>
                        <option value="low" @selected(old('priority') === 'low')>Rendah (Tidak mengganggu kelas)</option>
                        <option value="medium" @selected(old('priority') === 'medium')>Sedang (Perlu segera dicek)</option>
                        <option value="high" @selected(old('priority') === 'high')>Tinggi (Mengganggu aktivitas)</option>
                        <option value="critical" @selected(old('priority') === 'critical')>Kritis (Berbahaya / Darurat)</option>
                    </select>
                    @error('priority') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Detail Kerusakan</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        required
                        placeholder="Jelaskan kondisi kerusakannya secara singkat dan jelas..."
                        class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition"
                    >{{ old('description', $prefillDescription ?? '') }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Kolom Kanan: Upload Foto & Kirim --}}
            <div class="lg:col-span-5 space-y-5">
                <div class="rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-6">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 dark:text-white">Foto Bukti Kerusakan</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Opsional. Format JPG, PNG, atau WebP maksimal 2MB.</p>
                        </div>
                        <button
                            id="photo-clear-btn"
                            type="button"
                            onclick="clearTicketPhoto()"
                            class="hidden text-xs font-semibold text-[#b6252a] hover:underline"
                        >
                            Hapus Foto
                        </button>
                    </div>

                    <label
                        id="photo-dropzone"
                        for="photo"
                        class="mt-4 flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 dark:border-[#383840] hover:border-[#b6252a] dark:hover:border-[#b6252a] bg-slate-50/60 dark:bg-[#1a1a1d] p-6 text-center cursor-pointer transition"
                    >
                        <div id="photo-placeholder" class="flex flex-col items-center">
                            <div class="w-11 h-11 rounded-2xl bg-[#fdf2f2] dark:bg-[#b6252a]/20 text-[#b6252a] dark:text-red-300 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                </svg>
                            </div>
                            <p class="mt-3 text-sm font-semibold text-slate-700 dark:text-zinc-200">Klik untuk pilih foto</p>
                            <p class="mt-1 text-xs text-slate-400">atau seret berkas ke area ini</p>
                        </div>
                        <img id="photo-preview" src="" alt="Preview foto" class="hidden max-h-52 rounded-xl object-cover shadow-sm">
                        <p id="photo-filename" class="hidden mt-2 text-xs font-medium text-slate-500 dark:text-zinc-400 truncate max-w-full"></p>
                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewTicketPhoto(this)">
                    </label>
                    <p id="photo-client-error" class="hidden mt-2 text-xs text-[#ed1e28]"></p>
                    @error('photo') <p class="mt-2 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                </div>

                <div class="rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-6 space-y-3">
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold py-3 text-sm shadow-sm hover:shadow-md transition cursor-pointer"
                    >
                        Kirim Laporan Sekarang
                    </button>
                    <a
                        href="{{ route('dashboard') }}"
                        class="block w-full text-center rounded-xl border border-slate-200 dark:border-[#383840] hover:bg-slate-50 dark:hover:bg-[#1a1a1d] py-2.5 text-sm font-medium text-slate-600 dark:text-zinc-300 transition"
                    >
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>

    <script>
        function updateSlaBadge(select) {
            const badge = document.getElementById('sla-badge');
            const opt = select.options[select.selectedIndex];
            const sla = opt ? opt.getAttribute('data-sla') : '';
            if (sla) {
                badge.textContent = 'Target ' + sla + ' jam';
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        function previewTicketPhoto(input) {
            const preview = document.getElementById('photo-preview');
            const placeholder = document.getElementById('photo-placeholder');
            const filename = document.getElementById('photo-filename');
            const clearBtn = document.getElementById('photo-clear-btn');
            const errBox = document.getElementById('photo-client-error');
            if (errBox) {
                errBox.textContent = '';
                errBox.classList.add('hidden');
            }

            if (input.files && input.files[0]) {
                const file = input.files[0];
                if (file.size > 2 * 1024 * 1024) {
                    if (errBox) {
                        errBox.textContent = 'Ukuran foto melebihi 2MB. Silakan pilih file yang lebih kecil.';
                        errBox.classList.remove('hidden');
                    }
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    if (filename) {
                        filename.textContent = file.name;
                        filename.classList.remove('hidden');
                    }
                    if (clearBtn) clearBtn.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        function clearTicketPhoto() {
            const input = document.getElementById('photo');
            const preview = document.getElementById('photo-preview');
            const placeholder = document.getElementById('photo-placeholder');
            const filename = document.getElementById('photo-filename');
            const clearBtn = document.getElementById('photo-clear-btn');
            if (input) input.value = '';
            if (preview) {
                preview.src = '';
                preview.classList.add('hidden');
            }
            if (placeholder) placeholder.classList.remove('hidden');
            if (filename) {
                filename.textContent = '';
                filename.classList.add('hidden');
            }
            if (clearBtn) clearBtn.classList.add('hidden');
        }

        (function initTicketCreateForm() {
            const catSelect = document.getElementById('category_id');
            if (catSelect) updateSlaBadge(catSelect);

            const dropzone = document.getElementById('photo-dropzone');
            const fileInput = document.getElementById('photo');
            if (dropzone && fileInput && !dropzone.dataset.bound) {
                dropzone.dataset.bound = '1';
                ['dragenter', 'dragover'].forEach(function (evt) {
                    dropzone.addEventListener(evt, function (e) {
                        e.preventDefault();
                        dropzone.classList.add('border-[#b6252a]', 'bg-[#fdf2f2]/60');
                    });
                });
                ['dragleave', 'drop'].forEach(function (evt) {
                    dropzone.addEventListener(evt, function (e) {
                        e.preventDefault();
                        dropzone.classList.remove('border-[#b6252a]', 'bg-[#fdf2f2]/60');
                    });
                });
                dropzone.addEventListener('drop', function (e) {
                    const files = e.dataTransfer && e.dataTransfer.files;
                    if (files && files.length > 0) {
                        const dt = new DataTransfer();
                        dt.items.add(files[0]);
                        fileInput.files = dt.files;
                        previewTicketPhoto(fileInput);
                    }
                });
            }
        })();
    </script>
@endsection
