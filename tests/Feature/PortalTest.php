<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortalTest extends TestCase
{
    public function test_login_page_is_accessible(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_dashboard_returns_502_when_backend_api_is_unreachable(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection refused');
        });

        $this->withSession([
            'api_token' => 'dummy-token',
            'api_user' => [
                'id' => 1,
                'name' => 'Sulthan Ali Ghozi',
                'email' => 'ghozi@laporfasilitas.test',
                'role' => 'reporter',
            ],
        ])->get('/dashboard')->assertStatus(502);
    }

    public function test_dashboard_renders_with_mocked_backend_api(): void
    {
        Http::fake([
            '*/api/dashboard/summary' => Http::response([
                'stats' => [
                    'total' => 2,
                    'open' => 1,
                    'in_progress' => 1,
                    'resolved' => 0,
                    'rejected' => 0,
                    'overdue' => 0,
                    'resolved_rate' => 0,
                ],
                'by_category' => [],
                'recent_tickets' => [],
            ], 200),
            '*/api/notifications' => Http::response([
                'unread_count' => 0,
                'data' => [],
            ], 200),
        ]);

        $this->withSession([
            'api_token' => 'dummy-token',
            'api_user' => [
                'id' => 1,
                'name' => 'Sulthan Ali Ghozi',
                'email' => 'ghozi@laporfasilitas.test',
                'role' => 'reporter',
            ],
        ])->get('/dashboard')->assertOk();
    }
}
