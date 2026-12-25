@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Notifikasi</h1>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Pembaruan status laporan dan penugasan teknisi.</p>
        </div>

        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 cursor-pointer">
                    Tandai Semua Dibaca ({{ $unreadCount }})
                </button>
            </form>
        @endif
    </div>

    <div class="mt-6 space-y-3">
        @forelse ($notifications as $notif)
            <div class="rounded-2xl border p-4 flex flex-wrap items-start justify-between gap-4 {{ $notif['is_read'] ? 'border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/70' : 'border-[#b6252a]/30 bg-[#fdf2f2]/40 dark:bg-[#b6252a]/15' }}">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        @if (!$notif['is_read'])
                            <span class="w-2 h-2 rounded-full bg-[#ed1e28]"></span>
                        @endif
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $notif['title'] }}</p>
                        <span class="text-xs text-slate-400">· {{ $notif['created_at_human'] }}</span>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-300">{{ $notif['message'] }}</p>
                    @if (!empty($notif['ticket_code']))
                        <a href="{{ route('tickets.show', $notif['ticket_code']) }}" class="inline-block text-xs font-semibold text-[#b6252a] dark:text-red-400 hover:underline">
                            Lihat Tiket {{ $notif['ticket_code'] }} →
                        </a>
                    @endif
                </div>

                @if (!$notif['is_read'])
                    <form method="POST" action="{{ route('notifications.read', $notif['id']) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 cursor-pointer">
                            Tandai Dibaca
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/70 p-12 text-center text-sm text-slate-500 dark:text-slate-400">
                Belum ada notifikasi.
            </div>
        @endforelse
    </div>
@endsection
