<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Illuminate\Contracts\Support\Htmlable;

class AdminLogin extends Login
{
    public function getHeading(): string | Htmlable
    {
        return 'Masuk ke Panel Admin';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Kelola tiket aduan, penugasan teknisi, dan target SLA Gedung Selaru FIT.';
    }
}
