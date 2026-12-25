<?php

namespace App\Filament\Resources\Locations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required(),
                TextInput::make('building')
                    ->required(),
                TextInput::make('floor')
                    ->required(),
                TextInput::make('room_name')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
