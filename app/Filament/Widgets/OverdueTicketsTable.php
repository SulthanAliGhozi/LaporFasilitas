<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Ticket;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class OverdueTicketsTable extends TableWidget
{
    protected static ?string $heading = 'Tiket Mendesak & Mendekati Batas SLA';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn (): Builder => Ticket::query()
                    ->with(['location', 'category'])
                    ->whereIn('status', ['open', 'in_progress'])
                    ->orderBy('due_at')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('ticket_code')
                    ->label('Kode')
                    ->weight('bold')
                    ->color('primary')
                    ->url(fn (Ticket $record): string => TicketResource::getUrl('edit', ['record' => $record])),
                TextColumn::make('title')
                    ->label('Keluhan')
                    ->limit(50),
                TextColumn::make('location.room_name')
                    ->label('Ruangan'),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge(),
                TextColumn::make('due_at')
                    ->label('Batas SLA')
                    ->dateTime('d M Y, H:i')
                    ->color(fn (Ticket $record): string => $record->due_at?->isPast() ? 'danger' : 'warning'),
            ])
            ->paginated(false);
    }
}
