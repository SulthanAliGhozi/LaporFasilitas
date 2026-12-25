@php
    $openTickets = \App\Models\Ticket::with(['location', 'user'])
        ->whereIn('status', ['open', 'in_progress'])
        ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
        ->latest()
        ->limit(6)
        ->get();

    $openCount = \App\Models\Ticket::where('status', 'open')->count();
@endphp

<div x-data="{ open: false }" @click.outside="open = false" style="position: relative; margin-right: 0.5rem;">
    <button
        type="button"
        @click="open = !open"
        title="Notifikasi Tiket Masuk"
        style="position: relative; width: 2.25rem; height: 2.25rem; border-radius: 9999px; border: 1px solid #e2e8f0; background: #ffffff; display: inline-flex; align-items: center; justify-content: center; color: #475569; cursor: pointer; transition: all 0.15s ease;"
    >
        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>
        @if ($openCount > 0)
            <span style="position: absolute; top: -0.2rem; right: -0.2rem; min-width: 1.1rem; height: 1.1rem; padding: 0 0.25rem; border-radius: 9999px; background: #ed1e28; color: #ffffff; font-size: 0.625rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">
                {{ $openCount }}
            </span>
        @endif
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        style="display: none; position: absolute; right: 0; top: 2.75rem; width: 21rem; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; box-shadow: 0 14px 30px -6px rgba(15, 23, 42, 0.16); z-index: 60; overflow: hidden;"
    >
        <div style="padding: 0.85rem 1rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
            <span style="font-size: 0.8125rem; font-weight: 700; color: #0f172a;">Notifikasi Tiket</span>
            <span style="font-size: 0.6875rem; font-weight: 600; color: #b6252a;">{{ $openCount }} belum ditugaskan</span>
        </div>

        <div style="max-height: 20rem; overflow-y: auto;">
            @forelse ($openTickets as $item)
                <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('edit', ['record' => $item]) }}"
                   style="display: block; padding: 0.75rem 1rem; border-bottom: 1px solid #f8fafc; text-decoration: none; transition: background 0.15s;"
                   onmouseover="this.style.background='#fdf2f2'" onmouseout="this.style.background='transparent'">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                        <span style="font-size: 0.75rem; font-weight: 700; color: #b6252a;">{{ $item->ticket_code }}</span>
                        <span style="font-size: 0.65rem; font-weight: 600; padding: 0.1rem 0.45rem; border-radius: 9999px; background: {{ $item->status === 'open' ? '#fffbeb' : '#f0f9ff' }}; color: {{ $item->status === 'open' ? '#b45309' : '#0369a1' }};">
                            {{ $item->status === 'open' ? 'Tiket Masuk' : 'Ditangani' }}
                        </span>
                    </div>
                    <p style="margin: 0.25rem 0 0; font-size: 0.8125rem; font-weight: 600; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $item->title }}
                    </p>
                    <p style="margin: 0.15rem 0 0; font-size: 0.7rem; color: #64748b;">
                        {{ $item->user?->name ?? 'Pelapor' }} · {{ $item->location?->room_name ?? '-' }}
                    </p>
                </a>
            @empty
                <div style="padding: 2rem 1rem; text-align: center; font-size: 0.8125rem; color: #64748b;">
                    Tidak ada tiket aktif saat ini.
                </div>
            @endforelse
        </div>

        <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}?activeTab=open"
           style="display: block; padding: 0.65rem 1rem; text-align: center; font-size: 0.75rem; font-weight: 600; color: #b6252a; background: #f8fafc; text-decoration: none;">
            Lihat Semua Tiket Masuk →
        </a>
    </div>
</div>
