<?php

namespace App\Providers;

use App\Services\BackendApiService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $notifications = [];
            $unreadCount = 0;

            if (session('api_token')) {
                $response = app(BackendApiService::class)->get('/api/notifications');
                if ($response->successful()) {
                    $notifications = array_slice($response->json('data') ?? [], 0, 6);
                    $unreadCount = (int) ($response->json('unread_count') ?? 0);
                }
            }

            $view->with([
                'headerNotifications' => $notifications,
                'headerUnreadCount' => $unreadCount,
            ]);
        });
    }
}
