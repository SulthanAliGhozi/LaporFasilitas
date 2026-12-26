<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'rabbitmq.enabled' => false,
            'services.brevo.api_key' => '',
            'services.openrouter.api_key' => '',
        ]);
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

    public function test_reporter_cannot_access_other_users_ticket_or_update_progress(): void
    {
        $owner = User::create([
            'name' => 'Pemilik Tiket',
            'email' => 'owner@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
        ]);

        $other = User::create([
            'name' => 'Pengguna Lain',
            'email' => 'other@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
        ]);

        $location = Location::create([
            'code' => 'SLR-L2-D2',
            'building' => 'Gedung Selaru (FIT)',
            'floor' => 'Lantai 2',
            'room_name' => 'Ruang C1',
        ]);

        $category = Category::create([
            'name' => 'Kelistrikan',
            'sla_hours' => 4,
            'default_priority' => 'high',
        ]);

        $ticket = Ticket::create([
            'ticket_code' => 'LPR-2026-0101',
            'user_id' => $owner->id,
            'location_id' => $location->id,
            'category_id' => $category->id,
            'title' => 'Stopkontak rusak',
            'description' => 'Tidak ada arus listrik di meja belakang.',
            'priority' => 'high',
            'status' => 'open',
            'due_at' => now()->addHours(4),
        ]);

        $this->actingAs($other, 'sanctum')
            ->getJson("/api/tickets/{$ticket->ticket_code}")
            ->assertForbidden();

        $this->actingAs($other, 'sanctum')
            ->postJson("/api/tickets/{$ticket->ticket_code}/progress", [
                'status' => 'resolved',
                'note' => 'Percobaan ilegal.',
            ])
            ->assertForbidden();
    }

    public function test_resolved_ticket_blocks_invalid_transitions_and_comments(): void
    {
        $reporter = User::create([
            'name' => 'Pelapor Selesai',
            'email' => 'done@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
        ]);

        $tech = User::create([
            'name' => 'Teknisi Selesai',
            'email' => 'techdone@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'technician',
        ]);

        $location = Location::create([
            'code' => 'SLR-L3-E1',
            'building' => 'Gedung Selaru (FIT)',
            'floor' => 'Lantai 3',
            'room_name' => 'Ruang E1',
        ]);

        $category = Category::create([
            'name' => 'Sanitasi & Air',
            'sla_hours' => 4,
            'default_priority' => 'high',
        ]);

        $ticket = Ticket::create([
            'ticket_code' => 'LPR-2026-0102',
            'user_id' => $reporter->id,
            'location_id' => $location->id,
            'category_id' => $category->id,
            'title' => 'Keran bocor',
            'description' => 'Sudah diperbaiki penuh.',
            'priority' => 'high',
            'status' => 'resolved',
            'technician_id' => $tech->id,
            'resolved_at' => now(),
            'due_at' => now()->addHours(4),
        ]);

        $this->actingAs($tech, 'sanctum')
            ->postJson("/api/tickets/{$ticket->ticket_code}/progress", [
                'status' => 'in_progress',
                'note' => 'Coba mundur status.',
            ])
            ->assertStatus(422);

        $this->actingAs($reporter, 'sanctum')
            ->postJson("/api/tickets/{$ticket->ticket_code}/comment", [
                'note' => 'Halo masih ada komentar.',
            ])
            ->assertStatus(422);
    }

    public function test_search_filter_and_chatbot_word_boundary_matching(): void
    {
        $reporter = User::create([
            'name' => 'Pelapor Search',
            'email' => 'search@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
        ]);

        $location = Location::create([
            'code' => 'SLR-L4-AULA',
            'building' => 'Gedung Selaru (FIT)',
            'floor' => 'Lantai 4',
            'room_name' => 'Aula FIT',
        ]);

        $acCat = Category::create([
            'name' => 'AC & Ventilasi',
            'sla_hours' => 12,
            'default_priority' => 'medium',
        ]);

        $netCat = Category::create([
            'name' => 'Jaringan & Proyektor',
            'sla_hours' => 6,
            'default_priority' => 'high',
        ]);

        Ticket::create([
            'ticket_code' => 'LPR-2026-0103',
            'user_id' => $reporter->id,
            'location_id' => $location->id,
            'category_id' => $netCat->id,
            'title' => 'WiFi Aula terputus 100%',
            'description' => 'Koneksi internet mati.',
            'priority' => 'high',
            'status' => 'open',
            'due_at' => now()->addHours(6),
        ]);

        Ticket::create([
            'ticket_code' => 'LPR-2026-0104',
            'user_id' => $reporter->id,
            'location_id' => $location->id,
            'category_id' => $acCat->id,
            'title' => 'AC tidak dingin',
            'description' => 'Hanya keluar angin.',
            'priority' => 'medium',
            'status' => 'open',
            'due_at' => now()->addHours(12),
        ]);

        $this->actingAs($reporter, 'sanctum')
            ->getJson('/api/tickets?search=100%25')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.ticket_code', 'LPR-2026-0103');

        $this->actingAs($reporter, 'sanctum')
            ->postJson('/api/chat', [
                'message' => 'WiFi putus saat acara di Aula',
            ])
            ->assertOk()
            ->assertJsonPath('suggested_ticket.category_id', $netCat->id);
    }

    public function test_creating_ticket_notifies_both_reporter_and_admin_via_brevo_fallback(): void
    {
        config([
            'services.brevo.api_key' => 'fake-brevo-key',
            'services.brevo.sender_email' => 'noreply@example.com',
            'services.brevo.sender_name' => 'LaporFasilitas FIT',
        ]);
        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => 'test-1'], 201),
        ]);

        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin.uji@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $reporter = User::create([
            'name' => 'Pelapor Uji',
            'email' => 'pelapor.uji@example.com',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
        ]);

        $location = Location::create([
            'code' => 'SLR-L2-TEST',
            'building' => 'Gedung Selaru (FIT)',
            'floor' => 'Lantai 2',
            'room_name' => 'Lab Test',
        ]);

        $category = Category::create([
            'name' => 'Jaringan & Proyektor',
            'sla_hours' => 6,
            'default_priority' => 'high',
        ]);

        $this->actingAs($reporter, 'sanctum')
            ->postJson('/api/tickets', [
                'location_id' => $location->id,
                'category_id' => $category->id,
                'title' => 'Proyektor tidak tampil',
                'description' => 'Kabel HDMI sudah dicoba ganti tetapi tetap blank.',
            ])
            ->assertCreated();

        Http::assertSentCount(2);
        Http::assertSent(fn ($req) => data_get($req->data(), 'to.0.email') === $reporter->email);
        Http::assertSent(fn ($req) => data_get($req->data(), 'to.0.email') === $admin->email
            && str_contains((string) data_get($req->data(), 'subject'), 'Laporan Baru Masuk'));
    }
}
