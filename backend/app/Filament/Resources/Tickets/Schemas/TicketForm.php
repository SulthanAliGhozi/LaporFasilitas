<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ticket_code')
                    ->label('Kode Tiket')
                    ->required()
                    ->maxLength(30)
                    ->default(fn () => sprintf('LPR-%s-%04d', now()->format('Y'), (int) (\App\Models\Ticket::max('id') ?? 0) + 1)),
                Select::make('user_id')
                    ->label('Pelapor')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('location_id')
                    ->label('Lokasi / Ruangan')
                    ->relationship('location', 'room_name')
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
                    ->maxSize(2048),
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
                TextInput::make('technician_name')
                    ->label('Teknisi Bertugas')
                    ->maxLength(120),
                DateTimePicker::make('due_at')
                    ->label('Batas Waktu SLA'),
                DateTimePicker::make('resolved_at')
                    ->label('Waktu Selesai'),
            ]);
    }
}
