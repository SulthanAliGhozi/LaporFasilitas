<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Technician;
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
                'code' => 'SLR-L1-ADM',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 1',
                'room_name' => 'Pusat Layanan Administrasi Lab FIT',
            ]),
            Location::create([
                'code' => 'SLR-L1-LKM',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 1',
                'room_name' => 'Ruang Layanan Kerjasama & Magang (LKM FIT)',
            ]),
            Location::create([
                'code' => 'IT1.01.20',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 1',
                'room_name' => 'Selaru Restaurant & Kitchen',
            ]),
            Location::create([
                'code' => 'SLR-L2-D1',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Lab OPERA (D1)',
            ]),
            Location::create([
                'code' => 'SLR-L2-D2',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Lab CHROME (D2)',
            ]),
            Location::create([
                'code' => 'SLR-L2-D3',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Lab BRAVE (D3)',
            ]),
            Location::create([
                'code' => 'SLR-L2-A3',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Lab Sistem Operasi (A3)',
            ]),
            Location::create([
                'code' => 'SLR-L2-A5',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Lab PRIDE (A5)',
            ]),
            Location::create([
                'code' => 'SLR-L2-B4',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Lab ERP (B4)',
            ]),
            Location::create([
                'code' => 'SLR-L2-G3',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 2',
                'room_name' => 'Lab Jaringan Komputer (G3)',
            ]),
            Location::create([
                'code' => 'SLR-L4-AULA',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 4',
                'room_name' => 'Aula Fakultas Ilmu Terapan',
            ]),
            Location::create([
                'code' => 'SLR-L4-KOLAB',
                'building' => 'Gedung Selaru (FIT)',
                'floor' => 'Lantai 4',
                'room_name' => 'Co-working Space Ko+Lab',
            ]),
        ];

        $categories = [
            Category::create(['name' => 'Kelistrikan', 'sla_hours' => 4, 'default_priority' => 'high']),
            Category::create(['name' => 'AC & Ventilasi', 'sla_hours' => 12, 'default_priority' => 'medium']),
            Category::create(['name' => 'Jaringan & Proyektor', 'sla_hours' => 6, 'default_priority' => 'high']),
            Category::create(['name' => 'Sanitasi & Air', 'sla_hours' => 4, 'default_priority' => 'high']),
            Category::create(['name' => 'Furnitur & Ruangan', 'sla_hours' => 24, 'default_priority' => 'low']),
        ];

        $techSeeds = [
            ['name' => 'Pak Hendra', 'email' => 'pak.hendra@laporfasilitas.test', 'specialty' => 'AC & Ventilasi (HVAC)', 'phone' => '081211112222'],
            ['name' => 'Pak Agus', 'email' => 'pak.agus@laporfasilitas.test', 'specialty' => 'Kelistrikan', 'phone' => '081222223333'],
            ['name' => 'Tim IT & Jaringan FIT', 'email' => 'tim.it.jaringan.fit@laporfasilitas.test', 'specialty' => 'Jaringan & Proyektor', 'phone' => '081233334444'],
            ['name' => 'Pak Dedi', 'email' => 'pak.dedi@laporfasilitas.test', 'specialty' => 'Sanitasi, Air & Sipil', 'phone' => '081244445555'],
        ];

        $techUsers = [];
        foreach ($techSeeds as $item) {
            $techUser = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => Hash::make('password123'),
                'role' => 'technician',
                'phone' => $item['phone'],
                'unit_name' => 'Teknisi — ' . $item['specialty'],
            ]);

            Technician::create([
                'user_id' => $techUser->id,
                'name' => $item['name'],
                'specialty' => $item['specialty'],
                'phone' => $item['phone'],
                'is_active' => true,
            ]);

            $techUsers[] = $techUser;
        }

        $ticket1 = Ticket::create([
            'ticket_code' => 'LPR-2026-0001',
            'user_id' => $reporter->id,
            'location_id' => $locations[3]->id,
            'category_id' => $categories[1]->id,
            'title' => 'AC di Lab OPERA (D1) menetes di atas meja komputer',
            'description' => 'Unit AC bagian depan menetes cukup deras sejak jam 08.00 pagi dan mengenai meja baris pertama.',
            'priority' => 'high',
            'status' => 'in_progress',
            'technician_name' => $techUsers[0]->name,
            'technician_id' => $techUsers[0]->id,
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
            'location_id' => $locations[9]->id,
            'category_id' => $categories[2]->id,
            'title' => 'Kabel HDMI proyektor Lab Jaringan (G3) putus-putus',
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
            'message' => 'Pak Hendra (Teknisi HVAC) sudah ditugaskan untuk menangani AC di Lab OPERA (D1).',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $reporter->id,
            'ticket_id' => $ticket2->id,
            'title' => 'Tiket LPR-2026-0002 berhasil dikirim',
            'message' => 'Laporan kabel HDMI proyektor Lab Jaringan (G3) sudah masuk antrean petugas.',
            'is_read' => false,
        ]);
    }
}
