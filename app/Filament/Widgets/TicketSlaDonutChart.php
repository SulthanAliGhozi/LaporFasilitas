<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class TicketSlaDonutChart extends ApexChartWidget
{
    protected static ?string $chartId = 'ticketSlaDonutChart';

    protected static ?string $heading = 'Distribusi Status Tiket';

    protected static ?int $sort = 3;

    protected function getOptions(): array
    {
        $open = Ticket::where('status', 'open')->count();
        $inProgress = Ticket::where('status', 'in_progress')->count();
        $resolved = Ticket::where('status', 'resolved')->count();
        $rejected = Ticket::where('status', 'rejected')->count();

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 280,
            ],
            'series' => [$open, $inProgress, $resolved, $rejected],
            'labels' => ['Tiket Masuk', 'Ditangani', 'Selesai', 'Ditolak'],
            'colors' => ['#f59e0b', '#0ea5e9', '#10b981', '#ed1e28'],
            'legend' => [
                'position' => 'bottom',
            ],
        ];
    }
}
