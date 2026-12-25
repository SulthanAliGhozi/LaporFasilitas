<?php

namespace App\Filament\Resources\Tickets\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LogsRelationManager extends RelationManager
{
    protected static string $relationship = 'logs';

    protected static ?string $title = 'Riwayat Penanganan';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('status_to')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Petugas / Pelapor'),
                TextColumn::make('status_to')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open' => 'Tiket Masuk',
                        'in_progress' => 'Ditangani',
                        'resolved' => 'Selesai',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),
                TextColumn::make('note')
                    ->label('Catatan')
                    ->wrap(),
                ImageColumn::make('evidence_path')
                    ->label('Bukti Perbaikan')
                    ->disk('public'),
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i'),
            ]);
    }
}
