<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Fasilitas FIT',
            'email' => 'admin@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'unit_name' => 'Bagian Sarana & Prasarana',
        ]);

        $reporter = User::create([
            'name' => 'Sulthan Ali Ghozi',
            'email' => 'ghozi@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
            'phone' => '081298765432',
            'unit_name' => 'D3 Rekayasa Perangkat Lunak Aplikasi',
        ]);

        $locations = [
            Location::create([
                'code' => 'SLR-L2-204',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Lab Komputer 204',
            ]),
            Location::create([
                'code' => 'SLR-L1-102',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 1',
                'room_name' => 'Ruang Kuliah 102',
            ]),
            Location::create([
                'code' => 'TKN-L3-305',
                'building' => 'Gedung Tokong Nanas (TULT)',
                'floor' => 'Lantai 3',
                'room_name' => 'Ruang Kelas 03.05',
            ]),
            Location::create([
                'code' => 'SLR-L2-TOILET',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Toilet Sayap Barat',
            ]),
            Location::create([
                'code' => 'MNT-L1-LOBBY',
                'building' => 'Gedung Manterawu',
                'floor' => 'Lantai 1',
                'room_name' => 'Area Lobby Utama',
            ]),
        ];

        $categories = [
            Category::create(['name' => 'Kelistrikan', 'sla_hours' => 4, 'default_priority' => 'high']),
            Category::create(['name' => 'AC & Ventilasi', 'sla_hours' => 12, 'default_priority' => 'medium']),
            Category::create(['name' => 'Jaringan & Proyektor', 'sla_hours' => 6, 'default_priority' => 'high']),
            Category::create(['name' => 'Sanitasi & Air', 'sla_hours' => 4, 'default_priority' => 'high']),
            Category::create(['name' => 'Furnitur & Ruangan', 'sla_hours' => 24, 'default_priority' => 'low']),
        ];

        $ticket1 = Ticket::create([
            'ticket_code' => 'LPR-2026-0001',
            'user_id' => $reporter->id,
            'location_id' => $locations[0]->id,
            'category_id' => $categories[1]->id,
            'title' => 'AC di Lab 204 menetes di atas meja komputer',
            'description' => 'Unit AC bagian depan menetes cukup deras sejak jam 08.00 pagi dan mengenai meja baris pertama.',
            'priority' => 'high',
            'status' => 'in_progress',
            'technician_name' => 'Pak Hendra (Teknisi HVAC)',
            'due_at' => now()->addHours(12),
        ]);

        TicketLog::create([
            'ticket_id' => $ticket1->id,
            'user_id' => $reporter->id,
            'status_from' => null,
            'status_to' => 'open',
            'note' => 'Laporan dibuat oleh pelapor.',
        ]);

        TicketLog::create([
            'ticket_id' => $ticket1->id,
            'user_id' => $admin->id,
            'status_from' => 'open',
            'status_to' => 'in_progress',
            'note' => 'Teknisi HVAC sudah ditugaskan untuk cek saluran pembuangan AC.',
        ]);

        $ticket2 = Ticket::create([
            'ticket_code' => 'LPR-2026-0002',
            'user_id' => $reporter->id,
            'location_id' => $locations[2]->id,
            'category_id' => $categories[2]->id,
            'title' => 'Kabel HDMI proyektor kelas 03.05 putus-putus',
            'description' => 'Layar proyektor sering berkedip ungu saat disambungkan ke laptop dosen.',
            'priority' => 'medium',
            'status' => 'open',
            'due_at' => now()->addHours(6),
        ]);

        TicketLog::create([
            'ticket_id' => $ticket2->id,
            'user_id' => $reporter->id,
            'status_from' => null,
            'status_to' => 'open',
            'note' => 'Laporan dibuat oleh pelapor.',
        ]);

        Notification::create([
            'user_id' => $reporter->id,
            'ticket_id' => $ticket1->id,
            'title' => 'Tiket LPR-2026-0001 sedang ditangani',
            'message' => 'Pak Hendra (Teknisi HVAC) sudah ditugaskan untuk menangani AC di Lab 204.',
            'is_read' => false,
        ]);
    }
}
