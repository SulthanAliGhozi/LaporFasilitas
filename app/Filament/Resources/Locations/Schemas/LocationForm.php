<?php

namespace App\Filament\Resources\Locations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Lokasi & Ruangan')
                    ->description('Informasi gedung, lantai, dan nama ruangan yang dapat dilaporkan.')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Ruangan')
                            ->placeholder('Contoh: SLR-L2-D1')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(30),
                        TextInput::make('building')
                            ->label('Nama Gedung')
                            ->placeholder('Contoh: Gedung Selaru (FIT)')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('floor')
                            ->label('Lantai')
                            ->placeholder('Contoh: Lantai 2')
                            ->required()
                            ->maxLength(30),
                        TextInput::make('room_name')
                            ->label('Nama Ruangan')
                            ->placeholder('Contoh: Lab OPERA (D1)')
                            ->required()
                            ->maxLength(120),
                        Toggle::make('is_active')
                            ->label('Ruangan Aktif (Tampil di Form Pelapor)')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
