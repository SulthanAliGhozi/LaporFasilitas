<?php

namespace App\Filament\Resources\Tickets\Pages;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Notification;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Services\BrevoEmailService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateTicket extends CreateRecord
{
    protected static string $resource = TicketResource::class;

    protected function afterCreate(): void
    {
        /** @var Ticket $ticket */
        $ticket = $this->record;
        $ticket->loadMissing(['user', 'technician', 'location', 'category']);

        TicketLog::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id() ?? $ticket->user_id,
            'status_from' => null,
            'status_to' => $ticket->status,
            'note' => 'Tiket dibuat melalui Panel Admin.',
        ]);

        if ($ticket->user_id) {
            Notification::create([
                'user_id' => $ticket->user_id,
                'ticket_id' => $ticket->id,
                'title' => "Tiket {$ticket->ticket_code} dibuat",
                'message' => 'Laporan fasilitas telah dicatat oleh admin.',
            ]);
        }

        if ($ticket->user && $ticket->user->email) {
            app(BrevoEmailService::class)->sendTicketNotification(
                toEmail: $ticket->user->email,
                toName: $ticket->user->name,
                ticketCode: $ticket->ticket_code,
                title: $ticket->title,
                statusLabel: $ticket->status === 'in_progress' ? 'Sedang Ditangani' : 'Tiket Masuk',
                note: 'Laporan fasilitas telah dicatat melalui Panel Admin.',
            );
        }

        $reporterEmail = strtolower(trim((string) ($ticket->user?->email ?? '')));
        $techEmail = strtolower(trim((string) ($ticket->technician?->email ?? '')));
        if ($ticket->technician_id && $ticket->technician) {
            Notification::create([
                'user_id' => $ticket->technician_id,
                'ticket_id' => $ticket->id,
                'title' => "Tugas baru: {$ticket->ticket_code}",
                'message' => "Kamu ditugaskan menangani \"{$ticket->title}\".",
            ]);

            if ($techEmail !== '' && $ticket->technician_id !== $ticket->user_id && $techEmail !== $reporterEmail) {
                $locationLabel = trim(($ticket->location?->building ?? '-').' · '.($ticket->location?->room_name ?? '-'));
                $dueLabel = $ticket->due_at?->translatedFormat('d M Y, H:i') ?? '-';

                app(BrevoEmailService::class)->sendTicketNotification(
                    toEmail: $ticket->technician->email,
                    toName: $ticket->technician->name,
                    ticketCode: $ticket->ticket_code,
                    title: $ticket->title,
                    statusLabel: 'Tugas Baru',
                    note: "Kamu ditugaskan menangani tiket di {$locationLabel} (Batas SLA: {$dueLabel}).",
                );
            }
        }
    }
}
