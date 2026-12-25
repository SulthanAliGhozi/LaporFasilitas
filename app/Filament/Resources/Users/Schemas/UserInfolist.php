<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan Akun')
                    ->icon(Heroicon::OutlinedUserCircle)
                    ->columns(4)
                    ->schema([
                        ImageEntry::make('avatar_path')
                            ->label('Foto')
                            ->disk('public')
                            ->circular()
                            ->imageSize(72)
                            ->defaultImageUrl(fn (User $record): string => 'https://ui-avatars.com/api/?name=' . urlencode((string) $record->name) . '&background=b6252a&color=ffffff&size=200'),
                        TextEntry::make('name')
                            ->label('Nama Lengkap')
                            ->weight('bold'),
                        TextEntry::make('email')
                            ->label('Email')
                            ->copyable(),
                        TextEntry::make('role')
                            ->label('Peran')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'admin' => 'Admin Pengelola',
                                'technician' => 'Teknisi',
                                default => 'Pelapor',
                            })
                            ->color(fn (string $state): string => match ($state) {
                                'admin' => 'danger',
                                'technician' => 'warning',
                                default => 'info',
                            }),
                    ]),

                Section::make('Kontak & Aktivitas')
                    ->icon(Heroicon::OutlinedIdentification)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('unit_name')
                            ->label('Prodi / Unit')
                            ->placeholder('-'),
                        TextEntry::make('phone')
                            ->label('No. Telepon / WhatsApp')
                            ->placeholder('-'),
                        TextEntry::make('tickets_count')
                            ->label(fn (User $record): string => $record->role === 'technician' ? 'Total Tugas Ditangani' : 'Total Laporan Dikirim')
                            ->state(fn (User $record): string => $record->role === 'technician'
                                ? $record->assignedTickets()->count() . ' tugas'
                                : $record->tickets()->count() . ' laporan')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('created_at')
                            ->label('Terdaftar Sejak')
                            ->dateTime('d M Y, H:i'),
                    ]),
            ]);
    }
}
