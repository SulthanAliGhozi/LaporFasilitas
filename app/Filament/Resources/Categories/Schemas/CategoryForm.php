<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengaturan Kategori & SLA')
                    ->description('Tentukan jenis kerusakan beserta target waktu penyelesaian (SLA).')
                    ->icon(Heroicon::OutlinedTag)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->placeholder('Contoh: Kelistrikan')
                            ->required()
                            ->maxLength(120)
                            ->columnSpanFull(),
                        TextInput::make('sla_hours')
                            ->label('Target SLA')
                            ->suffix('Jam')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(24),
                        Select::make('default_priority')
                            ->label('Prioritas Bawaan')
                            ->options([
                                'low' => 'Rendah',
                                'medium' => 'Sedang',
                                'high' => 'Tinggi',
                                'critical' => 'Kritis',
                            ])
                            ->required()
                            ->default('medium'),
                    ]),
            ]);
    }
}
