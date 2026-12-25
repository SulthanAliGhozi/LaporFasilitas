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
        {{-- Header sama persis dengan Dashboard Pelapor --}}
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
            <div>
                <h1 style="margin: 0; font-size: 1.5rem; font-weight: 700; color: #0f172a;">Ringkasan Laporan</h1>
                <p style="margin: 0.25rem 0 0; font-size: 0.875rem; color: #64748b;">Pantau seluruh aduan fasilitas masuk, batas SLA, dan penugasan teknisi.</p>
            </div>
            <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}"
               style="border-radius: 0.75rem; border: 1px solid #e2e8f0; background: #ffffff; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500; color: #334155; text-decoration: none;">
                Lihat Semua Tiket
            </a>
        </div>

        {{-- Baris Atas: 5 Kartu Kategori Cepat (1:1 dengan Dashboard Pelapor) --}}
        <div>
            <p style="margin: 0; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: #94a3b8;">
                Ringkasan per Kategori
            </p>
            <div style="margin-top: 0.75rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 0.875rem;">
                @foreach ($byCategory as $cat)
                    <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('index') }}"
                       style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1rem; text-decoration: none; display: block;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <span style="width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background: #fdf2f2; color: #b6252a; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem;">
                                {{ strtoupper(substr($cat->name, 0, 2)) }}
                            </span>
                            <span style="font-size: 0.6875rem; font-weight: 500; color: #94a3b8;">SLA {{ $cat->sla_hours }}j</span>
                        </div>
                        <p style="margin: 0.75rem 0 0; font-size: 0.875rem; font-weight: 600; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $cat->name }}
                        </p>
                        <p style="margin: 0.15rem 0 0; font-size: 0.75rem; color: #64748b;">
                            {{ $cat->tickets_count }} laporan masuk
                        </p>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Grid Utama 8:4: Tabel Tiket Terbaru (Kiri) + Donut Tingkat Selesai & 3 Status Bar (Kanan) --}}
        <div class="lf-admin-grid">
            {{-- Kiri: Tabel Tiket Terbaru --}}
            <div class="lf-admin-main-col" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem; overflow-x: auto;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                    <h2 style="margin: 0; font-size: 1rem; font-weight: 700; color: #0f172a;">Tiket Terbaru Masuk</h2>
                    <span style="font-size: 0.75rem; color: #94a3b8;">6 laporan terakhir</span>
                </div>

                @if ($recentTickets->isEmpty())
                    <p style="padding: 2.5rem 0; text-align: center; font-size: 0.875rem; color: #64748b;">
                        Belum ada laporan kerusakan masuk.
                    </p>
                @else
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 1px solid #f1f5f9; font-size: 0.6875rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8;">
                                <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Kode</th>
                                <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Keluhan &amp; Lokasi</th>
                                <th style="padding-bottom: 0.75rem; padding-right: 1rem;">Status</th>
                                <th style="padding-bottom: 0.75rem;">Batas SLA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentTickets as $ticket)
                                @php
                                    $badge = $statusLabels[$ticket->status] ?? ['label' => $ticket->status, 'bg' => '#f1f5f9', 'text' => '#334155', 'border' => '#e2e8f0'];
                                    $isOverdue = in_array($ticket->status, ['open', 'in_progress'], true) && $ticket->due_at?->isPast();
                                @endphp
                                <tr style="border-bottom: 1px solid #f8fafc; font-size: 0.875rem;">
                                    <td style="padding: 0.875rem 1rem 0.875rem 0; white-space: nowrap;">
                                        <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('edit', ['record' => $ticket]) }}"
                                           style="font-weight: 600; color: #b6252a; text-decoration: none;">
                                            {{ $ticket->ticket_code }}
                                        </a>
                                    </td>
                                    <td style="padding: 0.875rem 1rem 0.875rem 0;">
                                        <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('edit', ['record' => $ticket]) }}"
                                           style="font-weight: 500; color: #1e293b; text-decoration: none; display: block;">
                                            {{ \Illuminate\Support\Str::limit($ticket->title, 42) }}
                                        </a>
                                        <span style="font-size: 0.75rem; color: #64748b;">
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
                                    <td style="padding: 0.875rem 0; white-space: nowrap; font-size: 0.75rem; color: #64748b;">
                                        {{ $ticket->due_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            {{-- Kanan: Donut Persentase & 3 Status Bar (1:1 dengan Dashboard Pelapor) --}}
            <div class="lf-admin-side-col" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.25rem;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <h2 style="margin: 0; font-size: 1rem; font-weight: 700; color: #0f172a;">Tingkat Selesai</h2>
                    <span style="font-size: 0.75rem; color: #94a3b8;">Total {{ $total }} tiket</span>
                </div>

                <div style="margin: 1.25rem 0; display: flex; justify-content: center;">
                    <div style="position: relative; width: 9rem; height: 9rem;">
                        <svg style="width: 100%; height: 100%; transform: rotate(-90deg);" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="15.915" fill="none" stroke="#f1f5f9" stroke-width="3.2" />
                            <circle cx="18" cy="18" r="15.915" fill="none" stroke="#b6252a" stroke-width="3.2" stroke-dasharray="{{ $resolvedRate }}, 100" stroke-linecap="round" />
                        </svg>
                        <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                            <span style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">{{ $resolvedRate }}%</span>
                            <span style="font-size: 0.6875rem; font-weight: 500; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Selesai</span>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
                    <div>
                        <div style="display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 500; color: #475569;">
                            <span>Tiket Masuk (Open)</span>
                            <span>{{ $open }}</span>
                        </div>
                        <div style="margin-top: 0.375rem; height: 0.375rem; width: 100%; border-radius: 9999px; background: #f1f5f9; overflow: hidden;">
                            <div style="height: 100%; border-radius: 9999px; background: #f59e0b; width: {{ $total > 0 ? round(($open / $total) * 100) : 0 }}%;"></div>
                        </div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 500; color: #475569;">
                            <span>Sedang Ditangani</span>
                            <span>{{ $inProgress }}</span>
                        </div>
                        <div style="margin-top: 0.375rem; height: 0.375rem; width: 100%; border-radius: 9999px; background: #f1f5f9; overflow: hidden;">
                            <div style="height: 100%; border-radius: 9999px; background: #0ea5e9; width: {{ $total > 0 ? round(($inProgress / $total) * 100) : 0 }}%;"></div>
                        </div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 500; color: #475569;">
                            <span>Selesai Diperbaiki</span>
                            <span>{{ $resolved }}</span>
                        </div>
                        <div style="margin-top: 0.375rem; height: 0.375rem; width: 100%; border-radius: 9999px; background: #f1f5f9; overflow: hidden;">
                            <div style="height: 100%; border-radius: 9999px; background: #10b981; width: {{ $total > 0 ? round(($resolved / $total) * 100) : 0 }}%;"></div>
                        </div>
                    </div>

                    @if ($overdue > 0)
                        <div style="padding-top: 0.5rem; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; font-size: 0.75rem; font-weight: 600; color: #ed1e28;">
                            <span>Melewati Batas SLA</span>
                            <span>{{ $overdue }} tiket</span>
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
