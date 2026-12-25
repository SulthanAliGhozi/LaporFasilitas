@extends('layouts.app')

@section('title', 'Detail Tiket ' . ($ticket['ticket_code'] ?? ''))

@section('content')
    @php
        $statusLabels = [
            'open' => ['label' => 'Tiket Masuk', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'in_progress' => ['label' => 'Sedang Ditangani', 'class' => 'bg-sky-50 text-sky-700 border-sky-200'],
            'resolved' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-700 border-red-200'],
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
                </dl>

                @if (!empty($ticket['photo_url']))
                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <p class="text-xs font-semibold text-slate-500 mb-2">Foto Bukti Kerusakan</p>
                        <img src="{{ $ticket['photo_url'] }}" alt="Foto kerusakan" class="rounded-2xl max-h-80 object-cover border border-slate-200">
                    </div>
                @endif
            </div>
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
            </div>
        </div>
    </div>
@endsection
