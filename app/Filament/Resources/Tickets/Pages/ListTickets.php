<?php

namespace App\Filament\Resources\Tickets\Pages;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Ticket;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListTickets extends ListRecords
{
    protected static string $resource = TicketResource::class;

    public function mount(): void
    {
        parent::mount();

        if (blank($this->tableSearch) && filled(request('search'))) {
            $this->tableSearch = (string) request('search');
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua')
                ->badge(Ticket::count()),
            'open' => Tab::make('Tiket Masuk')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'open'))
                ->badge(Ticket::where('status', 'open')->count())
                ->badgeColor('warning'),
            'in_progress' => Tab::make('Ditangani')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'in_progress'))
                ->badge(Ticket::where('status', 'in_progress')->count())
                ->badgeColor('info'),
            'overdue' => Tab::make('Lewat SLA')
                ->modifyQueryUsing(fn (Builder $query) => $query
                    ->whereIn('status', ['open', 'in_progress'])
                    ->whereNotNull('due_at')
                    ->where('due_at', '<', now()))
                ->badge(Ticket::whereIn('status', ['open', 'in_progress'])->whereNotNull('due_at')->where('due_at', '<', now())->count())
                ->badgeColor('danger'),
            'resolved' => Tab::make('Selesai')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'resolved'))
                ->badge(Ticket::where('status', 'resolved')->count())
                ->badgeColor('success'),
            'rejected' => Tab::make('Ditolak')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'rejected'))
                ->badge(Ticket::where('status', 'rejected')->count())
                ->badgeColor('gray'),
        ];
    }
}
