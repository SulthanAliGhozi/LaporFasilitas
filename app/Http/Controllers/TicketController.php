<?php

namespace App\Http\Controllers;

use App\Services\BackendApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        protected BackendApiService $api
    ) {}

    public function dashboard(): View
    {
        $response = $this->api->get('/api/dashboard/summary');
        if ($response->status() === 401) {
            return $this->handleUnauthorized();
        }

        $payload = $response->json() ?? [];

        return view('dashboard', [
            'stats' => $payload['stats'] ?? [],
            'byCategory' => $payload['by_category'] ?? [],
            'recentTickets' => $payload['recent_tickets'] ?? [],
        ]);
    }

    public function index(Request $request): View
    {
        $query = array_filter([
            'status' => $request->query('status'),
            'category_id' => $request->query('category_id'),
            'search' => $request->query('search'),
        ]);

        $ticketsResponse = $this->api->get('/api/tickets', $query);
        if ($ticketsResponse->status() === 401) {
            return $this->handleUnauthorized();
        }

        $categoriesResponse = $this->api->get('/api/categories');

        return view('tickets.index', [
            'tickets' => $ticketsResponse->json('data') ?? [],
            'categories' => $categoriesResponse->json('data') ?? [],
        ]);
    }

    public function create(Request $request): View
    {
        $locationsResponse = $this->api->get('/api/locations');
        if ($locationsResponse->status() === 401) {
            return $this->handleUnauthorized();
        }

        $categoriesResponse = $this->api->get('/api/categories');

        return view('tickets.create', [
            'locations' => $locationsResponse->json('data') ?? [],
            'categories' => $categoriesResponse->json('data') ?? [],
            'selectedCategoryId' => $request->query('category_id'),
            'selectedLocationId' => $request->query('location_id'),
            'prefillTitle' => $request->query('title'),
            'prefillDescription' => $request->query('description'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'integer'],
            'category_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:10'],
            'priority' => ['nullable', 'in:low,medium,high,critical'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $payload = [
            'location_id' => $validated['location_id'],
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'] ?? '',
        ];

        $response = $this->api->postWithFile(
            '/api/tickets',
            $payload,
            'photo',
            $request->file('photo')
        );

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login')->with('error', 'Sesi berakhir, silakan masuk kembali.');
        }

        if ($response->failed()) {
            $errors = $response->json('errors') ?? ['title' => [$response->json('message') ?? 'Gagal mengirim laporan.']];

            return back()->withInput($request->except('photo'))->withErrors($errors);
        }

        $code = $response->json('data.ticket_code');

        if (! $code) {
            return redirect()
                ->route('tickets.index')
                ->with('status', 'Laporan berhasil dikirim.');
        }

        return redirect()
            ->route('tickets.show', $code)
            ->with('status', "Laporan {$code} berhasil dikirim.");
    }

    public function show(string $ticketCode): View
    {
        $response = $this->api->get('/api/tickets/'.rawurlencode($ticketCode));

        if ($response->status() === 401) {
            return $this->handleUnauthorized();
        }

        if ($response->status() === 403) {
            abort(403, 'Kamu tidak punya akses untuk melihat tiket ini.');
        }

        if ($response->status() === 404) {
            abort(404, 'Tiket tidak ditemukan.');
        }

        return view('tickets.show', [
            'ticket' => $response->json('data') ?? [],
        ]);
    }

    public function updateProgress(Request $request, string $ticketCode): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:in_progress,resolved'],
            'note' => ['required', 'string', 'min:5'],
            'evidence' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $response = $this->api->postWithFile(
            '/api/tickets/'.rawurlencode($ticketCode).'/progress',
            [
                'status' => $validated['status'],
                'note' => $validated['note'],
            ],
            'evidence',
            $request->file('evidence')
        );

        if ($response->status() === 401) {
            return $this->handleUnauthorized();
        }

        if ($response->failed()) {
            $errors = $response->json('errors') ?? ['note' => [$response->json('message') ?? 'Gagal menyimpan laporan penanganan.']];

            return back()->withInput($request->except('evidence'))->withErrors($errors);
        }

        return redirect()
            ->route('tickets.show', $ticketCode)
            ->with('status', $response->json('message') ?? 'Laporan penanganan berhasil disimpan.');
    }

    public function addComment(Request $request, string $ticketCode): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $response = $this->api->post('/api/tickets/'.rawurlencode($ticketCode).'/comment', [
            'note' => $validated['note'],
        ]);

        if ($response->status() === 401) {
            return $this->handleUnauthorized();
        }

        if ($response->failed()) {
            $errors = $response->json('errors') ?? ['note' => [$response->json('message') ?? 'Gagal menambahkan catatan.']];

            return back()->withInput()->withErrors($errors);
        }

        return redirect()
            ->route('tickets.show', $ticketCode)
            ->with('status', 'Catatan tindak lanjut berhasil dikirim.');
    }

    protected function handleUnauthorized(): never
    {
        session()->forget(['api_token', 'api_user']);
        abort(redirect()->route('login')->with('error', 'Sesi login sudah habis, silakan masuk lagi.'));
    }
}
