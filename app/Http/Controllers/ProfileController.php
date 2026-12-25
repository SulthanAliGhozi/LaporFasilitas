<?php

namespace App\Http\Controllers;

use App\Services\BackendApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        protected BackendApiService $api
    ) {}

    public function edit(): View|RedirectResponse
    {
        $response = $this->api->get('/api/auth/me');

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login')->with('error', 'Sesi habis, silakan masuk lagi.');
        }

        $user = $response->json('user') ?? session('api_user', []);
        session(['api_user' => $user]);

        return view('profile', [
            'user' => $user,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:25'],
            'unit_name' => ['nullable', 'string', 'max:120'],
        ]);

        $response = $this->api->put('/api/auth/profile', $validated);

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login')->with('error', 'Sesi habis, silakan masuk lagi.');
        }

        if ($response->failed()) {
            return back()->withInput()->withErrors($response->json('errors') ?? ['name' => ['Gagal memperbarui profil.']]);
        }

        session(['api_user' => $response->json('user')]);

        return back()->with('status', 'Profil kamu berhasil diperbarui.');
    }
}
