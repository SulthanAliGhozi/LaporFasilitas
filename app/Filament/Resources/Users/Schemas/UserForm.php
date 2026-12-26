<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas & Hak Akses Pengguna')
                    ->description('Atur data akun dan peran pengguna di sistem.')
                    ->icon(Heroicon::OutlinedUsers)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Kata Sandi')
                            ->password()
                            ->revealable()
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->minLength(8),
                        Select::make('role')
                            ->label('Peran')
                            ->options([
                                'admin' => 'Admin Pengelola',
                                'technician' => 'Teknisi',
                                'reporter' => 'Pelapor',
                            ])
                            ->required()
                            ->disabled(fn (?User $record): bool => $record !== null && $record->id === Auth::id())
                            ->dehydrated(fn (?User $record): bool => $record === null || $record->id !== Auth::id())
                            ->helperText(fn (?User $record): ?string => ($record !== null && $record->id === Auth::id())
                                ? 'Peran akun yang sedang dipakai tidak dapat diubah sendiri.'
                                : null)
                            ->default('reporter'),
                        TextInput::make('phone')
                            ->label('No. Telepon / WhatsApp')
                            ->tel()
                            ->maxLength(25),
                        TextInput::make('unit_name')
                            ->label('Prodi / Unit')
                            ->maxLength(120),
                        FileUpload::make('avatar_path')
                            ->label('Foto Profil')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('avatars')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
