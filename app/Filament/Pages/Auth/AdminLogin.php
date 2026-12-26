<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Illuminate\Contracts\Support\Htmlable;

class AdminLogin extends Login
{
    protected static string $layout = 'filament.pages.auth.admin-login-layout';

    public function hasLogo(): bool
    {
        return false;
    }

    public function getHeading(): string | Htmlable
    {
        return 'Masuk ke Panel Admin';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Kelola tiket aduan, penugasan teknisi, dan target SLA Gedung Selaru FIT.';
    }
}
