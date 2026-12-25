<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TicketStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $total = Ticket::count();
        $open = Ticket::where('status', 'open')->count();
        $inProgress = Ticket::where('status', 'in_progress')->count();
        $overdue = Ticket::whereIn('status', ['open', 'in_progress'])
            ->whereNotNull('due_at')
            ->where('due_at', '<', now())
            ->count();
        $resolved = Ticket::where('status', 'resolved')->count();

        return [
            Stat::make('Total Tiket', $total)
                ->description('Seluruh laporan masuk')
                ->color('primary'),
            Stat::make('Tiket Masuk', $open)
                ->description("{$inProgress} sedang ditangani")
                ->color('warning'),
            Stat::make('Lewat Batas SLA', $overdue)
                ->description('Perlu segera ditindaklanjuti')
                ->color($overdue > 0 ? 'danger' : 'success'),
            Stat::make('Selesai Diperbaiki', $resolved)
                ->description($total > 0 ? round(($resolved / $total) * 100) . '% tingkat selesai' : '0% tingkat selesai')
                ->color('success'),
        ];
    }
}
