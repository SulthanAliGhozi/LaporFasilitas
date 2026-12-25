<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Services\BrevoEmailService;
use App\Services\RabbitMqPublisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        $isTechnician = $user->role === 'technician';

        $baseQuery = Ticket::query()->when(
            $isTechnician,
            fn ($q) => $q->where('technician_id', $user->id),
            fn ($q) => $q->where('user_id', $user->id)
        );

        $total = (clone $baseQuery)->count();
        $open = (clone $baseQuery)->where('status', 'open')->count();
        $inProgress = (clone $baseQuery)->where('status', 'in_progress')->count();
        $resolved = (clone $baseQuery)->where('status', 'resolved')->count();
        $rejected = (clone $baseQuery)->where('status', 'rejected')->count();
        $overdue = (clone $baseQuery)
            ->whereIn('status', ['open', 'in_progress'])
            ->whereNotNull('due_at')
            ->where('due_at', '<', now())
            ->count();

        $resolvedRate = $total > 0 ? (int) round(($resolved / $total) * 100) : 0;

        $byCategory = Category::withCount([
            'tickets' => fn ($q) => $isTechnician
                ? $q->where('technician_id', $user->id)
                : $q->where('user_id', $user->id),
        ])->orderBy('name')->get(['id', 'name', 'sla_hours', 'default_priority']);

        $recentTickets = (clone $baseQuery)
            ->with(['location', 'category'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Ticket $ticket) => $this->transformTicket($ticket));

        return response()->json([
            'stats' => [
                'total' => $total,
                'open' => $open,
                'in_progress' => $inProgress,
                'resolved' => $resolved,
                'rejected' => $rejected,
                'overdue' => $overdue,
                'resolved_rate' => $resolvedRate,
            ],
            'by_category' => $byCategory,
            'recent_tickets' => $recentTickets,
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Ticket::with(['location', 'category', 'user'])
            ->when(
                $user->role === 'technician',
                fn ($q) => $q->where('technician_id', $user->id),
                fn ($q) => $q->where('user_id', $user->id)
            )
            ->latest();

        if ($status = $request->query('status')) {
            if ($status === 'overdue') {
                $query->whereIn('status', ['open', 'in_progress'])
                    ->whereNotNull('due_at')
                    ->where('due_at', '<', now());
            } else {
                $query->where('status', $status);
            }
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'ilike', "%{$search}%")
                    ->orWhere('title', 'ilike', "%{$search}%");
            });
        }

        $tickets = $query->get()->map(fn (Ticket $ticket) => $this->transformTicket($ticket));

        return response()->json([
            'data' => $tickets,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:10'],
            'priority' => ['nullable', 'in:low,medium,high,critical'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('tickets', 'public');
        }

        $ticket = DB::transaction(function () use ($request, $validated, $category, $photoPath) {
            $nextNumber = (Ticket::max('id') ?? 0) + 1;
            $code = sprintf('LPR-%s-%04d', now()->format('Y'), $nextNumber);

            // Hindari bentrok kode jika ada penghapusan baris
            while (Ticket::where('ticket_code', $code)->exists()) {
                $nextNumber++;
                $code = sprintf('LPR-%s-%04d', now()->format('Y'), $nextNumber);
            }

            $created = Ticket::create([
                'ticket_code' => $code,
                'user_id' => $request->user()->id,
                'location_id' => $validated['location_id'],
                'category_id' => $category->id,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'photo_path' => $photoPath,
                'priority' => $validated['priority'] ?? $category->default_priority,
                'status' => 'open',
                'due_at' => now()->addHours($category->sla_hours),
            ]);

            TicketLog::create([
                'ticket_id' => $created->id,
                'user_id' => $request->user()->id,
                'status_from' => null,
                'status_to' => 'open',
                'note' => 'Laporan kerusakan dikirim oleh pelapor.',
            ]);

            Notification::create([
                'user_id' => $request->user()->id,
                'ticket_id' => $created->id,
                'title' => "Tiket {$created->ticket_code} berhasil dibuat",
                'message' => 'Laporan kamu sudah masuk antrean dan akan segera dicek petugas.',
            ]);

            return $created;
        });

        app(RabbitMqPublisher::class)->publish('ticket.created', [
            'ticket_code' => $ticket->ticket_code,
            'title' => $ticket->title,
            'status_label' => 'Tiket Masuk',
            'to_email' => $request->user()->email,
            'to_name' => $request->user()->name,
            'note' => 'Laporan kamu sudah tercatat di sistem dan menunggu penugasan teknisi.',
        ]);

        app(BrevoEmailService::class)->sendTicketNotification(
            toEmail: $request->user()->email,
            toName: $request->user()->name,
            ticketCode: $ticket->ticket_code,
            title: $ticket->title,
            statusLabel: 'Tiket Masuk',
            note: 'Laporan kamu sudah tercatat di sistem dan menunggu penugasan teknisi.',
        );

        $ticket->load(['location', 'category', 'logs.user']);

        return response()->json([
            'message' => 'Laporan berhasil dikirim.',
            'data' => $this->transformTicket($ticket),
        ], 201);
    }

    public function show(Request $request, string $ticketCode): JsonResponse
    {
        $ticket = Ticket::with(['location', 'category', 'user', 'logs.user'])
            ->where('ticket_code', Str::upper($ticketCode))
            ->firstOrFail();

        $user = $request->user();
        $isAssignedTech = $user->role === 'technician' && $ticket->technician_id === $user->id;

        if ($user->role !== 'admin' && $ticket->user_id !== $user->id && ! $isAssignedTech) {
            return response()->json([
                'message' => 'Kamu tidak punya akses untuk melihat tiket ini.',
            ], 403);
        }

        return response()->json([
            'data' => $this->transformTicket($ticket, includeLogs: true),
        ]);
    }

    public function updateProgress(Request $request, string $ticketCode): JsonResponse
    {
        $ticket = Ticket::with(['user', 'location', 'category'])
            ->where('ticket_code', Str::upper($ticketCode))
            ->firstOrFail();

        $user = $request->user();
        if ($user->role !== 'admin' && ! ($user->role === 'technician' && $ticket->technician_id === $user->id)) {
            return response()->json([
                'message' => 'Hanya teknisi yang ditugaskan yang dapat memperbarui progres tiket ini.',
            ], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:in_progress,resolved'],
            'note' => ['required', 'string', 'min:5'],
            'evidence' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('tickets/evidence', 'public');
        }

        $oldStatus = $ticket->status;

        DB::transaction(function () use ($ticket, $user, $validated, $evidencePath, $oldStatus) {
            $ticket->update([
                'status' => $validated['status'],
                'technician_name' => $ticket->technician_name ?: $user->name,
                'resolved_at' => $validated['status'] === 'resolved' ? now() : null,
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'status_from' => $oldStatus,
                'status_to' => $validated['status'],
                'note' => $validated['note'],
                'evidence_path' => $evidencePath,
            ]);

            $statusTitle = $validated['status'] === 'resolved'
                ? "Tiket {$ticket->ticket_code} telah selesai diperbaiki"
                : "Update penanganan tiket {$ticket->ticket_code}";

            Notification::create([
                'user_id' => $ticket->user_id,
                'ticket_id' => $ticket->id,
                'title' => $statusTitle,
                'message' => "{$user->name}: {$validated['note']}",
            ]);
        });

        if ($ticket->user) {
            $statusLabel = $validated['status'] === 'resolved' ? 'Selesai Diperbaiki' : 'Sedang Dikerjakan';

            app(RabbitMqPublisher::class)->publish('ticket.progress', [
                'ticket_code' => $ticket->ticket_code,
                'title' => $ticket->title,
                'status_label' => $statusLabel,
                'to_email' => $ticket->user->email,
                'to_name' => $ticket->user->name,
                'note' => "{$user->name}: {$validated['note']}",
            ]);

            app(BrevoEmailService::class)->sendTicketNotification(
                toEmail: $ticket->user->email,
                toName: $ticket->user->name,
                ticketCode: $ticket->ticket_code,
                title: $ticket->title,
                statusLabel: $statusLabel,
                note: "{$user->name}: {$validated['note']}",
            );
        }

        $ticket->load(['location', 'category', 'user', 'logs.user']);

        return response()->json([
            'message' => 'Laporan penanganan berhasil disimpan.',
            'data' => $this->transformTicket($ticket, includeLogs: true),
        ]);
    }

    public function addComment(Request $request, string $ticketCode): JsonResponse
    {
        $ticket = Ticket::with(['user', 'technician'])
            ->where('ticket_code', Str::upper($ticketCode))
            ->firstOrFail();

        $user = $request->user();
        $canAccess = $user->role === 'admin'
            || $ticket->user_id === $user->id
            || ($user->role === 'technician' && $ticket->technician_id === $user->id);

        if (! $canAccess) {
            return response()->json([
                'message' => 'Kamu tidak punya akses untuk memberi komentar pada tiket ini.',
            ], 403);
        }

        $validated = $request->validate([
            'note' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        TicketLog::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'status_from' => $ticket->status,
            'status_to' => $ticket->status,
            'note' => $validated['note'],
        ]);

        $recipientId = $user->id === $ticket->user_id ? $ticket->technician_id : $ticket->user_id;
        if ($recipientId) {
            Notification::create([
                'user_id' => $recipientId,
                'ticket_id' => $ticket->id,
                'title' => "Catatan baru pada {$ticket->ticket_code}",
                'message' => "{$user->name}: {$validated['note']}",
            ]);
        }

        $ticket->load(['location', 'category', 'user', 'logs.user']);

        return response()->json([
            'message' => 'Catatan berhasil ditambahkan.',
            'data' => $this->transformTicket($ticket, includeLogs: true),
        ]);
    }

    protected function transformTicket(Ticket $ticket, bool $includeLogs = false): array
    {
        $isOverdue = in_array($ticket->status, ['open', 'in_progress'], true)
            && $ticket->due_at !== null
            && $ticket->due_at->isPast();

        $data = [
            'id' => $ticket->id,
            'ticket_code' => $ticket->ticket_code,
            'title' => $ticket->title,
            'description' => $ticket->description,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'is_overdue' => $isOverdue,
            'technician_name' => $ticket->technician_name,
            'photo_url' => $ticket->photo_path ? asset('storage/' . $ticket->photo_path) : null,
            'due_at' => $ticket->due_at?->toIso8601String(),
            'due_at_human' => $ticket->due_at?->translatedFormat('d M Y, H:i'),
            'resolved_at' => $ticket->resolved_at?->toIso8601String(),
            'created_at' => $ticket->created_at?->toIso8601String(),
            'created_at_human' => $ticket->created_at?->translatedFormat('d M Y, H:i'),
            'location' => $ticket->location,
            'category' => $ticket->category,
        ];

        if ($includeLogs) {
            $data['reporter'] = $ticket->user ? [
                'name' => $ticket->user->name,
                'unit_name' => $ticket->user->unit_name,
                'phone' => $ticket->user->phone,
            ] : null;
            $data['logs'] = $ticket->logs->map(fn (TicketLog $log) => [
                'id' => $log->id,
                'status_from' => $log->status_from,
                'status_to' => $log->status_to,
                'note' => $log->note,
                'evidence_url' => $log->evidence_path ? asset('storage/' . $log->evidence_path) : null,
                'actor' => $log->user?->name ?? 'Sistem',
                'created_at_human' => $log->created_at?->translatedFormat('d M Y, H:i'),
            ])->values()->all();
        }

        return $data;
    }
}
