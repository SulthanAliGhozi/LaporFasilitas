<x-filament-panels::page>
    @php
        $statusLabels = [
            'open' => ['label' => 'Tiket Masuk', 'bg' => '#fffbeb', 'text' => '#b45309', 'border' => '#fde68a'],
            'in_progress' => ['label' => 'Ditangani', 'bg' => '#f0f9ff', 'text' => '#0369a1', 'border' => '#bae6fd'],
            'resolved' => ['label' => 'Selesai', 'bg' => '#ecfdf5', 'text' => '#047857', 'border' => '#a7f3d0'],
            'rejected' => ['label' => 'Ditolak', 'bg' => '#fef2f2', 'text' => '#b91c1c', 'border' => '#fecaca'],
        ];
    @endphp

    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        {{-- Header sama persis dengan Dashboard Admin & User --}}
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
            <div>
                <h1 class="lf-title" style="margin: 0; font-size: 1.5rem; font-weight: 700;">Ringkasan Tugas Teknisi</h1>
                <p class="lf-muted" style="margin: 0.25rem 0 0; font-size: 0.875rem;">
                    {{ $user->name }} · {{ $user->unit_name ?: 'Teknisi Lapangan FIT' }} — Ketepatan SLA {{ $slaRate }}%
                </p>
            </div>
            <a href="{{ $ticketsUrl }}"
               class="lf-btn-outline"
               style="border-radius: 0.75rem; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500; text-decoration: none;">
                Lihat Semua Tugas
            </a>
        </div>

        {{-- Baris Atas: Kartu Kategori Sesuai Divisi Teknisi --}}
        <div>
            <p class="lf-muted" style="margin: 0; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em;">
                Bidang Tugas Kamu
            </p>
            <div style="margin-top: 0.75rem; display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 280px)); gap: 0.875rem;">
                @foreach ($byCategory as $cat)
                    <a href="{{ $ticketsUrl }}"
                       class="lf-card"
                       style="padding: 1rem; text-decoration: none; display: block; transition: transform 0.15s ease;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <span style="width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background: rgba(182, 37, 42, 0.12); color: #d9484e; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem;">
                                {{ strtoupper(substr($cat->name, 0, 2)) }}
                            </span>
                            <span class="lf-muted" style="font-size: 0.6875rem; font-weight: 500;">SLA {{ $cat->sla_hours }}j</span>
                        </div>
                        <p class="lf-text" style="margin: 0.75rem 0 0; font-size: 0.875rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $cat->name }}
                        </p>
                        <p class="lf-muted" style="margin: 0.15rem 0 0; font-size: 0.75rem;">
                            {{ $cat->tickets_count }} tugas ditugaskan
                        </p>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Grid Utama 8:4: Tabel Tugas Prioritas & Selesai Terbaru (Kiri) + Donut Tingkat Selesai & 3 Status Bar (Kanan) --}}
        <div class="lf-admin-grid">
            <div class="lf-admin-main-col" style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div class="lf-card" style="padding: 1.25rem; overflow-x: auto;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                        <h2 class="lf-title" style="margin: 0; font-size: 1rem; font-weight: 700;">Tugas Perlu Dikerjakan</h2>
                        <span class="lf-muted" style="font-size: 0.75rem;">Prioritas SLA terdekat</span>
                    </div>

                    @if ($activeTickets->isEmpty())
                        <p class="lf-muted" style="padding: 2rem 0; text-align: center; font-size: 0.875rem;">
                            Belum ada tugas aktif yang menunggu penanganan.
                        </p>
                    @else
                        <table style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr class="lf-divider" style="border-bottom-width: 1px; border-bottom-style: solid; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8;">
                                    <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Kode</th>
                                    <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Keluhan &amp; Lokasi</th>
                                    <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Status</th>
                                    <th style="padding-bottom: 0.75rem;">Batas SLA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($activeTickets as $ticket)
                                    @php
                                        $badge = $statusLabels[$ticket->status] ?? ['label' => $ticket->status, 'bg' => '#f1f5f9', 'text' => '#334155', 'border' => '#e2e8f0'];
                                        $isOverdue = in_array($ticket->status, ['open', 'in_progress'], true) && $ticket->due_at?->isPast();
                                    @endphp
                                    <tr class="lf-divider" style="border-bottom-width: 1px; border-bottom-style: solid; font-size: 0.875rem;">
                                        <td style="padding: 0.875rem 1rem 0.875rem 0; white-space: nowrap;">
                                            <a href="{{ \App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource::getUrl('view', ['record' => $ticket]) }}"
                                               style="font-weight: 600; color: #d9484e; text-decoration: none;">
                                                {{ $ticket->ticket_code }}
                                            </a>
                                        </td>
                                        <td style="padding: 0.875rem 1rem 0.875rem 0;">
                                            <a href="{{ \App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource::getUrl('view', ['record' => $ticket]) }}"
                                               class="lf-text"
                                               style="font-weight: 500; text-decoration: none; display: block;">
                                                {{ \Illuminate\Support\Str::limit($ticket->title, 42) }}
                                            </a>
                                            <span class="lf-muted" style="font-size: 0.75rem;">
                                                {{ $ticket->location?->building ?? '-' }} · {{ $ticket->location?->room_name ?? '-' }}
                                            </span>
                                        </td>
                                        <td style="padding: 0.875rem 1rem 0.875rem 0; white-space: nowrap;">
                                            <span style="display: inline-flex; align-items: center; padding: 0.15rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; background: {{ $badge['bg'] }}; color: {{ $badge['text'] }}; border: 1px solid {{ $badge['border'] }};">
                                                {{ $badge['label'] }}
                                            </span>
                                            @if ($isOverdue)
                                                <span style="margin-left: 0.25rem; display: inline-flex; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.625rem; font-weight: 600; background: #fee2e2; color: #ed1e28;">
                                                    Lewat SLA
                                                </span>
                                            @endif
                                        </td>
                                        <td class="lf-muted" style="padding: 0.875rem 0; white-space: nowrap; font-size: 0.75rem;">
                                            {{ $ticket->due_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

                @if ($recentResolved->isNotEmpty())
                    <div class="lf-card" style="padding: 1.25rem; overflow-x: auto;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                            <h2 class="lf-title" style="margin: 0; font-size: 1rem; font-weight: 700;">Tugas Selesai Terbaru</h2>
                            <a href="{{ $ticketsUrl }}?tab=selesai" style="font-size: 0.75rem; font-weight: 600; color: #d9484e; text-decoration: none;">
                                Lihat Semua →
                            </a>
                        </div>

                        <table style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr class="lf-divider" style="border-bottom-width: 1px; border-bottom-style: solid; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8;">
                                    <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Kode</th>
                                    <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Keluhan &amp; Lokasi</th>
                                    <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Status</th>
                                    <th style="padding-bottom: 0.75rem;">Selesai Pada</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentResolved as $ticket)
                                    @php
                                        $badge = $statusLabels['resolved'];
                                    @endphp
                                    <tr class="lf-divider" style="border-bottom-width: 1px; border-bottom-style: solid; font-size: 0.875rem;">
                                        <td style="padding: 0.875rem 1rem 0.875rem 0; white-space: nowrap;">
                                            <a href="{{ \App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource::getUrl('view', ['record' => $ticket]) }}"
                                               style="font-weight: 600; color: #d9484e; text-decoration: none;">
                                                {{ $ticket->ticket_code }}
                                            </a>
                                        </td>
                                        <td style="padding: 0.875rem 1rem 0.875rem 0;">
                                            <a href="{{ \App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource::getUrl('view', ['record' => $ticket]) }}"
                                               class="lf-text"
                                               style="font-weight: 500; text-decoration: none; display: block;">
                                                {{ \Illuminate\Support\Str::limit($ticket->title, 42) }}
                                            </a>
                                            <span class="lf-muted" style="font-size: 0.75rem;">
                                                {{ $ticket->location?->building ?? '-' }} · {{ $ticket->location?->room_name ?? '-' }}
                                            </span>
                                        </td>
                                        <td style="padding: 0.875rem 1rem 0.875rem 0; white-space: nowrap;">
                                            <span style="display: inline-flex; align-items: center; padding: 0.15rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; background: {{ $badge['bg'] }}; color: {{ $badge['text'] }}; border: 1px solid {{ $badge['border'] }};">
                                                {{ $badge['label'] }}
                                            </span>
                                        </td>
                                        <td class="lf-muted" style="padding: 0.875rem 0; white-space: nowrap; font-size: 0.75rem;">
                                            {{ $ticket->resolved_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="lf-admin-side-col lf-card" style="padding: 1.25rem;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <h2 class="lf-title" style="margin: 0; font-size: 1rem; font-weight: 700;">Tingkat Selesai</h2>
                    <span class="lf-muted" style="font-size: 0.75rem;">Total {{ $total }} tugas</span>
                </div>

                <div style="margin: 1.25rem 0; display: flex; justify-content: center;">
                    <div style="position: relative; width: 9rem; height: 9rem;">
                        <svg style="width: 100%; height: 100%; transform: rotate(-90deg);" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="15.915" fill="none" stroke="rgba(148, 163, 184, 0.2)" stroke-width="3.2" />
                            @if ($resolvedRate > 0)
                                <circle cx="18" cy="18" r="15.915" fill="none" stroke="#b6252a" stroke-width="3.2" stroke-dasharray="{{ $resolvedRate }}, 100" stroke-linecap="round" />
                            @endif
                        </svg>
                        <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                            <span class="lf-title" style="font-size: 1.5rem; font-weight: 700;">{{ $resolvedRate }}%</span>
                            <span class="lf-muted" style="font-size: 0.6875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">Selesai</span>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
                    <div>
                        <div class="lf-muted" style="display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 500;">
                            <span>Tiket Masuk (Open)</span>
                            <span>{{ $open }}</span>
                        </div>
                        <div class="lf-track" style="margin-top: 0.375rem; height: 0.375rem; width: 100%; border-radius: 9999px; overflow: hidden;">
                            <div style="height: 100%; border-radius: 9999px; background: #f59e0b; width: {{ $total > 0 ? round(($open / $total) * 100) : 0 }}%;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="lf-muted" style="display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 500;">
                            <span>Sedang Ditangani</span>
                            <span>{{ $inProgress }}</span>
                        </div>
                        <div class="lf-track" style="margin-top: 0.375rem; height: 0.375rem; width: 100%; border-radius: 9999px; overflow: hidden;">
                            <div style="height: 100%; border-radius: 9999px; background: #0ea5e9; width: {{ $total > 0 ? round(($inProgress / $total) * 100) : 0 }}%;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="lf-muted" style="display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 500;">
                            <span>Selesai Diperbaiki</span>
                            <span>{{ $resolved }}</span>
                        </div>
                        <div class="lf-track" style="margin-top: 0.375rem; height: 0.375rem; width: 100%; border-radius: 9999px; overflow: hidden;">
                            <div style="height: 100%; border-radius: 9999px; background: #10b981; width: {{ $total > 0 ? round(($resolved / $total) * 100) : 0 }}%;"></div>
                        </div>
                    </div>

                    @if ($overdue > 0)
                        <div class="lf-divider" style="padding-top: 0.5rem; border-top-width: 1px; border-top-style: solid; display: flex; align-items: center; justify-content: space-between; font-size: 0.75rem; font-weight: 600; color: #ed1e28;">
                            <span>Melewati Batas SLA</span>
                            <span>{{ $overdue }} tugas</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .lf-admin-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 1.5rem;
        }
        .lf-admin-main-col {
            grid-column: span 12 / span 12;
        }
        .lf-admin-side-col {
            grid-column: span 12 / span 12;
        }
        @media (min-width: 1280px) {
            .lf-admin-main-col {
                grid-column: span 8 / span 8;
            }
            .lf-admin-side-col {
                grid-column: span 4 / span 4;
            }
        }
    </style>
</x-filament-panels::page>
