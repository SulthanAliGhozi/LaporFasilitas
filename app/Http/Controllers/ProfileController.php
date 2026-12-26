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
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? '',
            'unit_name' => $validated['unit_name'] ?? '',
        ];

        if (! empty($validated['password'])) {
            $payload['current_password'] = $validated['current_password'] ?? '';
            $payload['password'] = $validated['password'];
            $payload['password_confirmation'] = $request->input('password_confirmation', '');
        }

        $response = $this->api->postWithFile(
            '/api/auth/profile',
            $payload,
            'avatar',
            $request->file('avatar')
        );

        if ($response->status() === 401) {
            session()->forget(['api_token', 'api_user']);

            return redirect()->route('login')->with('error', 'Sesi habis, silakan masuk lagi.');
        }

        if ($response->failed()) {
            return back()
                ->withInput($request->except(['avatar', 'current_password', 'password', 'password_confirmation']))
                ->withErrors($response->json('errors') ?? ['name' => [$response->json('message') ?? 'Gagal memperbarui profil.']]);
        }

        session(['api_user' => $response->json('user')]);

        return back()->with('status', 'Profil kamu berhasil diperbarui.');
    }
}
