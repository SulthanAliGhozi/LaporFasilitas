@php
    $openCount = \App\Models\Ticket::where('status', 'open')->count();
@endphp

<a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}?activeTab=open"
   title="Tiket Masuk Belum Ditangani"
   style="position: relative; width: 2.25rem; height: 2.25rem; border-radius: 9999px; border: 1px solid #e2e8f0; background: #ffffff; display: inline-flex; align-items: center; justify-content: center; color: #475569; text-decoration: none; margin-right: 0.5rem;">
    <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
    </svg>
    @if ($openCount > 0)
        <span style="position: absolute; top: -0.2rem; right: -0.2rem; min-width: 1.1rem; height: 1.1rem; padding: 0 0.25rem; border-radius: 9999px; background: #ed1e28; color: #ffffff; font-size: 0.625rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">
            {{ $openCount }}
        </span>
    @endif
</a>
