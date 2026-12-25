<div style="padding: 0 0.25rem 1.25rem;">
    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0 0.25rem;">
        <div style="width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background: rgba(255, 255, 255, 0.16); color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.875rem;">
            LF
        </div>
        <div>
            <p style="margin: 0; font-weight: 700; font-size: 1rem; color: #ffffff; line-height: 1.2;">LaporFasilitas</p>
            <p style="margin: 0.1rem 0 0; font-size: 0.6875rem; color: rgba(255, 255, 255, 0.78);">Panel Admin</p>
        </div>
    </div>

    <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('create') }}"
       style="margin-top: 1.25rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; border-radius: 9999px; background-color: #ffffff; color: #b6252a; font-weight: 600; font-size: 0.875rem; padding: 0.625rem 1rem; text-decoration: none; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);">
        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Buat Tiket
    </a>
</div>
