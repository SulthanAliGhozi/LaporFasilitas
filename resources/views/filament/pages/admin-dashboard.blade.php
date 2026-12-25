<x-filament-panels::page>
    @php
        $total = $stats['total'] ?? 0;
        $open = $stats['open'] ?? 0;
        $inProgress = $stats['in_progress'] ?? 0;
        $resolved = $stats['resolved'] ?? 0;
        $overdue = $stats['overdue'] ?? 0;
        $resolvedRate = $stats['resolved_rate'] ?? 0;

        $statusLabels = [
            'open' => ['label' => 'Tiket Masuk', 'bg' => '#fffbeb', 'text' => '#b45309', 'border' => '#fde68a'],
            'in_progress' => ['label' => 'Ditangani', 'bg' => '#f0f9ff', 'text' => '#0369a1', 'border' => '#bae6fd'],
            'resolved' => ['label' => 'Selesai', 'bg' => '#ecfdf5', 'text' => '#047857', 'border' => '#a7f3d0'],
            'rejected' => ['label' => 'Ditolak', 'bg' => '#fef2f2', 'text' => '#b91c1c', 'border' => '#fecaca'],
        ];
    @endphp

    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        {{-- Baris Atas: 4 Kartu Ringkasan Cepat (serasi dengan Dashboard Pelapor) --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}"
               style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem; text-decoration: none; display: block;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background: #fdf2f2; color: #b6252a; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem;">ALL</span>
                    <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 600;">SEMUA TIKET</span>
                </div>
                <p style="margin: 0.85rem 0 0; font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ $total }}</p>
                <p style="margin: 0.2rem 0 0; font-size: 0.75rem; color: #64748b;">Total laporan masuk</p>
            </a>

            <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}?activeTab=open"
               style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem; text-decoration: none; display: block;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background: #fffbeb; color: #d97706; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem;">OPN</span>
                    <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 600;">ANTRIAN</span>
                </div>
                <p style="margin: 0.85rem 0 0; font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ $open }}</p>
                <p style="margin: 0.2rem 0 0; font-size: 0.75rem; color: #64748b;">{{ $inProgress }} sedang ditangani</p>
            </a>

            <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}?activeTab=overdue"
               style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem; text-decoration: none; display: block;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background: #fef2f2; color: #ed1e28; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem;">SLA</span>
                    <span style="font-size: 0.7rem; color: #ed1e28; font-weight: 600;">MENDESAK</span>
                </div>
                <p style="margin: 0.85rem 0 0; font-size: 1.75rem; font-weight: 700; color: {{ $overdue > 0 ? '#ed1e28' : '#0f172a' }};">{{ $overdue }}</p>
                <p style="margin: 0.2rem 0 0; font-size: 0.75rem; color: #64748b;">Melewati batas SLA</p>
            </a>

            <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}?activeTab=resolved"
               style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem; text-decoration: none; display: block;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background: #ecfdf5; color: #059669; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem;">OK</span>
                    <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 600;">SELESAI</span>
                </div>
                <p style="margin: 0.85rem 0 0; font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ $resolved }}</p>
                <p style="margin: 0.2rem 0 0; font-size: 0.75rem; color: #64748b;">{{ $resolvedRate }}% tingkat selesai</p>
            </a>
        </div>

        {{-- Grid Utama: Tabel Tiket Terbaru (Kiri) + Donut & Kategori (Kanan) --}}
        <div style="display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 1.5rem;">
            <div style="grid-column: span 8 / span 8; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem; overflow-x: auto;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                    <h2 style="margin: 0; font-size: 1rem; font-weight: 700; color: #0f172a;">Tiket Masuk Terbaru</h2>
                    <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}"
                       style="font-size: 0.75rem; font-weight: 600; color: #b6252a; text-decoration: none;">
                        Kelola Semua →
                    </a>
                </div>

                @if ($recentTickets->isEmpty())
                    <p style="padding: 2rem 0; text-align: center; font-size: 0.875rem; color: #64748b;">
                        Belum ada tiket masuk.
                    </p>
                @else
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 1px solid #f1f5f9; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8;">
                                <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Kode</th>
                                <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Keluhan & Ruangan</th>
                                <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Pelapor</th>
                                <th style="padding-bottom: 0.75rem;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentTickets as $ticket)
                                @php
                                    $badge = $statusLabels[$ticket->status] ?? ['label' => $ticket->status, 'bg' => '#f1f5f9', 'text' => '#334155', 'border' => '#e2e8f0'];
                                    $isOverdue = in_array($ticket->status, ['open', 'in_progress'], true) && $ticket->due_at?->isPast();
                                @endphp
                                <tr style="border-bottom: 1px solid #f8fafc; font-size: 0.875rem;">
                                    <td style="padding: 0.85rem 1rem 0.85rem 0; white-space: nowrap;">
                                        <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('edit', ['record' => $ticket]) }}"
                                           style="font-weight: 700; color: #b6252a; text-decoration: none;">
                                            {{ $ticket->ticket_code }}
                                        </a>
                                    </td>
                                    <td style="padding: 0.85rem 1rem 0.85rem 0;">
                                        <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('edit', ['record' => $ticket]) }}"
                                           style="font-weight: 600; color: #1e293b; text-decoration: none; display: block;">
                                            {{ \Illuminate\Support\Str::limit($ticket->title, 45) }}
                                        </a>
                                        <span style="font-size: 0.75rem; color: #64748b;">
                                            {{ $ticket->location?->room_name ?? '-' }} · {{ $ticket->location?->floor ?? '-' }}
                                        </span>
                                    </td>
                                    <td style="padding: 0.85rem 1rem 0.85rem 0; font-size: 0.8rem; color: #475569; white-space: nowrap;">
                                        {{ $ticket->user?->name ?? '-' }}
                                    </td>
                                    <td style="padding: 0.85rem 0; white-space: nowrap;">
                                        <span style="display: inline-flex; align-items: center; padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: {{ $badge['bg'] }}; color: {{ $badge['text'] }}; border: 1px solid {{ $badge['border'] }};">
                                            {{ $badge['label'] }}
                                        </span>
                                        @if ($isOverdue)
                                            <span style="margin-left: 0.25rem; display: inline-flex; padding: 0.15rem 0.5rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; background: #fee2e2; color: #ed1e28;">
                                                Lewat SLA
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            {{-- Kanan: Donut Persentase Selesai & Statistik Kategori --}}
            <div style="grid-column: span 4 / span 4; display: flex; flex-direction: column; gap: 1.25rem;">
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <h2 style="margin: 0; font-size: 1rem; font-weight: 700; color: #0f172a;">Tingkat Selesai</h2>
                        <span style="font-size: 0.75rem; color: #94a3b8;">{{ $total }} tiket</span>
                    </div>

                    <div style="margin: 1.25rem 0; display: flex; justify-content: center;">
                        <div style="position: relative; width: 8.5rem; height: 8.5rem;">
                            <svg style="width: 100%; height: 100%; transform: rotate(-90deg);" viewBox="0 0 36 36">
                                <circle cx="18" cy="18" r="15.915" fill="none" stroke="#f1f5f9" stroke-width="3.2" />
                                <circle cx="18" cy="18" r="15.915" fill="none" stroke="#b6252a" stroke-width="3.2" stroke-dasharray="{{ $resolvedRate }}, 100" stroke-linecap="round" />
                            </svg>
                            <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                <span style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">{{ $resolvedRate }}%</span>
                                <span style="font-size: 0.65rem; font-weight: 600; color: #94a3b8; text-transform: uppercase;">Selesai</span>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach ($byCategory as $cat)
                            <div>
                                <div style="display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 500; color: #475569;">
                                    <span>{{ $cat->name }}</span>
                                    <span>{{ $cat->tickets_count }}</span>
                                </div>
                                <div style="margin-top: 0.35rem; height: 0.375rem; width: 100%; border-radius: 9999px; background: #f1f5f9; overflow: hidden;">
                                    <div style="height: 100%; border-radius: 9999px; background: #b6252a; width: {{ $total > 0 ? round(($cat->tickets_count / $total) * 100) : 0 }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
