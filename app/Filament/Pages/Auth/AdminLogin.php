<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Illuminate\Contracts\Support\Htmlable;

class AdminLogin extends Login
{
    protected static string $layout = 'filament-panels::components.layout.base';

    protected string $view = 'filament.pages.auth.split-login';

    public function hasLogo(): bool
    {
        return false;
    }

    public function getHeading(): string|Htmlable
    {
        return 'Masuk ke Panel Admin';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Kelola tiket aduan, penugasan teknisi, dan target SLA Gedung Selaru FIT.';
    }

    public function getPanelBadge(): string
    {
        return 'Panel Pengelola FIT';
    }

    public function getPanelSubtitle(): string
    {
        return 'Kelola tiket kerusakan fasilitas Gedung Selaru, penugasan teknisi, serta pantau target SLA secara terpusat.';
    }
}
