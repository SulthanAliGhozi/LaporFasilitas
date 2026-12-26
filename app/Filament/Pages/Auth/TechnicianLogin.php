<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login;
use Illuminate\Contracts\Support\Htmlable;

class TechnicianLogin extends Login
{
    protected static string $layout = 'filament-panels::components.layout.base';

    protected string $view = 'filament.pages.auth.split-login';

    public function hasLogo(): bool
    {
        return false;
    }

    public function getHeading(): string|Htmlable
    {
        return 'Masuk ke Panel Teknisi';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Lihat tugas perbaikan yang ditugaskan, perbarui progres, dan unggah foto bukti selesai.';
    }

    public function getPanelBadge(): string
    {
        return 'Panel Teknisi FIT';
    }

    public function getPanelSubtitle(): string
    {
        return 'Tangani tiket kerusakan Gedung Selaru sesuai bidang keahlian dan laporkan hasil perbaikannya.';
    }
}
