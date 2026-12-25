<form method="GET" action="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}" style="position: relative; width: 20rem; max-width: 100%; margin-right: auto;">
    <svg style="width: 1rem; height: 1rem; color: #94a3b8; position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
    </svg>
    <input
        type="text"
        name="tableSearch"
        value="{{ request('tableSearch', request('search')) }}"
        placeholder="Cari kode atau judul tiket..."
        style="width: 100%; border-radius: 9999px; background-color: #f1f5f9; border: 1px solid transparent; padding: 0.5rem 1rem 0.5rem 2.5rem; font-size: 0.875rem; color: #334155; outline: none; transition: all 0.15s ease;"
        onfocus="this.style.backgroundColor='#ffffff'; this.style.borderColor='#b6252a';"
        onblur="this.style.backgroundColor='#f1f5f9'; this.style.borderColor='transparent';"
    >
</form>
