@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    @php
        $initials = collect(explode(' ', $user['name'] ?? 'U'))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
        $roleLabel = match ($user['role'] ?? 'reporter') {
            'admin' => 'Admin Pengelola',
            'technician' => 'Teknisi',
            default => 'Pelapor',
        };
    @endphp

    <div class="max-w-4xl lf-animate">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Profil Saya</h1>
        <p class="mt-0.5 text-sm text-slate-500 dark:text-zinc-400">Perbarui foto profil, data kontak, dan kata sandi akun kamu.</p>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
            @csrf
            @method('PUT')

            {{-- Kolom Kiri: Kartu Foto Profil --}}
            <div class="lg:col-span-4 rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-6 flex flex-col items-center text-center h-fit">
                <div class="relative">
                    @if (!empty($user['avatar_url']))
                        <img id="profile-avatar-preview" src="{{ $user['avatar_url'] }}" alt="{{ $user['name'] ?? 'User' }}" class="w-24 h-24 rounded-full object-cover ring-4 ring-[#b6252a]/15 shadow-sm">
                        <div id="profile-avatar-fallback" class="hidden w-24 h-24 rounded-full bg-[#b6252a] text-white items-center justify-center font-bold text-2xl shadow-sm">
                            {{ $initials }}
                        </div>
                    @else
                        <img id="profile-avatar-preview" src="" alt="Preview" class="hidden w-24 h-24 rounded-full object-cover ring-4 ring-[#b6252a]/15 shadow-sm">
                        <div id="profile-avatar-fallback" class="w-24 h-24 rounded-full bg-[#b6252a] text-white flex items-center justify-center font-bold text-2xl shadow-sm">
                            {{ $initials }}
                        </div>
                    @endif
                </div>

                <p class="mt-4 text-base font-bold text-slate-900 dark:text-white">{{ $user['name'] ?? 'Pelapor' }}</p>
                <p class="text-xs text-slate-500 dark:text-zinc-400">{{ $user['email'] ?? '' }}</p>
                <span class="mt-2 inline-flex items-center rounded-full bg-[#fdf2f2] dark:bg-[#b6252a]/20 px-3 py-0.5 text-[11px] font-semibold text-[#b6252a] dark:text-red-300">
                    {{ $roleLabel }}
                </span>

                <label for="avatar" class="mt-5 w-full rounded-xl border border-slate-200 dark:border-[#383840] hover:border-[#b6252a] bg-slate-50 dark:bg-[#1a1a1d] px-4 py-2 text-xs font-semibold text-slate-700 dark:text-zinc-200 cursor-pointer transition">
                    Ganti Foto Profil
                    <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewProfileAvatar(this)">
                </label>
                <p id="avatar-pending-hint" class="hidden mt-2 text-[11px] font-semibold text-[#b6252a] dark:text-red-300">
                    Foto dipilih — klik "Simpan Perubahan" untuk menyimpan.
                </p>
                <p class="mt-1.5 text-[11px] text-slate-400">JPG, PNG, atau WebP maks. 2MB</p>
                @error('avatar') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>

            {{-- Kolom Kanan: Identitas & Keamanan --}}
            <div class="lg:col-span-8 space-y-5">
                <div class="rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-6 space-y-4">
                    <div class="pb-3 border-b border-slate-100 dark:border-[#2e2e34]">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">Informasi Pribadi</h2>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Email Terdaftar</label>
                        <input id="email" type="email" value="{{ $user['email'] ?? '' }}" disabled class="mt-1.5 w-full rounded-xl border border-slate-200 dark:border-[#2e2e34] bg-slate-100/70 dark:bg-[#1a1a1d]/70 px-3.5 py-2.5 text-sm text-slate-500 dark:text-zinc-400">
                    </div>

                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user['name'] ?? '') }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                        @error('name') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">No. HP / WhatsApp</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone', $user['phone'] ?? '') }}" placeholder="0812..." class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                            @error('phone') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="unit_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Prodi / Unit</label>
                            <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $user['unit_name'] ?? '') }}" placeholder="D3 RPLA" class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                            @error('unit_name') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-6 space-y-4">
                    <div class="pb-3 border-b border-slate-100 dark:border-[#2e2e34]">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">Ubah Kata Sandi (Opsional)</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Kosongkan jika tidak ingin mengganti kata sandi.</p>
                    </div>

                    <div>
                        <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Kata Sandi Saat Ini</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="off" class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                        @error('current_password') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Kata Sandi Baru</label>
                            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                            @error('password') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Konfirmasi Kata Sandi</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold px-6 py-2.5 text-sm shadow-sm hover:shadow-md transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function previewProfileAvatar(input) {
            const preview = document.getElementById('profile-avatar-preview');
            const fallback = document.getElementById('profile-avatar-fallback');
            if (input.files && input.files[0]) {
                if (input.files[0].size > 2 * 1024 * 1024) {
                    alert('Ukuran foto profil maksimal 2MB.');
                    input.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (preview) {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                    }
                    if (fallback) {
                        fallback.classList.add('hidden');
                    }
                    const hint = document.getElementById('avatar-pending-hint');
                    if (hint) {
                        hint.classList.remove('hidden');
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
