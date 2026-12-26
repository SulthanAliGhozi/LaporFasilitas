<?php

namespace App\Filament\Resources\Tickets\Schemas;

use App\Models\Ticket;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class TicketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan Status & SLA')
                    ->icon(Heroicon::OutlinedTicket)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('ticket_code')
                            ->label('Kode Tiket')
                            ->badge()
                            ->color('primary')
                            ->copyable(),
                        TextEntry::make('status')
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
                        TextEntry::make('priority')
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
                        TextEntry::make('due_at')
                            ->label('Batas Waktu SLA')
                            ->dateTime('d M Y, H:i')
                            ->color(fn (Ticket $record): string => (
                                in_array($record->status, ['open', 'in_progress'], true)
                                && $record->due_at?->isPast()
                            ) ? 'danger' : 'gray'),
                    ]),

                Section::make('Detail Laporan & Lokasi')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Pelapor'),
                        TextEntry::make('category.name')
                            ->label('Kategori Kerusakan')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('location.building')
                            ->label('Gedung'),
                        TextEntry::make('location.room_name')
                            ->label('Ruangan')
                            ->formatStateUsing(fn ($state, Ticket $record): string => filled($record->location?->floor)
                                ? "{$state} ({$record->location->floor})"
                                : (string) $state),
                        TextEntry::make('title')
                            ->label('Judul Keluhan')
                            ->weight('bold')
                            ->columnSpanFull(),
                        TextEntry::make('description')
                            ->label('Deskripsi Kerusakan')
                            ->columnSpanFull(),
                        ImageEntry::make('photo_path')
                            ->label('Foto Bukti Kerusakan')
                            ->disk('public')
                            ->imageHeight(240)
                            ->placeholder('Tidak ada foto yang dilampirkan.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Informasi Penanganan')
                    ->icon(Heroicon::OutlinedWrenchScrewdriver)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('technician_name')
                            ->label('Petugas / Teknisi')
                            ->placeholder('Belum ditugaskan'),
                        TextEntry::make('created_at')
                            ->label('Waktu Dilaporkan')
                            ->dateTime('d M Y, H:i'),
                        TextEntry::make('resolved_at')
                            ->label('Waktu Selesai')
                            ->dateTime('d M Y, H:i')
                            ->placeholder('Belum selesai'),
                    ]),

                Section::make('Riwayat Penanganan & Bukti Perbaikan')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->schema([
                        RepeatableEntry::make('logs')
                            ->label('')
                            ->columns(3)
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Oleh')
                                    ->weight('bold')
                                    ->placeholder('Sistem'),
                                TextEntry::make('status_to')
                                    ->label('Status')
                                    ->badge()
                                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                                        'open' => 'Tiket Masuk',
                                        'in_progress' => 'Ditangani',
                                        'resolved' => 'Selesai',
                                        'rejected' => 'Ditolak',
                                        default => $state ?? '-',
                                    })
                                    ->color(fn (?string $state): string => match ($state) {
                                        'open' => 'warning',
                                        'in_progress' => 'info',
                                        'resolved' => 'success',
                                        'rejected' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('created_at')
                                    ->label('Waktu')
                                    ->dateTime('d M Y, H:i'),
                                TextEntry::make('note')
                                    ->label('Catatan')
                                    ->columnSpanFull(),
                                ImageEntry::make('evidence_path')
                                    ->label('Foto Bukti Penanganan')
                                    ->disk('public')
                                    ->imageHeight(180)
                                    ->visible(fn ($state): bool => filled($state))
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
