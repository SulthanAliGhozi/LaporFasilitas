@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $total = $stats['total'] ?? 0;
        $open = $stats['open'] ?? 0;
        $inProgress = $stats['in_progress'] ?? 0;
        $resolved = $stats['resolved'] ?? 0;
        $overdue = $stats['overdue'] ?? 0;
        $resolvedRate = $stats['resolved_rate'] ?? 0;

        $isTechnician = (session('api_user.role') ?? 'reporter') === 'technician';

        $statusLabels = [
            'open' => ['label' => 'Tiket Masuk', 'class' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30'],
            'in_progress' => ['label' => 'Ditangani', 'class' => 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-500/15 dark:text-sky-300 dark:border-sky-500/30'],
            'resolved' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-500/15 dark:text-red-300 dark:border-red-500/30'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                {{ $isTechnician ? 'Ringkasan Tugas Teknisi' : 'Ringkasan Laporan' }}
            </h1>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                {{ $isTechnician ? 'Pantau tiket kerusakan yang ditugaskan kepada kamu dan kirim laporan penyelesaiannya.' : 'Pantau status aduan fasilitas dan buat laporan baru dengan cepat.' }}
            </p>
        </div>
        <a
            href="{{ route('tickets.index') }}"
            class="rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 transition"
        >
            {{ $isTechnician ? 'Lihat Semua Tugas' : 'Lihat Semua Tiket' }}
        </a>
    </div>

    {{-- Baris Atas: Kartu Akses Cepat Kategori --}}
    <div class="mt-6 lf-animate">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
            {{ $isTechnician ? 'Filter Tugas per Kategori' : 'Lapor Cepat per Kategori' }}
        </p>
        <div class="mt-3 grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-3.5">
            @foreach ($byCategory as $cat)
                <a
                    href="{{ $isTechnician ? route('tickets.index', ['category_id' => $cat['id']]) : route('tickets.create', ['category_id' => $cat['id']]) }}"
                    class="group rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-4 hover:border-[#b6252a]/40 hover:shadow-md transition"
                >
                    <div class="flex items-center justify-between">
                        <span class="w-9 h-9 rounded-xl bg-[#fdf2f2] dark:bg-[#b6252a]/20 text-[#b6252a] dark:text-red-300 flex items-center justify-center text-xs font-bold group-hover:bg-[#b6252a] group-hover:text-white transition">
                            {{ strtoupper(substr($cat['name'], 0, 2)) }}
                        </span>
                        <span class="text-[11px] font-medium text-slate-400">SLA {{ $cat['sla_hours'] }}j</span>
                    </div>
                    <p class="mt-3 text-sm font-semibold text-slate-800 dark:text-slate-100 group-hover:text-[#b6252a] dark:group-hover:text-red-300 transition line-clamp-1">
                        {{ $cat['name'] }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        {{ $cat['tickets_count'] ?? 0 }} {{ $isTechnician ? 'tugas kamu' : 'laporan kamu' }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Grid Utama: Tabel Tiket Terbaru (Kiri) + Widget Donut & Statistik (Kanan) --}}
    <div class="mt-7 grid grid-cols-1 xl:grid-cols-12 gap-6 lf-animate" style="animation-delay: 80ms;">
        {{-- Kiri: Tabel Tiket Terbaru --}}
        <div class="xl:col-span-8 rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                    {{ $isTechnician ? 'Tugas Terbaru Saya' : 'Tiket Terbaru Saya' }}
                </h2>
                <span class="text-xs text-slate-400">5 {{ $isTechnician ? 'tugas terakhir' : 'laporan terakhir' }}</span>
            </div>

            @if (count($recentTickets) === 0)
                <div class="py-12 text-center">
                    <p class="text-sm text-slate-500">
                        {{ $isTechnician ? 'Belum ada tiket perbaikan yang ditugaskan kepada kamu.' : 'Belum ada laporan kerusakan yang kamu kirim.' }}
                    </p>
                    @if (! $isTechnician)
                        <a href="{{ route('tickets.create') }}" class="mt-3 inline-flex rounded-xl bg-[#b6252a] text-white text-xs font-semibold px-4 py-2">
                            Buat Laporan Pertama
                        </a>
                    @endif
                </div>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                <th class="pb-3 pr-4">Kode</th>
                                <th class="pb-3 pr-4">Keluhan & Lokasi</th>
                                <th class="pb-3 pr-4">Status</th>
                                <th class="pb-3">Batas SLA</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @foreach ($recentTickets as $ticket)
                                @php
                                    $badge = $statusLabels[$ticket['status']] ?? ['label' => $ticket['status'], 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
                                @endphp
                                <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800 transition">
                                    <td class="py-3.5 pr-4 whitespace-nowrap font-semibold text-[#b6252a] dark:text-red-400">
                                        <a href="{{ route('tickets.show', $ticket['ticket_code']) }}" class="hover:underline">
                                            {{ $ticket['ticket_code'] }}
                                        </a>
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <a href="{{ route('tickets.show', $ticket['ticket_code']) }}" class="font-medium text-slate-800 dark:text-slate-100 hover:text-[#b6252a] dark:hover:text-red-300 line-clamp-1">
                                            {{ $ticket['title'] }}
                                        </a>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $ticket['location']['building'] ?? '-' }} · {{ $ticket['location']['room_name'] ?? '-' }}
                                        </p>
                                    </td>
                                    <td class="py-3.5 pr-4 whitespace-nowrap">
                                        <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badge['class'] }}">
                                            {{ $badge['label'] }}
                                        </span>
                                        @if (!empty($ticket['is_overdue']))
                                            <span class="ml-1 inline-flex items-center rounded-full bg-red-100 text-[#ed1e28] px-2 py-0.5 text-[10px] font-semibold">
                                                Lewat SLA
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 whitespace-nowrap text-xs text-slate-500">
                                        {{ $ticket['due_at_human'] ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Kanan: Donut Persentase & Ringkasan Status --}}
        <div class="xl:col-span-4 space-y-5">
            <div class="rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] p-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Tingkat Selesai</h2>
                    <span class="text-xs text-slate-400">Total {{ $total }} tiket</span>
                </div>

                <div class="mt-5 flex items-center justify-center">
                    <div class="relative w-36 h-36">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="15.915" fill="none" stroke="currentColor" class="text-slate-100 dark:text-slate-700" stroke-width="3.2" />
                            @if ($resolvedRate > 0)
                                <circle
                                    cx="18"
                                    cy="18"
                                    r="15.915"
                                    fill="none"
                                    stroke="#b6252a"
                                    stroke-width="3.2"
                                    stroke-dasharray="{{ $resolvedRate }}, 100"
                                    stroke-linecap="round"
                                />
                            @endif
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold text-slate-900 dark:text-white">{{ $resolvedRate }}%</span>
                            <span class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Selesai</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 space-y-3 text-sm">
                    <div>
                        <div class="flex justify-between text-xs font-medium text-slate-600 dark:text-slate-300">
                            <span>Tiket Masuk (Open)</span>
                            <span>{{ $open }}</span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full rounded-full bg-slate-100 dark:bg-slate-700 overflow-hidden">
                            <div class="h-full rounded-full bg-amber-500" style="width: {{ $total > 0 ? round(($open / $total) * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-medium text-slate-600 dark:text-slate-300">
                            <span>Sedang Ditangani</span>
                            <span>{{ $inProgress }}</span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full rounded-full bg-slate-100 dark:bg-slate-700 overflow-hidden">
                            <div class="h-full rounded-full bg-sky-500" style="width: {{ $total > 0 ? round(($inProgress / $total) * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-medium text-slate-600 dark:text-slate-300">
                            <span>Selesai Diperbaiki</span>
                            <span>{{ $resolved }}</span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full rounded-full bg-slate-100 dark:bg-slate-700 overflow-hidden">
                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $total > 0 ? round(($resolved / $total) * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    @if ($overdue > 0)
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-[#ed1e28]">
                            <span>Melewati Batas SLA</span>
                            <span>{{ $overdue }} tiket</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
