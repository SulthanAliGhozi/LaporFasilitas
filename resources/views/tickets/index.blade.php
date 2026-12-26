@extends('layouts.app')

@section('title', 'Tiket Saya')

@section('content')
    @php
        $statusLabels = [
            'open' => ['label' => 'Tiket Masuk', 'class' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30'],
            'in_progress' => ['label' => 'Ditangani', 'class' => 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-500/15 dark:text-sky-300 dark:border-sky-500/30'],
            'resolved' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-500/15 dark:text-red-300 dark:border-red-500/30'],
        ];
        $priorityLabels = [
            'low' => 'Rendah',
            'medium' => 'Sedang',
            'high' => 'Tinggi',
            'critical' => 'Kritis',
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Daftar Tiket Saya</h1>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Semua laporan kerusakan yang pernah kamu kirim.</p>
        </div>
        <a href="{{ route('tickets.create') }}" class="rounded-xl bg-[#b6252a] hover:bg-[#9e1c21] text-white font-semibold px-4 py-2.5 text-sm transition">
            + Buat Laporan
        </a>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('tickets.index') }}" class="mt-6 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/70 p-4">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari kode (LPR-...) atau judul..."
            class="flex-1 min-w-[200px] rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none"
        >
        <select name="status" class="w-full sm:w-auto rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none">
            <option value="">Semua Status</option>
            <option value="open" @selected(request('status') === 'open')>Tiket Masuk</option>
            <option value="in_progress" @selected(request('status') === 'in_progress')>Sedang Ditangani</option>
            <option value="resolved" @selected(request('status') === 'resolved')>Selesai</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
            <option value="overdue" @selected(request('status') === 'overdue')>Lewat SLA</option>
        </select>
        <select name="category_id" class="w-full sm:w-auto rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 px-3.5 py-2 text-sm focus:border-[#b6252a] focus:outline-none">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat['id'] }}" @selected(request('category_id') == $cat['id'])>{{ $cat['name'] }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-slate-900 dark:bg-[#b6252a] hover:bg-slate-800 dark:hover:bg-[#9e1c21] text-white font-medium px-4 py-2 text-sm cursor-pointer">
            Filter
        </button>
    </form>

    {{-- Tabel Tiket --}}
    <div class="mt-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/70 overflow-hidden">
        @if (count($tickets) === 0)
            <div class="p-12 text-center text-sm text-slate-500">
                Tidak ada tiket yang cocok dengan filter saat ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            <th class="px-5 py-3.5">Kode</th>
                            <th class="px-5 py-3.5">Keluhan & Lokasi</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Urgensi</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Batas SLA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                        @foreach ($tickets as $ticket)
                            @php
                                $badge = $statusLabels[$ticket['status']] ?? ['label' => $ticket['status'], 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800 transition">
                                <td class="px-5 py-4 font-semibold text-[#b6252a] dark:text-red-400 whitespace-nowrap">
                                    <a href="{{ route('tickets.show', $ticket['ticket_code']) }}" class="hover:underline">
                                        {{ $ticket['ticket_code'] }}
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('tickets.show', $ticket['ticket_code']) }}" class="font-medium text-slate-800 dark:text-slate-100 hover:text-[#b6252a] dark:hover:text-red-300">
                                        {{ $ticket['title'] }}
                                    </a>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $ticket['location']['building'] ?? '-' }} · {{ $ticket['location']['room_name'] ?? '-' }}
                                    </p>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    {{ $ticket['category']['name'] ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-xs font-medium text-slate-700 dark:text-slate-200 whitespace-nowrap">
                                    {{ $priorityLabels[$ticket['priority']] ?? $ticket['priority'] }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                    @if (!empty($ticket['is_overdue']))
                                        <span class="ml-1 inline-flex items-center rounded-full bg-red-100 text-[#ed1e28] px-2 py-0.5 text-[10px] font-semibold">
                                            Lewat SLA
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                    {{ $ticket['due_at_human'] ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
