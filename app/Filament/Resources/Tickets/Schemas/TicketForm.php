<?php

namespace App\Filament\Resources\Tickets\Schemas;

use App\Models\Location;
use App\Models\Technician;
use App\Models\Ticket;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Laporan Kerusakan')
                    ->description('Informasi pelapor, ruangan, kategori, dan foto bukti.')
                    ->icon(Heroicon::OutlinedTicket)
                    ->columns(2)
                    ->schema([
                        TextInput::make('ticket_code')
                            ->label('Kode Tiket')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(30)
                            ->default(fn () => sprintf('LPR-%s-%04d', now()->format('Y'), (int) (Ticket::max('id') ?? 0) + 1)),
                        Select::make('user_id')
                            ->label('Pelapor')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('location_id')
                            ->label('Lokasi / Ruangan')
                            ->options(fn (?Ticket $record): array => Location::where('is_active', true)
                                ->when($record?->location_id, fn ($q, $id) => $q->orWhere('id', $id))
                                ->orderBy('building')
                                ->orderBy('room_name')
                                ->get()
                                ->mapWithKeys(fn (Location $loc): array => [
                                    $loc->id => $loc->floor
                                        ? "{$loc->building} · {$loc->room_name} ({$loc->floor})"
                                        : "{$loc->building} · {$loc->room_name}",
                                ])
                                ->all())
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('title')
                            ->label('Judul Laporan')
                            ->required()
                            ->maxLength(180)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Detail Kerusakan')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        FileUpload::make('photo_path')
                            ->label('Foto Kerusakan')
                            ->image()
                            ->disk('public')
                            ->directory('tickets')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ]),

                Section::make('Status & Penanganan SLA')
                    ->description('Atur prioritas, teknisi bertugas, dan target penyelesaian.')
                    ->icon(Heroicon::OutlinedWrenchScrewdriver)
                    ->columns(2)
                    ->schema([
                        Select::make('priority')
                            ->label('Urgensi')
                            ->options([
                                'low' => 'Rendah',
                                'medium' => 'Sedang',
                                'high' => 'Tinggi',
                                'critical' => 'Kritis',
                            ])
                            ->required()
                            ->default('medium'),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'open' => 'Tiket Masuk',
                                'in_progress' => 'Ditangani',
                                'resolved' => 'Selesai',
                                'rejected' => 'Ditolak',
                            ])
                            ->required()
                            ->default('open'),
                        Select::make('technician_id')
                            ->label('Teknisi Bertugas')
                            ->options(fn (?Ticket $record): array => Technician::whereNotNull('user_id')
                                ->where(function ($query) use ($record): void {
                                    $query->where('is_active', true);
                                    if ($record?->technician_id) {
                                        $query->orWhere('user_id', $record->technician_id);
                                    }
                                })
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (Technician $tech): array => [
                                    $tech->user_id => "{$tech->name} — {$tech->specialty}".($tech->is_active ? '' : ' (Sedang Off)'),
                                ])
                                ->all())
                            ->searchable()
                            ->placeholder('Pilih petugas atau tim teknisi'),
                        DateTimePicker::make('due_at')
                            ->label('Batas Waktu SLA'),
                        DateTimePicker::make('resolved_at')
                            ->label('Waktu Selesai')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
