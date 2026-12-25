<?php

namespace App\Http\Controllers;

use App\Services\BackendApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(
        protected BackendApiService $api
    ) {}

    public function index(): View|RedirectResponse
    {
        $response = $this->api->get('/api/notifications');

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login');
        }

        return view('notifications.index', [
            'notifications' => $response->json('data') ?? [],
            'unreadCount' => $response->json('unread_count') ?? 0,
        ]);
    }

    public function markRead(int $id): RedirectResponse
    {
        $this->api->patch("/api/notifications/{$id}/read");

        return back()->with('status', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(): RedirectResponse
    {
        $this->api->post('/api/notifications/read-all');

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function open(int $id, ?string $code = null): RedirectResponse
    {
        $this->api->patch("/api/notifications/{$id}/read");

        if ($code) {
            return redirect()->route('tickets.show', $code);
        }

        return redirect()->route('notifications.index');
    }
}
