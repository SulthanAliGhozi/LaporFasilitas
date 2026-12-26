<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\EditProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AdminProfile extends EditProfile
{
    public static function isSimple(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        $isTechPanel = filament()->getCurrentPanel()?->getId() === 'teknisi';

        return $schema
            ->components([
                Section::make($isTechPanel ? 'Profil Teknisi' : 'Profil Pengelola')
                    ->description($isTechPanel
                        ? 'Perbarui foto profil, identitas, dan kata sandi akun teknisi.'
                        : 'Perbarui foto profil, identitas, dan kata sandi akun admin.')
                    ->icon(Heroicon::OutlinedUserCircle)
                    ->columns(2)
                    ->schema([
                        FileUpload::make('avatar_path')
                            ->label('Foto Profil')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('avatars')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        TextInput::make('phone')
                            ->label('No. Telepon / WhatsApp')
                            ->tel()
                            ->maxLength(25),
                        TextInput::make('unit_name')
                            ->label($isTechPanel ? 'Divisi / Keahlian' : 'Unit / Bagian')
                            ->disabled($isTechPanel)
                            ->dehydrated(! $isTechPanel)
                            ->helperText($isTechPanel ? 'Divisi teknisi diatur oleh admin melalui menu Teknisi.' : null)
                            ->maxLength(120),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        $this->getCurrentPasswordFormComponent(),
                    ]),
            ]);
    }
}
