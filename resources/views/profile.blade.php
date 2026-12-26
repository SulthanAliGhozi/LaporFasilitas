@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    @php
        $initials = collect(explode(' ', $user['name'] ?? 'U'))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="max-w-2xl lf-animate">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Profil Saya</h1>
        <p class="mt-0.5 text-sm text-slate-500 dark:text-zinc-400">Perbarui data kontak agar petugas mudah menghubungi kamu terkait laporan.</p>

        <div class="mt-6 rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] overflow-hidden">
            {{-- Header Kartu Profil --}}
            <div class="px-6 py-5 border-b border-slate-100 dark:border-[#2e2e34] flex items-center gap-4 bg-slate-50/60 dark:bg-[#1a1a1d]/60">
                @if (!empty($user['avatar_url']))
                    <img src="{{ $user['avatar_url'] }}" alt="{{ $user['name'] ?? 'User' }}" class="w-12 h-12 rounded-2xl object-cover shadow-sm">
                @else
                    <div class="w-12 h-12 rounded-2xl bg-[#b6252a] text-white flex items-center justify-center font-bold text-base shadow-sm">
                        {{ $initials }}
                    </div>
                @endif
                <div>
                    <p class="text-base font-bold text-slate-900 dark:text-white">{{ $user['name'] ?? 'Pelapor' }}</p>
                    <p class="text-xs text-slate-500 dark:text-zinc-400">{{ $user['email'] ?? '' }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="p-6 space-y-5">
                @csrf
                @method('PUT')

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
                    </div>

                    <div>
                        <label for="unit_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Prodi / Unit</label>
                        <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $user['unit_name'] ?? '') }}" placeholder="D3 RPLA" class="mt-1.5 w-full rounded-xl border border-slate-300 dark:border-[#383840] bg-slate-50/50 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 px-3.5 py-2.5 text-sm focus:bg-white dark:focus:bg-[#1a1a1d] focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20 transition">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold px-6 py-2.5 text-sm shadow-sm hover:shadow-md transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
