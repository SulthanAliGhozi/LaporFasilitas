@php
    $openTickets = \App\Models\Ticket::with(['location', 'user'])
        ->whereIn('status', ['open', 'in_progress'])
        ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
        ->latest()
        ->limit(6)
        ->get();

    $openCount = \App\Models\Ticket::where('status', 'open')->count();
    $admin = auth()->user();
@endphp

<div style="display: flex; align-items: center; gap: 0.625rem; margin-right: 0.25rem;">
    {{-- Tombol Dark / Light Mode Toggle (seragam dengan Dashboard User) --}}
    <button
        type="button"
        onclick="toggleAdminTheme()"
        title="Ganti Mode Terang / Gelap"
        class="lf-btn-outline"
        style="width: 2.25rem; height: 2.25rem; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;"
    >
        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
        </svg>
    </button>

    {{-- Dropdown Lonceng Notifikasi --}}
    <div x-data="{ open: false }" @click.outside="open = false" style="position: relative;">
        <button
            type="button"
            @click="open = !open"
            title="Notifikasi Tiket Masuk"
            class="lf-btn-outline"
            style="position: relative; width: 2.25rem; height: 2.25rem; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;"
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
            class="lf-dropdown"
            style="display: none; position: absolute; right: 0; top: 2.75rem; width: 21rem; border-radius: 1rem; box-shadow: 0 14px 30px -6px rgba(15, 23, 42, 0.2); z-index: 60; overflow: hidden;"
        >
            <div class="lf-divider" style="padding: 0.85rem 1rem; border-bottom-width: 1px; border-bottom-style: solid; display: flex; align-items: center; justify-content: space-between;">
                <span class="lf-title" style="font-size: 0.8125rem; font-weight: 700;">Notifikasi Tiket</span>
                <span style="font-size: 0.6875rem; font-weight: 600; color: #d9484e;">{{ $openCount }} belum ditugaskan</span>
            </div>

            <div style="max-height: 20rem; overflow-y: auto;">
                @forelse ($openTickets as $item)
                    <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('edit', ['record' => $item]) }}"
                       class="lf-divider"
                       style="display: block; padding: 0.75rem 1rem; border-bottom-width: 1px; border-bottom-style: solid; text-decoration: none; transition: background 0.15s;"
                       onmouseover="this.style.background='rgba(182,37,42,0.08)'" onmouseout="this.style.background='transparent'">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                            <span style="font-size: 0.75rem; font-weight: 700; color: #d9484e;">{{ $item->ticket_code }}</span>
                            <span style="font-size: 0.65rem; font-weight: 600; padding: 0.1rem 0.45rem; border-radius: 9999px; background: {{ $item->status === 'open' ? '#fffbeb' : '#f0f9ff' }}; color: {{ $item->status === 'open' ? '#b45309' : '#0369a1' }};">
                                {{ $item->status === 'open' ? 'Tiket Masuk' : 'Ditangani' }}
                            </span>
                        </div>
                        <p class="lf-text" style="margin: 0.25rem 0 0; font-size: 0.8125rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $item->title }}
                        </p>
                        <p class="lf-muted" style="margin: 0.15rem 0 0; font-size: 0.7rem;">
                            {{ $item->user?->name ?? 'Pelapor' }} · {{ $item->location?->room_name ?? '-' }}
                        </p>
                    </a>
                @empty
                    <div class="lf-muted" style="padding: 2rem 1rem; text-align: center; font-size: 0.8125rem;">
                        Tidak ada tiket aktif saat ini.
                    </div>
                @endforelse
            </div>

            <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}?activeTab=open"
               style="display: block; padding: 0.65rem 1rem; text-align: center; font-size: 0.75rem; font-weight: 600; color: #d9484e; background: rgba(148, 163, 184, 0.08); text-decoration: none;">
                Lihat Semua Tiket Masuk →
            </a>
        </div>
    </div>

    {{-- Nama & Unit Admin (seragam dengan topbar User) --}}
    @if ($admin)
        <div style="text-align: left; line-height: 1.2; padding-left: 0.25rem;" class="hidden sm:block">
            <p class="lf-title" style="margin: 0; font-size: 0.875rem; font-weight: 600;">{{ $admin->name }}</p>
            <p class="lf-muted" style="margin: 0.1rem 0 0; font-size: 0.6875rem;">{{ $admin->unit_name ?? 'Admin Fasilitas' }}</p>
        </div>
    @endif
</div>
