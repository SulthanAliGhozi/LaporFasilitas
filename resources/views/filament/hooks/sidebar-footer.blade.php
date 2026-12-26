@php
    $isTechPanel = filament()->getCurrentPanel()?->getId() === 'teknisi';
    $footerUrl = $isTechPanel
        ? \App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource::getUrl('index') . '?tab=overdue'
        : \App\Filament\Resources\Tickets\TicketResource::getUrl('index') . '?tab=overdue';
@endphp

<div style="padding: 0.75rem 1rem 1rem;">
    <div style="border-radius: 1rem; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 1rem; border: 1px solid rgba(255, 255, 255, 0.2); color: #ffffff;">
        <p style="margin: 0; font-size: 0.75rem; font-weight: 600;">{{ $isTechPanel ? 'Tugas & SLA' : 'SLA & Tiket Masuk' }}</p>
        <p style="margin: 0.3rem 0 0; font-size: 0.7rem; color: rgba(255, 255, 255, 0.82); line-height: 1.4;">
            {{ $isTechPanel ? 'Laporkan hasil perbaikan beserta foto bukti sebelum batas SLA.' : 'Pantau laporan lewat batas SLA dan tugaskan teknisi lebih cepat.' }}
        </p>
        <a href="{{ $footerUrl }}"
           style="margin-top: 0.75rem; display: flex; align-items: center; justify-content: center; width: 100%; border-radius: 0.75rem; background: rgba(255, 255, 255, 0.2); color: #ffffff; font-size: 0.75rem; font-weight: 600; line-height: 1; padding: 0.6rem 0.75rem; text-decoration: none; box-sizing: border-box;">
            {{ $isTechPanel ? 'Buka Daftar Tugas' : 'Cek Tiket Overdue' }}
        </a>
    </div>
</div>
