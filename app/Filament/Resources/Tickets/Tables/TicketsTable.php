<?php

namespace App\Filament\Resources\Tickets\Tables;

use App\Models\Notification;
use App\Models\Technician;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Services\BrevoEmailService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketsTable
{
    public static function configure(Table $table): Table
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
                TextColumn::make('title')
                    ->label('Keluhan')
                    ->searchable()
                    ->limit(40)
                    ->description(fn (Ticket $record): string => ($record->location?->building ?? '-').' · '.($record->location?->room_name ?? '-')),
                TextColumn::make('user.name')
                    ->label('Pelapor')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('gray'),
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
                TextColumn::make('technician_name')
                    ->label('Teknisi')
                    ->placeholder('Belum ada')
                    ->searchable(),
                TextColumn::make('due_at')
                    ->label('Batas SLA')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->color(fn (Ticket $record): string => (
                        in_array($record->status, ['open', 'in_progress'], true)
                        && $record->due_at?->isPast()
                    ) ? 'danger' : 'gray')
                    ->description(fn (Ticket $record): ?string => (
                        in_array($record->status, ['open', 'in_progress'], true)
                        && $record->due_at?->isPast()
                    ) ? 'Lewat SLA' : null),
                ImageColumn::make('photo_path')
                    ->label('Foto Bukti')
                    ->disk('public')
                    ->square()
                    ->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'open' => 'Tiket Masuk',
                        'in_progress' => 'Ditangani',
                        'resolved' => 'Selesai',
                        'rejected' => 'Ditolak',
                    ]),
                SelectFilter::make('priority')
                    ->label('Urgensi')
                    ->options([
                        'low' => 'Rendah',
                        'medium' => 'Sedang',
                        'high' => 'Tinggi',
                        'critical' => 'Kritis',
                    ]),
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                SelectFilter::make('location_id')
                    ->label('Lokasi')
                    ->relationship('location', 'room_name'),
            ])
            ->recordActions([
                static::tugaskanAction(),
                static::selesaikanAction(),
                static::tolakAction(),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function tugaskanAction(): Action
    {
        return Action::make('tugaskan')
            ->label(fn (Ticket $record): string => $record->status === 'in_progress' ? 'Ganti Teknisi' : 'Tugaskan')
            ->icon(Heroicon::OutlinedWrenchScrewdriver)
            ->color('info')
            ->visible(fn (Ticket $record): bool => in_array($record->status, ['open', 'in_progress'], true))
            ->schema([
                Select::make('technician_id')
                    ->label('Pilih Petugas / Teknisi')
                    ->options(fn (): array => Technician::where('is_active', true)
                        ->whereNotNull('user_id')
                        ->orderBy('name')
                        ->get()
                        ->mapWithKeys(fn (Technician $tech): array => [
                            $tech->user_id => "{$tech->name} — {$tech->specialty}",
                        ])
                        ->all())
                    ->default(fn (Ticket $record): ?int => $record->technician_id)
                    ->searchable()
                    ->required(),
                Textarea::make('note')
                    ->label('Catatan Penugasan')
                    ->required()
                    ->default('Teknisi sedang menuju lokasi untuk pengecekan.'),
            ])
            ->action(function (Ticket $record, array $data): void {
                $oldStatus = $record->status;
                $tech = Technician::where('user_id', $data['technician_id'])->first();
                $techDisplay = $tech ? "{$tech->name} ({$tech->specialty})" : 'Teknisi';

                DB::transaction(function () use ($record, $data, $oldStatus, $tech, $techDisplay): void {
                    $record->update([
                        'status' => 'in_progress',
                        'technician_id' => $data['technician_id'],
                        'technician_name' => $techDisplay,
                    ]);

                    TicketLog::create([
                        'ticket_id' => $record->id,
                        'user_id' => Auth::id(),
                        'status_from' => $oldStatus,
                        'status_to' => 'in_progress',
                        'note' => "Ditugaskan ke {$techDisplay}. {$data['note']}",
                    ]);

                    Notification::create([
                        'user_id' => $record->user_id,
                        'ticket_id' => $record->id,
                        'title' => "Tiket {$record->ticket_code} sedang ditangani",
                        'message' => "{$techDisplay} ditugaskan untuk menangani laporan kamu.",
                    ]);

                    if ($tech?->user_id) {
                        Notification::create([
                            'user_id' => $tech->user_id,
                            'ticket_id' => $record->id,
                            'title' => "Tugas baru: {$record->ticket_code}",
                            'message' => "Kamu ditugaskan menangani \"{$record->title}\". {$data['note']}",
                        ]);
                    }
                });

                if ($record->user) {
                    app(BrevoEmailService::class)->sendTicketNotification(
                        toEmail: $record->user->email,
                        toName: $record->user->name,
                        ticketCode: $record->ticket_code,
                        title: $record->title,
                        statusLabel: 'Sedang Ditangani',
                        note: "Ditugaskan ke {$techDisplay}. {$data['note']}",
                    );
                }

                $techUser = $tech?->user;
                $reporterEmail = strtolower(trim((string) ($record->user?->email ?? '')));
                $techEmail = strtolower(trim((string) ($techUser?->email ?? '')));
                if ($techUser && $techEmail !== '' && $techUser->id !== $record->user_id && $techEmail !== $reporterEmail) {
                    $locationLabel = trim(($record->location?->building ?? '-').' · '.($record->location?->room_name ?? '-'));
                    $dueLabel = $record->due_at?->translatedFormat('d M Y, H:i') ?? '-';
                    $reporterName = $record->user?->name ?? 'Pelapor';

                    app(BrevoEmailService::class)->sendTicketNotification(
                        toEmail: $techUser->email,
                        toName: $techUser->name,
                        ticketCode: $record->ticket_code,
                        title: $record->title,
                        statusLabel: 'Tugas Baru',
                        note: "Kamu ditugaskan menangani laporan dari {$reporterName} di {$locationLabel} (Batas SLA: {$dueLabel}). Catatan admin: {$data['note']}",
                    );
                }

                FilamentNotification::make()
                    ->title('Teknisi berhasil ditugaskan')
                    ->success()
                    ->send();
            });
    }

    public static function selesaikanAction(): Action
    {
        return Action::make('selesaikan')
            ->label('Selesaikan')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->visible(fn (Ticket $record): bool => $record->status === 'in_progress')
            ->schema([
                Textarea::make('note')
                    ->label('Catatan Penyelesaian')
                    ->required()
                    ->placeholder('Jelaskan perbaikan yang sudah dilakukan...'),
                FileUpload::make('evidence_path')
                    ->label('Foto Bukti Perbaikan (Opsional)')
                    ->image()
                    ->disk('public')
                    ->directory('tickets/evidence')
                    ->maxSize(2048),
            ])
            ->action(function (Ticket $record, array $data): void {
                $oldStatus = $record->status;

                DB::transaction(function () use ($record, $data, $oldStatus): void {
                    $record->update([
                        'status' => 'resolved',
                        'resolved_at' => now(),
                    ]);

                    TicketLog::create([
                        'ticket_id' => $record->id,
                        'user_id' => Auth::id(),
                        'status_from' => $oldStatus,
                        'status_to' => 'resolved',
                        'note' => $data['note'],
                        'evidence_path' => $data['evidence_path'] ?? null,
                    ]);

                    Notification::create([
                        'user_id' => $record->user_id,
                        'ticket_id' => $record->id,
                        'title' => "Tiket {$record->ticket_code} selesai diperbaiki",
                        'message' => $data['note'],
                    ]);

                    if ($record->technician_id && $record->technician_id !== Auth::id()) {
                        Notification::create([
                            'user_id' => $record->technician_id,
                            'ticket_id' => $record->id,
                            'title' => "Tiket {$record->ticket_code} ditutup admin",
                            'message' => $data['note'],
                        ]);
                    }
                });

                if ($record->user) {
                    app(BrevoEmailService::class)->sendTicketNotification(
                        toEmail: $record->user->email,
                        toName: $record->user->name,
                        ticketCode: $record->ticket_code,
                        title: $record->title,
                        statusLabel: 'Selesai Diperbaiki',
                        note: $data['note'],
                    );
                }

                FilamentNotification::make()
                    ->title('Tiket ditandai selesai')
                    ->success()
                    ->send();
            });
    }

    public static function tolakAction(): Action
    {
        return Action::make('tolak')
            ->label('Tolak')
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->visible(fn (Ticket $record): bool => $record->status === 'open')
            ->schema([
                Textarea::make('note')
                    ->label('Alasan Penolakan')
                    ->required()
                    ->placeholder('Misal: laporan duplikat atau lokasi tidak ditemukan.'),
            ])
            ->action(function (Ticket $record, array $data): void {
                $oldStatus = $record->status;

                DB::transaction(function () use ($record, $data, $oldStatus): void {
                    $record->update([
                        'status' => 'rejected',
                    ]);

                    TicketLog::create([
                        'ticket_id' => $record->id,
                        'user_id' => Auth::id(),
                        'status_from' => $oldStatus,
                        'status_to' => 'rejected',
                        'note' => $data['note'],
                    ]);

                    Notification::create([
                        'user_id' => $record->user_id,
                        'ticket_id' => $record->id,
                        'title' => "Tiket {$record->ticket_code} ditolak",
                        'message' => $data['note'],
                    ]);
                });

                if ($record->user) {
                    app(BrevoEmailService::class)->sendTicketNotification(
                        toEmail: $record->user->email,
                        toName: $record->user->name,
                        ticketCode: $record->ticket_code,
                        title: $record->title,
                        statusLabel: 'Ditolak',
                        note: $data['note'],
                    );
                }

                FilamentNotification::make()
                    ->title('Tiket ditolak')
                    ->warning()
                    ->send();
            });
    }
}
