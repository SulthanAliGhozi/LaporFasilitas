@php
    $isTechPanel = filament()->getCurrentPanel()?->getId() === 'teknisi';
    $searchAction = $isTechPanel
        ? \App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource::getUrl('index')
        : \App\Filament\Resources\Tickets\TicketResource::getUrl('index');
@endphp

<form method="GET" action="{{ $searchAction }}" style="position: relative; width: 100%; max-width: 20rem; margin-right: auto;">
    <svg style="width: 1rem; height: 1rem; color: #94a3b8; position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
    </svg>
    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="{{ $isTechPanel ? 'Cari kode atau judul tugas...' : 'Cari kode atau judul tiket...' }}"
        class="lf-search-input"
        style="width: 100%; border-radius: 9999px; border: 1px solid transparent; padding: 0.5rem 1rem 0.5rem 2.5rem; font-size: 0.875rem; outline: none; transition: all 0.15s ease;"
    >
</form>
