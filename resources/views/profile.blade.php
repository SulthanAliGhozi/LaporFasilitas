@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="max-w-xl">
        <h1 class="text-2xl font-bold text-slate-900">Profil Saya</h1>
        <p class="mt-0.5 text-sm text-slate-500">Perbarui data kontak agar petugas mudah menghubungi kamu terkait laporan.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4 rounded-2xl border border-slate-200/80 bg-white p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input id="email" type="email" value="{{ $user['email'] ?? '' }}" disabled class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-500">
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user['name'] ?? '') }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
                @error('name') <p class="mt-1 text-xs text-[#ed1e28]">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700">No. HP / WhatsApp</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user['phone'] ?? '') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
            </div>

            <div>
                <label for="unit_name" class="block text-sm font-medium text-slate-700">Prodi / Unit</label>
                <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $user['unit_name'] ?? '') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#b6252a] focus:outline-none focus:ring-2 focus:ring-[#b6252a]/20">
            </div>

            <button type="submit" class="rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold px-6 py-2.5 text-sm transition cursor-pointer">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
