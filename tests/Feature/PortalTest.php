<?php

namespace Tests\Feature;

use App\Models\Technician;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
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

    public function test_login_rejects_technician_and_revokes_minted_token(): void
    {
        Http::fake([
            '*/api/auth/login' => Http::response([
                'token' => 'tech-token-123',
                'user' => [
                    'id' => 2,
                    'name' => 'Pak Hendra',
                    'email' => 'pak.hendra@laporfasilitas.test',
                    'role' => 'technician',
                ],
            ], 200),
            '*/api/auth/logout' => Http::response(['message' => 'ok'], 200),
        ]);

        $this->post('/login', [
            'email' => 'pak.hendra@laporfasilitas.test',
            'password' => 'password123',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('api_token');

        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/api/auth/logout'));
    }

    public function test_technician_availability_and_model_events_work_without_duplicates(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        $this->artisan('migrate', [
            '--path' => base_path('backend/database/migrations'),
            '--realpath' => true,
            '--force' => true,
        ]);

        $tech = Technician::create([
            'name' => 'Pak Budi QA',
            'specialty' => 'Kelistrikan',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        $this->assertNotNull($tech->user_id);
        $this->assertSame(1, Technician::where('user_id', $tech->user_id)->count());

        $techUser = User::findOrFail($tech->user_id);
        $this->actingAs($techUser)
            ->postJson('/teknisi/availability')
            ->assertOk()
            ->assertJson(['is_active' => false]);

        $this->assertFalse($tech->fresh()->is_active);

        $reporter = User::create([
            'name' => 'Pelapor QA',
            'email' => 'pelapor.qa@laporfasilitas.test',
            'password' => 'password123',
            'role' => 'reporter',
        ]);

        $this->actingAs($reporter)
            ->postJson('/teknisi/availability')
            ->assertForbidden();

        // Demoting a technician deactivates their technician profile.
        $techUser->update(['role' => 'reporter']);
        $this->assertFalse($tech->fresh()->is_active);
    }
}
