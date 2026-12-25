<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Kategori')
                    ->required()
                    ->maxLength(120),
                TextInput::make('sla_hours')
                    ->label('Target SLA (Jam)')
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
            ]);
    }
}
