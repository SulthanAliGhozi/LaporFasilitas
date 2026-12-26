<?php

namespace App\Filament\Technician\Resources\AssignedTickets;

use App\Filament\Resources\Tickets\Schemas\TicketInfolist;
use App\Filament\Technician\Resources\AssignedTickets\Pages\ListAssignedTickets;
use App\Filament\Technician\Resources\AssignedTickets\Pages\ViewAssignedTicket;
use App\Models\Notification;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Services\BrevoEmailService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssignedTicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $navigationLabel = 'Tugas Perbaikan';

    protected static ?string $modelLabel = 'Tugas Perbaikan';

    protected static ?string $pluralModelLabel = 'Tugas Perbaikan';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('technician_id', Auth::id());
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Ticket::where('technician_id', Auth::id())
            ->whereIn('status', ['open', 'in_progress'])
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $hasOverdue = Ticket::where('technician_id', Auth::id())
            ->whereIn('status', ['open', 'in_progress'])
            ->whereNotNull('due_at')
            ->where('due_at', '<', now())
            ->exists();

        return $hasOverdue ? 'danger' : 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return TicketInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('ticket_code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),
                ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->disk('public')
                    ->square()
                    ->imageSize(40)
                    ->defaultImageUrl('data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"><rect width="40" height="40" rx="6" fill="#f1f5f9"/><text x="20" y="24" text-anchor="middle" font-size="10" fill="#94a3b8">-</text></svg>')),
                TextColumn::make('title')
                    ->label('Keluhan')
                    ->searchable()
                    ->limit(36)
                    ->description(fn (Ticket $record): string => $record->location?->room_name ?? '-'),
                TextColumn::make('user.name')
                    ->label('Pelapor')
                    ->searchable(),
                TextColumn::make('priority')
                    ->label('Urgensi')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'low' => 'Rendah',
                        'medium' => 'Sedang',
                        'high' => 'Tinggi',
                        'critical' => 'Kritis',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'low' => 'gray',
                        'medium' => 'info',
                        'high' => 'warning',
                        'critical' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open' => 'Tiket Masuk',
                        'in_progress' => 'Ditangani',
                        'resolved' => 'Selesai',
                        'rejected' => 'Ditolak',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'warning',
                        'in_progress' => 'info',
                        'resolved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('due_at')
                    ->label('Batas SLA')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->color(fn (Ticket $record): string => (
                        in_array($record->status, ['open', 'in_progress'], true)
                        && $record->due_at?->isPast()
                    ) ? 'danger' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'open' => 'Tiket Masuk',
                        'in_progress' => 'Ditangani',
                        'resolved' => 'Selesai',
                    ]),
            ])
            ->recordActions([
                static::laporPenangananAction(),
                ViewAction::make(),
            ]);
    }

    public static function laporPenangananAction(): Action
    {
        return Action::make('laporPenanganan')
            ->label('Update Progres')
            ->icon(Heroicon::OutlinedCheckBadge)
            ->color('success')
            ->visible(fn (Ticket $record): bool => in_array($record->status, ['open', 'in_progress'], true))
            ->schema([
                Select::make('status')
                    ->label('Status Penanganan')
                    ->options([
                        'in_progress' => 'Sedang Dikerjakan',
                        'resolved' => 'Selesai Diperbaiki',
                    ])
                    ->default('resolved')
                    ->required(),
                Textarea::make('note')
                    ->label('Catatan Hasil Penanganan')
                    ->required()
                    ->placeholder('Jelaskan tindakan perbaikan yang sudah dilakukan...'),
                FileUpload::make('evidence_path')
                    ->label('Foto Bukti Perbaikan (Opsional)')
                    ->image()
                    ->disk('public')
                    ->directory('tickets/evidence')
                    ->maxSize(2048),
            ])
            ->action(function (Ticket $record, array $data): void {
                $oldStatus = $record->status;
                $user = Auth::user();

                DB::transaction(function () use ($record, $data, $oldStatus, $user): void {
                    $record->update([
                        'status' => $data['status'],
                        'resolved_at' => $data['status'] === 'resolved' ? now() : null,
                    ]);

                    TicketLog::create([
                        'ticket_id' => $record->id,
                        'user_id' => $user->id,
                        'status_from' => $oldStatus,
                        'status_to' => $data['status'],
                        'note' => $data['note'],
                        'evidence_path' => $data['evidence_path'] ?? null,
                    ]);

                    $statusTitle = $data['status'] === 'resolved'
                        ? "Tiket {$record->ticket_code} telah selesai diperbaiki"
                        : "Update penanganan tiket {$record->ticket_code}";

                    Notification::create([
                        'user_id' => $record->user_id,
                        'ticket_id' => $record->id,
                        'title' => $statusTitle,
                        'message' => "{$user->name}: {$data['note']}",
                    ]);
                });

                if ($record->user) {
                    app(BrevoEmailService::class)->sendTicketNotification(
                        toEmail: $record->user->email,
                        toName: $record->user->name,
                        ticketCode: $record->ticket_code,
                        title: $record->title,
                        statusLabel: $data['status'] === 'resolved' ? 'Selesai Diperbaiki' : 'Sedang Dikerjakan',
                        note: "{$user->name}: {$data['note']}",
                    );
                }

                FilamentNotification::make()
                    ->title('Laporan penanganan berhasil disimpan')
                    ->success()
                    ->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssignedTickets::route('/'),
            'view' => ViewAssignedTicket::route('/{record}'),
        ];
    }
}
