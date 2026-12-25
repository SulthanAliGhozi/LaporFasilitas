<?php

namespace App\Http\Controllers;

use App\Services\BackendApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function __construct(
        protected BackendApiService $api
    ) {}

    public function index(): View
    {
        $response = $this->api->get('/api/chat');
        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);
            abort(redirect()->route('login'));
        }

        return view('chatbot', [
            'messages' => $response->json('data') ?? [],
            'suggestedTicket' => session('suggested_ticket'),
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $response = $this->api->post('/api/chat', [
            'message' => $validated['message'],
        ]);

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login')->with('error', 'Sesi login habis, silakan masuk kembali.');
        }

        if ($response->failed()) {
            return back()->withErrors(['message' => $response->json('message') ?? 'Gagal menghubungi asisten AI.']);
        }

        return redirect()
            ->route('chat.index')
            ->with('suggested_ticket', $response->json('suggested_ticket'));
    }

    public function clear(): RedirectResponse
    {
        $this->api->delete('/api/chat');
        session()->forget('suggested_ticket');

        return redirect()->route('chat.index')->with('status', 'Percakapan dibersihkan.');
    }
}
