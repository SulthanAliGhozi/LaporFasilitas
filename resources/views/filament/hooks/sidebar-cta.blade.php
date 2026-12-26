@php
    $isTechPanel = filament()->getCurrentPanel()?->getId() === 'teknisi';
    $ctaUrl = $isTechPanel
        ? \App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource::getUrl('index')
        : \App\Filament\Resources\Tickets\TicketResource::getUrl('create');
    $ctaLabel = $isTechPanel ? 'Tugas Perbaikan' : 'Buat Tiket';
@endphp

<div style="padding: 0 0 1.25rem;">
    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0 0.25rem;">
        <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.875rem; background: #1a1a1d; border: 1px solid rgba(255, 255, 255, 0.25); padding: 0.375rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);">
            <img src="{{ asset('images/icon.png') }}" alt="LaporFasilitas" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
        <div>
            <p style="margin: 0; font-weight: 700; font-size: 1rem; color: #ffffff; line-height: 1.2;">LaporFasilitas</p>
            <p style="margin: 0.125rem 0 0; font-size: 0.6875rem; color: rgba(255, 255, 255, 0.8);">HelpDesk FIT</p>
        </div>
    </div>

    <a href="{{ $ctaUrl }}"
       style="margin-top: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; border-radius: 1rem; background-color: #ffffff; color: #b6252a; font-weight: 600; font-size: 0.875rem; line-height: 1; padding: 0.7rem 1rem; text-decoration: none; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14); box-sizing: border-box;">
        <svg style="width: 1rem; height: 1rem; flex-shrink: 0;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            @if ($isTechPanel)
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63" />
            @else
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            @endif
        </svg>
        <span>{{ $ctaLabel }}</span>
    </a>
</div>
