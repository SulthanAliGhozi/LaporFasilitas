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
        $response = $this->api->patch("/api/notifications/{$id}/read");

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login')->with('error', 'Sesi login sudah habis, silakan masuk lagi.');
        }

        if ($response->failed()) {
            return back()->with('error', $response->json('message') ?? 'Gagal menandai notifikasi.');
        }

        return back()->with('status', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(): RedirectResponse
    {
        $response = $this->api->post('/api/notifications/read-all');

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login')->with('error', 'Sesi login sudah habis, silakan masuk lagi.');
        }

        if ($response->failed()) {
            return back()->with('error', $response->json('message') ?? 'Gagal memperbarui notifikasi.');
        }

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function open(int $id, ?string $code = null): RedirectResponse
    {
        $response = $this->api->patch("/api/notifications/{$id}/read");

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login')->with('error', 'Sesi login sudah habis, silakan masuk lagi.');
        }

        if ($code) {
            return redirect()->route('tickets.show', $code);
        }

        return redirect()->route('notifications.index');
    }
}
