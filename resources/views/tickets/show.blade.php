@extends('layouts.app')

@section('title', 'Detail Tiket ' . ($ticket['ticket_code'] ?? ''))

@section('content')
    @php
        $isTechnician = (session('api_user.role') ?? 'reporter') === 'technician';
        $statusLabels = [
            'open' => ['label' => 'Tiket Masuk', 'class' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30'],
            'in_progress' => ['label' => 'Sedang Ditangani', 'class' => 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-500/15 dark:text-sky-300 dark:border-sky-500/30'],
            'resolved' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-500/15 dark:text-red-300 dark:border-red-500/30'],
        ];
        $badge = $statusLabels[$ticket['status'] ?? 'open'] ?? ['label' => $ticket['status'] ?? '-', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="text-sm font-bold text-[#b6252a]">{{ $ticket['ticket_code'] ?? '-' }}</span>
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badge['class'] }}">
                    {{ $badge['label'] }}
                </span>
                @if (!empty($ticket['is_overdue']))
                    <span class="inline-flex items-center rounded-full bg-red-100 text-[#ed1e28] px-2.5 py-0.5 text-xs font-semibold">
                        Lewat Batas SLA
                    </span>
                @endif
            </div>
            <h1 class="mt-1.5 text-2xl font-bold text-slate-900 dark:text-white">{{ $ticket['title'] ?? '-' }}</h1>
        </div>
        <a href="{{ route('tickets.index') }}" class="rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200">
            Kembali ke Daftar
        </a>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Detail Keluhan & Foto --}}
        <div class="lg:col-span-7 space-y-5">
            <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/70 p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Detail Laporan</h2>
                <p class="mt-3 text-sm text-slate-700 dark:text-slate-200 leading-relaxed whitespace-pre-line">{{ $ticket['description'] ?? '-' }}</p>

                <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5 border-t border-slate-100 dark:border-slate-700 text-sm">
                    <div>
                        <dt class="text-xs text-slate-400">Lokasi</dt>
                        <dd class="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                            {{ $ticket['location']['building'] ?? '-' }} — {{ $ticket['location']['room_name'] ?? '-' }} ({{ $ticket['location']['floor'] ?? '-' }})
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Kategori & Target SLA</dt>
                        <dd class="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                            {{ $ticket['category']['name'] ?? '-' }} ({{ $ticket['category']['sla_hours'] ?? '-' }} jam)
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Teknisi Bertugas</dt>
                        <dd class="mt-0.5 font-medium text-slate-800 dark:text-slate-100">{{ $ticket['technician_name'] ?: 'Belum ditugaskan' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Batas Waktu SLA</dt>
                        <dd class="mt-0.5 font-medium text-slate-800 dark:text-slate-100">{{ $ticket['due_at_human'] ?? '-' }}</dd>
                    </div>
                    @if (!empty($ticket['reporter']))
                        <div>
                            <dt class="text-xs text-slate-400">Pelapor</dt>
                            <dd class="mt-0.5 font-medium text-slate-800 dark:text-slate-100">
                                {{ $ticket['reporter']['name'] ?? '-' }}
                                @if (!empty($ticket['reporter']['unit_name']))
                                    <span class="block text-xs font-normal text-slate-500">{{ $ticket['reporter']['unit_name'] }}</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                </dl>

                @if (!empty($ticket['photo_url']))
                    <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-700">
                        <p class="text-xs font-semibold text-slate-500 mb-2">Foto Bukti Kerusakan</p>
                        <img src="{{ $ticket['photo_url'] }}" alt="Foto kerusakan" class="rounded-2xl max-h-80 object-cover border border-slate-200 dark:border-slate-700">
                    </div>
                @endif
            </div>

            @if ($isTechnician && !in_array($ticket['status'] ?? '', ['rejected'], true))
                <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/70 p-6">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Laporan Penanganan Teknisi</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Perbarui progres atau tandai selesai beserta foto bukti hasil perbaikan.
                    </p>

                    <form method="POST" action="{{ route('tickets.progress', $ticket['ticket_code']) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Status Penanganan</label>
                            <select name="status" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 focus:border-[#b6252a] focus:outline-none">
                                <option value="in_progress" @selected(old('status', $ticket['status'] ?? '') === 'in_progress')>Sedang Dikerjakan</option>
                                <option value="resolved" @selected(old('status', $ticket['status'] ?? '') === 'resolved')>Selesai Diperbaiki</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Catatan Hasil Penanganan</label>
                            <textarea name="note" rows="3" required placeholder="Contoh: Saluran pembuangan AC sudah dibersihkan dan unit diuji normal selama 15 menit." class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 focus:border-[#b6252a] focus:outline-none">{{ old('note') }}</textarea>
                            @error('note')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Foto Bukti Perbaikan (Opsional)</label>
                            <input type="file" name="evidence" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:rounded-xl file:border-0 file:bg-[#b6252a]/10 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-[#b6252a] hover:file:bg-[#b6252a]/20">
                            @error('evidence')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full sm:w-auto rounded-xl bg-[#b6252a] hover:bg-[#991f23] text-white text-sm font-semibold px-5 py-2.5 transition">
                            Simpan Laporan Penanganan
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Timeline Progres --}}
        <div class="lg:col-span-5">
            <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/70 p-6">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Riwayat Penanganan</h2>
                <div class="mt-5 space-y-5">
                    @forelse ($ticket['logs'] ?? [] as $log)
                        <div class="relative pl-6 border-l-2 border-slate-200 dark:border-slate-700">
                            <span class="absolute -left-[7px] top-1 w-3 h-3 rounded-full bg-[#b6252a] ring-4 ring-white dark:ring-slate-800"></span>
                            <div class="flex items-center justify-between gap-2 text-xs text-slate-400">
                                <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $log['actor'] }}</span>
                                <span>{{ $log['created_at_human'] }}</span>
                            </div>
                            <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $log['note'] }}</p>
                            @if (!empty($log['evidence_url']))
                                <img src="{{ $log['evidence_url'] }}" alt="Bukti perbaikan" class="mt-2.5 rounded-xl max-h-48 object-cover border border-slate-200">
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada catatan penanganan.</p>
                    @endforelse
                </div>

                @if (in_array($ticket['status'] ?? '', ['open', 'in_progress'], true) && ! $isTechnician)
                    <form method="POST" action="{{ route('tickets.comment', $ticket['ticket_code']) }}" class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-700 space-y-2.5">
                        @csrf
                        <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300">Tambah Catatan / Tindak Lanjut</label>
                        <textarea name="note" rows="2" required placeholder="Tambahkan info tambahan untuk petugas atau teknisi..." class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-sm text-slate-800 dark:text-slate-100 focus:border-[#b6252a] focus:outline-none">{{ old('note') }}</textarea>
                        @error('note')
                            <p class="text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="rounded-xl bg-slate-900 dark:bg-[#b6252a] hover:opacity-90 text-white text-xs font-semibold px-4 py-2 transition">
                            Kirim Catatan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
