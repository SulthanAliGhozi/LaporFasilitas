<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\TechnicianPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    TechnicianPanelProvider::class,
];
