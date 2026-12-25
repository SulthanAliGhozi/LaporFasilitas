<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Ticket;
use Filament\Pages\Dashboard as BaseDashboard;

class AdminDashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.admin-dashboard';

    protected static ?string $title = 'Dashboard';

    public function getHeading(): string
    {
        return '';
    }

    public function getWidgets(): array
    {
        return [];
    }

    protected function getViewData(): array
    {
        $total = Ticket::count();
        $open = Ticket::where('status', 'open')->count();
        $inProgress = Ticket::where('status', 'in_progress')->count();
        $resolved = Ticket::where('status', 'resolved')->count();
        $overdue = Ticket::whereIn('status', ['open', 'in_progress'])
            ->whereNotNull('due_at')
            ->where('due_at', '<', now())
            ->count();

        $resolvedRate = $total > 0 ? (int) round(($resolved / $total) * 100) : 0;

        $recentTickets = Ticket::with(['location', 'category', 'user'])
            ->latest()
            ->limit(6)
            ->get();

        $byCategory = Category::withCount('tickets')
            ->orderBy('name')
            ->get();

        return [
            'stats' => [
                'total' => $total,
                'open' => $open,
                'in_progress' => $inProgress,
                'resolved' => $resolved,
                'overdue' => $overdue,
                'resolved_rate' => $resolvedRate,
            ],
            'recentTickets' => $recentTickets,
            'byCategory' => $byCategory,
        ];
    }
}
