<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['rabbitmq.enabled' => false]);
    }

    public function test_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJson([
                'service' => 'laporfasilitas-backend',
                'status' => 'ok',
            ]);
    }

    public function test_reporter_can_login_create_ticket_and_use_chatbot(): void
    {
        $reporter = User::create([
            'name' => 'Mahasiswa FIT',
            'email' => 'mhs@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
        ]);

        $location = Location::create([
            'code' => 'SLR-L2-D1',
            'building' => 'Gedung Selaru (FIT)',
            'floor' => 'Lantai 2',
            'room_name' => 'Lab OPERA (D1)',
        ]);

        $category = Category::create([
            'name' => 'AC & Ventilasi',
            'sla_hours' => 12,
            'default_priority' => 'medium',
        ]);

        $loginRes = $this->postJson('/api/auth/login', [
            'email' => 'mhs@laporfasilitas.test',
            'password' => 'password123',
        ])->assertOk();

        $token = $loginRes->json('token');
        $this->assertNotEmpty($token);

        $createRes = $this->withToken($token)->postJson('/api/tickets', [
            'location_id' => $location->id,
            'category_id' => $category->id,
            'title' => 'AC ruang Lab OPERA tidak dingin',
            'description' => 'AC menyala tetapi suhu ruangan tetap panas sejak pagi.',
        ])->assertCreated();

        $ticketCode = $createRes->json('data.ticket_code');
        $this->assertStringStartsWith('LPR-', $ticketCode);

        $this->withToken($token)->postJson('/api/chat', [
            'message' => 'AC di Lab OPERA bocor menetes',
        ])
            ->assertOk()
            ->assertJsonStructure([
                'reply' => ['id', 'sender', 'message'],
                'suggested_ticket' => ['category_id', 'category_name', 'title'],
            ]);
    }

    public function test_assigned_technician_can_update_ticket_progress(): void
    {
        $reporter = User::create([
            'name' => 'Pelapor FIT',
            'email' => 'pelapor@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
        ]);

        $tech = User::create([
            'name' => 'Pak Hendra',
            'email' => 'hendra@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'technician',
        ]);

        $location = Location::create([
            'code' => 'SLR-L2-D1',
            'building' => 'Gedung Selaru (FIT)',
            'floor' => 'Lantai 2',
            'room_name' => 'Lab OPERA (D1)',
        ]);

        $category = Category::create([
            'name' => 'AC & Ventilasi',
            'sla_hours' => 12,
            'default_priority' => 'medium',
        ]);

        $ticket = Ticket::create([
            'ticket_code' => 'LPR-2026-0099',
            'user_id' => $reporter->id,
            'location_id' => $location->id,
            'category_id' => $category->id,
            'title' => 'AC menetes',
            'description' => 'Pipa pembuangan tersumbat.',
            'priority' => 'medium',
            'status' => 'in_progress',
            'technician_id' => $tech->id,
            'technician_name' => 'Pak Hendra (AC & Ventilasi)',
            'due_at' => now()->addHours(12),
        ]);

        $this->actingAs($tech, 'sanctum')
            ->postJson("/api/tickets/{$ticket->ticket_code}/progress", [
                'status' => 'resolved',
                'note' => 'Saluran pembuangan sudah dibersihkan dan diuji normal.',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'resolved');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'resolved',
        ]);
    }
}
