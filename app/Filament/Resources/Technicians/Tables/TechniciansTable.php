<?php

namespace App\Filament\Resources\Technicians\Tables;

use App\Models\Technician;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TechniciansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Teknisi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Technician $record): string => $record->user?->email ?? '-'),
                TextColumn::make('specialty')
                    ->label('Bidang Keahlian')
                    ->badge()
                    ->color('info')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('No. Telepon')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('workload')
                    ->label('Tugas')
                    ->state(fn (Technician $record): string => ($record->user?->assignedTickets()->count() ?? 0) . ' tiket')
                    ->badge()
                    ->color('gray'),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
