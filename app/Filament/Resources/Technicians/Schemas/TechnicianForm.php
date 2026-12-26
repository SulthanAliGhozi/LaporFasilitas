<?php

namespace App\Filament\Resources\Technicians\Schemas;

use App\Models\Technician;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class TechnicianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Teknisi / Petugas Lapangan')
                    ->description('Teknisi aktif akan memiliki akun login role Teknisi dan muncul saat menugaskan tiket aduan.')
                    ->icon(Heroicon::OutlinedWrenchScrewdriver)
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->label('Akun Pengguna (Opsional)')
                            ->options(fn (?Technician $record): array => User::where('role', 'technician')
                                ->where(function ($query) use ($record): void {
                                    $query->whereDoesntHave('technicianProfile');
                                    if ($record?->user_id) {
                                        $query->orWhere('id', $record->user_id);
                                    }
                                })
                                ->orderBy('name')
                                ->pluck('email', 'id')
                                ->all())
                            ->unique(ignoreRecord: true)
                            ->searchable()
                            ->helperText('Kosongkan saat membuat baru agar sistem otomatis membuatkan akun login acak yang bisa diatur ulang dari menu Pengguna.')
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->label('Nama Teknisi / Tim')
                            ->placeholder('Contoh: Pak Hendra')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('specialty')
                            ->label('Bidang Keahlian')
                            ->placeholder('Contoh: AC & Ventilasi (HVAC)')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('phone')
                            ->label('No. HP / WhatsApp')
                            ->tel()
                            ->maxLength(25),
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
                    ]),
            ]);
    }
}
