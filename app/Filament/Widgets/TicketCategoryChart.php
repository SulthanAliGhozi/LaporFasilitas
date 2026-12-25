<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class TicketCategoryChart extends ApexChartWidget
{
    protected static ?string $chartId = 'ticketCategoryChart';

    protected static ?string $heading = 'Laporan per Kategori';

    protected static ?int $sort = 2;

    protected function getOptions(): array
    {
        $categories = Category::withCount('tickets')->orderBy('name')->get();

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 280,
                'toolbar' => ['show' => false],
            ],
            'series' => [
                [
                    'name' => 'Jumlah Tiket',
                    'data' => $categories->pluck('tickets_count')->toArray(),
                ],
            ],
            'xaxis' => [
                'categories' => $categories->pluck('name')->toArray(),
            ],
            'colors' => ['#b6252a'],
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 6,
                    'columnWidth' => '45%',
                ],
            ],
            'dataLabels' => [
                'enabled' => false,
            ],
        ];
    }
}
