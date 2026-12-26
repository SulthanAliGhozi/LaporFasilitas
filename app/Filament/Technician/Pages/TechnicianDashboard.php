<?php

namespace App\Filament\Technician\Pages;

use App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource;
use App\Models\Category;
use App\Models\Ticket;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

class TechnicianDashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $title = 'Dashboard Teknisi';

    protected static ?int $navigationSort = -2;

    protected string $view = 'filament.pages.technician-dashboard';

    public function getHeading(): string|Htmlable
    {
        return '';
    }

    public function getViewData(): array
    {
        $techId = Auth::id();
        $base = Ticket::where('technician_id', $techId);

        $total = (clone $base)->count();
        $open = (clone $base)->where('status', 'open')->count();
        $inProgress = (clone $base)->where('status', 'in_progress')->count();
        $resolved = (clone $base)->where('status', 'resolved')->count();
        $overdue = (clone $base)
            ->whereIn('status', ['open', 'in_progress'])
            ->whereNotNull('due_at')
            ->where('due_at', '<', now())
            ->count();

        $resolvedRate = $total > 0 ? (int) round(($resolved / $total) * 100) : 0;

        $onTimeResolved = (clone $base)
            ->where('status', 'resolved')
            ->where(function ($q) {
                $q->whereNull('due_at')->orWhereColumn('resolved_at', '<=', 'due_at');
            })
            ->count();
        $slaRate = $resolved > 0 ? (int) round(($onTimeResolved / $resolved) * 100) : 100;

        $user = Auth::user();
        $specialty = strtolower((string) ($user->technicianProfile?->specialty ?? $user->unit_name ?? ''));

        $byCategory = Category::withCount([
            'tickets' => fn ($q) => $q->where('technician_id', $techId),
        ])
            ->orderBy('name')
            ->get()
            ->filter(function (Category $cat) use ($specialty): bool {
                if ($cat->tickets_count > 0) {
                    return true;
                }

                $catLower = strtolower($cat->name);
                if (str_contains($specialty, 'sipil') && str_contains($catLower, 'furnitur')) {
                    return true;
                }

                foreach (explode(' ', $catLower) as $word) {
                    $clean = trim($word, '& ');
                    if (strlen($clean) >= 2 && str_contains($specialty, $clean)) {
                        return true;
                    }
                }

                return false;
            })
            ->values();

        $activeTickets = (clone $base)
            ->with(['location', 'category', 'user'])
            ->whereIn('status', ['open', 'in_progress'])
            ->orderByRaw('CASE WHEN due_at IS NOT NULL AND due_at < ? THEN 0 ELSE 1 END', [now()])
            ->orderByRaw("CASE priority WHEN 'critical' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->orderBy('due_at')
            ->limit(6)
            ->get();

        $recentResolved = (clone $base)
            ->with(['location', 'category'])
            ->where('status', 'resolved')
            ->latest('resolved_at')
            ->limit(5)
            ->get();

        return [
            'user' => Auth::user(),
            'total' => $total,
            'open' => $open,
            'inProgress' => $inProgress,
            'resolved' => $resolved,
            'overdue' => $overdue,
            'resolvedRate' => $resolvedRate,
            'slaRate' => $slaRate,
            'byCategory' => $byCategory,
            'activeTickets' => $activeTickets,
            'recentResolved' => $recentResolved,
            'ticketsUrl' => AssignedTicketResource::getUrl('index'),
        ];
    }
}
