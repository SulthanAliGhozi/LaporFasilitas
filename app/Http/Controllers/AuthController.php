<?php

namespace App\Http\Controllers;

use App\Services\BackendApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected BackendApiService $api
    ) {}

    public function showLogin(): View|RedirectResponse
    {
        if (session('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $response = $this->api->post('/api/auth/login', $credentials);

        if ($response->failed()) {
            $message = $response->json('message') ?? 'Gagal masuk, periksa email dan kata sandi.';

            return back()->withInput($request->only('email'))->withErrors(['email' => $message]);
        }

        session([
            'api_token' => $response->json('token'),
            'api_user' => $response->json('user'),
        ]);

        return redirect()->route('dashboard');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (session('api_token')) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $payload = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:25'],
            'unit_name' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $response = $this->api->post('/api/auth/register', $payload);

        if ($response->failed()) {
            $errors = $response->json('errors') ?? ['email' => [$response->json('message') ?? 'Registrasi gagal.']];

            return back()->withInput($request->except('password', 'password_confirmation'))->withErrors($errors);
        }

        session([
            'api_token' => $response->json('token'),
            'api_user' => $response->json('user'),
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (session('api_token')) {
            $this->api->post('/api/auth/logout');
        }

        $request->session()->forget(['api_token', 'api_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Kamu sudah keluar dari akun.');
    }
}
