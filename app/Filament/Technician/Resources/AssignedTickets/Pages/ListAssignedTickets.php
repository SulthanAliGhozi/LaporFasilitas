<?php

namespace App\Filament\Technician\Resources\AssignedTickets\Pages;

use App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource;
use App\Models\Ticket;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListAssignedTickets extends ListRecords
{
    protected static string $resource = AssignedTicketResource::class;

    public function mount(): void
    {
        parent::mount();

        if (blank($this->tableSearch) && filled(request('search'))) {
            $this->tableSearch = (string) request('search');
        }
    }

    public function getTabs(): array
    {
        $techId = Auth::id();

        return [
            'semua' => Tab::make('Semua Tugas')
                ->badge(fn (): int => Ticket::where('technician_id', $techId)->count()),
            'aktif' => Tab::make('Perlu Dikerjakan')
                ->badge(fn (): int => Ticket::where('technician_id', $techId)
                    ->whereIn('status', ['open', 'in_progress'])
                    ->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', ['open', 'in_progress'])),
            'overdue' => Tab::make('Lewat SLA')
                ->badge(fn (): int => Ticket::where('technician_id', $techId)
                    ->whereIn('status', ['open', 'in_progress'])
                    ->whereNotNull('due_at')
                    ->where('due_at', '<', now())
                    ->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query
                    ->whereIn('status', ['open', 'in_progress'])
                    ->whereNotNull('due_at')
                    ->where('due_at', '<', now())),
            'selesai' => Tab::make('Selesai')
                ->badge(fn (): int => Ticket::where('technician_id', $techId)
                    ->where('status', 'resolved')
                    ->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'resolved')),
        ];
    }
}
