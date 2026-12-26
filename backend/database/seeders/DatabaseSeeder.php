<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Technician;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
            'avatar_path' => $this->ensureAvatar('admin-fit.jpg', 'AF', [182, 37, 42]),
        ]);

        User::create([
            'name' => 'Koordinator Sarpras FIT',
            'email' => 'sarpras@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567891',
            'unit_name' => 'Unit Pemeliharaan Gedung Selaru',
            'avatar_path' => $this->ensureAvatar('sarpras-fit.jpg', 'KS', [139, 30, 35]),
        ]);

        $ghozi = User::create([
            'name' => 'Sulthan Ali Ghozi',
            'email' => 'ghozi@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
            'phone' => '081298765432',
            'unit_name' => 'D3 Rekayasa Perangkat Lunak Aplikasi',
            'avatar_path' => $this->ensureAvatar('ghozi.jpg', 'SG', [37, 99, 235]),
        ]);

        $nadia = User::create([
            'name' => 'Nadia Putri Maharani',
            'email' => 'nadia@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
            'phone' => '081355551234',
            'unit_name' => 'D3 Sistem Informasi',
            'avatar_path' => $this->ensureAvatar('nadia.jpg', 'NP', [124, 58, 237]),
        ]);

        $dosen = User::create([
            'name' => 'Budi Santoso, M.T.',
            'email' => 'budi.dosen@laporfasilitas.test',
            'password' => Hash::make('password123'),
            'role' => 'reporter',
            'phone' => '081277778888',
            'unit_name' => 'Dosen Pengampu Lab FIT',
            'avatar_path' => $this->ensureAvatar('budi-dosen.jpg', 'BS', [13, 148, 136]),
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
            ['name' => 'Pak Hendra', 'email' => 'pak.hendra@laporfasilitas.test', 'specialty' => 'AC & Ventilasi (HVAC)', 'phone' => '081211112222', 'initials' => 'PH', 'color' => [217, 119, 6], 'file' => 'pak-hendra.jpg'],
            ['name' => 'Pak Agus', 'email' => 'pak.agus@laporfasilitas.test', 'specialty' => 'Kelistrikan', 'phone' => '081222223333', 'initials' => 'PA', 'color' => [234, 88, 12], 'file' => 'pak-agus.jpg'],
            ['name' => 'Tim IT & Jaringan FIT', 'email' => 'tim.it.jaringan.fit@laporfasilitas.test', 'specialty' => 'Jaringan & Proyektor', 'phone' => '081233334444', 'initials' => 'IT', 'color' => [2, 132, 199], 'file' => 'tim-it.jpg'],
            ['name' => 'Pak Dedi', 'email' => 'pak.dedi@laporfasilitas.test', 'specialty' => 'Sanitasi, Air & Sipil', 'phone' => '081244445555', 'initials' => 'PD', 'color' => [5, 150, 105], 'file' => 'pak-dedi.jpg'],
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
                'avatar_path' => $this->ensureAvatar($item['file'], $item['initials'], $item['color']),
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

        // 10 tiket lengkap mencakup semua status (open, in_progress, resolved, rejected, & overdue)
        $ticket1 = Ticket::create([
            'ticket_code' => 'LPR-2026-0001',
            'user_id' => $ghozi->id,
            'location_id' => $locations[3]->id,
            'category_id' => $categories[1]->id,
            'title' => 'AC di Lab OPERA (D1) menetes di atas meja komputer',
            'description' => 'Unit AC bagian depan menetes cukup deras sejak jam 08.00 pagi dan mengenai meja baris pertama.',
            'photo_path' => $this->ticketPhoto('tickets/ac-bocor.jpg'),
            'priority' => 'high',
            'status' => 'in_progress',
            'technician_id' => $techUsers[0]->id,
            'technician_name' => 'Pak Hendra (AC & Ventilasi (HVAC))',
            'due_at' => now()->addHours(10),
        ]);
        TicketLog::create(['ticket_id' => $ticket1->id, 'user_id' => $ghozi->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan kerusakan dikirim oleh pelapor.']);
        TicketLog::create(['ticket_id' => $ticket1->id, 'user_id' => $admin->id, 'status_from' => 'open', 'status_to' => 'in_progress', 'note' => 'Ditugaskan ke Pak Hendra untuk cek saluran pembuangan AC.']);

        $ticket2 = Ticket::create([
            'ticket_code' => 'LPR-2026-0002',
            'user_id' => $ghozi->id,
            'location_id' => $locations[9]->id,
            'category_id' => $categories[2]->id,
            'title' => 'Kabel HDMI proyektor Lab Jaringan (G3) putus-putus',
            'description' => 'Layar proyektor sering berkedip ungu saat disambungkan ke laptop dosen.',
            'photo_path' => $this->ticketPhoto('tickets/hdmi-rusak.jpg'),
            'priority' => 'medium',
            'status' => 'open',
            'due_at' => now()->addHours(5),
        ]);
        TicketLog::create(['ticket_id' => $ticket2->id, 'user_id' => $ghozi->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan kerusakan dikirim oleh pelapor.']);

        $ticket3 = Ticket::create([
            'ticket_code' => 'LPR-2026-0003',
            'user_id' => $ghozi->id,
            'location_id' => $locations[10]->id,
            'category_id' => $categories[2]->id,
            'title' => 'WiFi sering putus saat acara seminar di Aula FIT',
            'description' => 'Koneksi WiFi di sisi kanan Aula sering disconnect ketika peserta lebih dari 40 orang.',
            'photo_path' => $this->ticketPhoto('tickets/wifi-aula.jpg'),
            'priority' => 'high',
            'status' => 'in_progress',
            'technician_id' => $techUsers[2]->id,
            'technician_name' => 'Tim IT & Jaringan FIT (Jaringan & Proyektor)',
            'due_at' => now()->addHours(4),
        ]);
        TicketLog::create(['ticket_id' => $ticket3->id, 'user_id' => $ghozi->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan kerusakan dikirim oleh pelapor.']);
        TicketLog::create(['ticket_id' => $ticket3->id, 'user_id' => $admin->id, 'status_from' => 'open', 'status_to' => 'in_progress', 'note' => 'Ditugaskan ke Tim IT & Jaringan FIT untuk pengecekan access point Aula.']);

        $ticket4 = Ticket::create([
            'ticket_code' => 'LPR-2026-0004',
            'user_id' => $ghozi->id,
            'location_id' => $locations[4]->id,
            'category_id' => $categories[0]->id,
            'title' => 'Stopkontak meja baris 2 Lab CHROME (D2) tidak ada arus',
            'description' => 'Empat colokan di meja baris tengah mati total sehingga mahasiswa tidak bisa menyalakan PC.',
            'photo_path' => $this->ticketPhoto('tickets/stopkontak-mati.jpg'),
            'priority' => 'high',
            'status' => 'resolved',
            'technician_id' => $techUsers[1]->id,
            'technician_name' => 'Pak Agus (Kelistrikan)',
            'due_at' => now()->subHours(2),
            'resolved_at' => now()->subHours(3),
        ]);
        TicketLog::create(['ticket_id' => $ticket4->id, 'user_id' => $ghozi->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan kerusakan dikirim oleh pelapor.']);
        TicketLog::create(['ticket_id' => $ticket4->id, 'user_id' => $admin->id, 'status_from' => 'open', 'status_to' => 'in_progress', 'note' => 'Ditugaskan ke Pak Agus untuk cek MCB lantai 2.']);
        TicketLog::create([
            'ticket_id' => $ticket4->id,
            'user_id' => $techUsers[1]->id,
            'status_from' => 'in_progress',
            'status_to' => 'resolved',
            'note' => 'MCB baris 2 sudah di-reset dan terminal stopkontak yang longgar dikencangkan. Sudah normal.',
            'evidence_path' => $this->ticketPhoto('tickets/evidence/bukti-listrik.jpg'),
        ]);

        $ticket5 = Ticket::create([
            'ticket_code' => 'LPR-2026-0005',
            'user_id' => $nadia->id,
            'location_id' => $locations[0]->id,
            'category_id' => $categories[3]->id,
            'title' => 'Keran wastafel dekat Pusat Layanan Administrasi menetes terus',
            'description' => 'Keran tidak bisa ditutup rapat dan air terus mengalir.',
            'photo_path' => $this->ticketPhoto('tickets/keran-bocor.jpg'),
            'priority' => 'high',
            'status' => 'resolved',
            'technician_id' => $techUsers[3]->id,
            'technician_name' => 'Pak Dedi (Sanitasi, Air & Sipil)',
            'due_at' => now()->subHours(4),
            'resolved_at' => now()->subHours(5),
        ]);
        TicketLog::create(['ticket_id' => $ticket5->id, 'user_id' => $nadia->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan dikirim oleh pelapor.']);
        TicketLog::create([
            'ticket_id' => $ticket5->id,
            'user_id' => $techUsers[3]->id,
            'status_from' => 'open',
            'status_to' => 'resolved',
            'note' => 'Seal karet keran sudah diganti baru dan tidak bocor lagi.',
            'evidence_path' => $this->ticketPhoto('tickets/evidence/bukti-keran.jpg'),
        ]);

        $ticket6 = Ticket::create([
            'ticket_code' => 'LPR-2026-0006',
            'user_id' => $dosen->id,
            'location_id' => $locations[5]->id,
            'category_id' => $categories[0]->id,
            'title' => 'Lampu utama Lab BRAVE (D3) berkedip dan sebagian padam',
            'description' => 'Dua baris lampu LED di bagian depan ruang praktikum padam saat kelas berlangsung.',
            'photo_path' => $this->ticketPhoto('tickets/lampu-lab.jpg'),
            'priority' => 'critical',
            'status' => 'in_progress',
            'technician_id' => $techUsers[1]->id,
            'technician_name' => 'Pak Agus (Kelistrikan)',
            'due_at' => now()->subHours(3), // Lewat SLA untuk demo indikator overdue
        ]);
        TicketLog::create(['ticket_id' => $ticket6->id, 'user_id' => $dosen->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan dikirim oleh dosen pengampu.']);
        TicketLog::create(['ticket_id' => $ticket6->id, 'user_id' => $admin->id, 'status_from' => 'open', 'status_to' => 'in_progress', 'note' => 'Prioritas kritis — ditugaskan ke Pak Agus.']);

        $ticket7 = Ticket::create([
            'ticket_code' => 'LPR-2026-0007',
            'user_id' => $nadia->id,
            'location_id' => $locations[11]->id,
            'category_id' => $categories[2]->id,
            'title' => 'Akses poin Co-working Space Ko+Lab tidak memancarkan SSID',
            'description' => 'Lampu indikator access point mati dan mahasiswa tidak bisa konek internet di Ko+Lab.',
            'photo_path' => $this->ticketPhoto('tickets/ap-kolab.jpg'),
            'priority' => 'high',
            'status' => 'open',
            'due_at' => now()->subHours(2), // Lewat SLA
        ]);
        TicketLog::create(['ticket_id' => $ticket7->id, 'user_id' => $nadia->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan dikirim oleh pelapor.']);

        $ticket8 = Ticket::create([
            'ticket_code' => 'LPR-2026-0008',
            'user_id' => $dosen->id,
            'location_id' => $locations[8]->id,
            'category_id' => $categories[4]->id,
            'title' => 'Kursi dosen di Lab ERP (B4) rodanya lepas satu',
            'description' => 'Kursi kerja di meja instruktur miring karena satu roda patah.',
            'photo_path' => $this->ticketPhoto('tickets/kursi-rusak.jpg'),
            'priority' => 'low',
            'status' => 'open',
            'due_at' => now()->addHours(22),
        ]);
        TicketLog::create(['ticket_id' => $ticket8->id, 'user_id' => $dosen->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan dikirim oleh pelapor.']);

        $ticket9 = Ticket::create([
            'ticket_code' => 'LPR-2026-0009',
            'user_id' => $dosen->id,
            'location_id' => $locations[6]->id,
            'category_id' => $categories[2]->id,
            'title' => 'Proyektor Lab Sistem Operasi (A3) buram dan warna kekuningan',
            'description' => 'Teks kode program di layar proyektor sulit terbaca mahasiswa di baris belakang.',
            'photo_path' => $this->ticketPhoto('tickets/proyektor-buram.jpg'),
            'priority' => 'medium',
            'status' => 'resolved',
            'technician_id' => $techUsers[2]->id,
            'technician_name' => 'Tim IT & Jaringan FIT (Jaringan & Proyektor)',
            'due_at' => now()->subHours(1),
            'resolved_at' => now()->subHours(2),
        ]);
        TicketLog::create(['ticket_id' => $ticket9->id, 'user_id' => $dosen->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan dikirim oleh dosen pengampu.']);
        TicketLog::create([
            'ticket_id' => $ticket9->id,
            'user_id' => $techUsers[2]->id,
            'status_from' => 'open',
            'status_to' => 'resolved',
            'note' => 'Lensa proyektor dibersihkan dan fokus dikalibrasi ulang.',
            'evidence_path' => $this->ticketPhoto('tickets/evidence/bukti-proyektor.jpg'),
        ]);

        $ticket10 = Ticket::create([
            'ticket_code' => 'LPR-2026-0010',
            'user_id' => $ghozi->id,
            'location_id' => $locations[7]->id,
            'category_id' => $categories[4]->id,
            'title' => 'Permintaan pemasangan dispenser pribadi di dalam Lab PRIDE (A5)',
            'description' => 'Mohon dipasang dispenser air minum di sudut ruang lab.',
            'priority' => 'low',
            'status' => 'rejected',
            'due_at' => now()->addHours(20),
        ]);
        TicketLog::create(['ticket_id' => $ticket10->id, 'user_id' => $ghozi->id, 'status_from' => null, 'status_to' => 'open', 'note' => 'Laporan dikirim oleh pelapor.']);
        TicketLog::create(['ticket_id' => $ticket10->id, 'user_id' => $admin->id, 'status_from' => 'open', 'status_to' => 'rejected', 'note' => 'Ditolak: pengadaan barang baru di dalam laboratorium di luar cakupan perbaikan fasilitas, air minum tersedia di koridor lantai 2.']);

        // Notifikasi untuk pelapor & teknisi
        Notification::create([
            'user_id' => $ghozi->id,
            'ticket_id' => $ticket1->id,
            'title' => 'Tiket LPR-2026-0001 sedang ditangani',
            'message' => 'Pak Hendra sudah ditugaskan untuk menangani AC di Lab OPERA (D1).',
            'is_read' => false,
        ]);
        Notification::create([
            'user_id' => $ghozi->id,
            'ticket_id' => $ticket3->id,
            'title' => 'Tiket LPR-2026-0003 sedang ditangani',
            'message' => 'Tim IT & Jaringan FIT sedang memeriksa access point di Aula FIT.',
            'is_read' => false,
        ]);
        Notification::create([
            'user_id' => $ghozi->id,
            'ticket_id' => $ticket4->id,
            'title' => 'Tiket LPR-2026-0004 telah selesai diperbaiki',
            'message' => 'Pak Agus: MCB baris 2 sudah di-reset dan terminal stopkontak dikencangkan.',
            'is_read' => true,
        ]);
        Notification::create([
            'user_id' => $techUsers[0]->id,
            'ticket_id' => $ticket1->id,
            'title' => 'Tugas baru: LPR-2026-0001',
            'message' => 'Kamu ditugaskan menangani AC di Lab OPERA (D1) menetes di atas meja komputer.',
            'is_read' => false,
        ]);
        Notification::create([
            'user_id' => $techUsers[2]->id,
            'ticket_id' => $ticket3->id,
            'title' => 'Tugas baru: LPR-2026-0003',
            'message' => 'Kamu ditugaskan menangani WiFi sering putus saat acara seminar di Aula FIT.',
            'is_read' => false,
        ]);
        Notification::create([
            'user_id' => $techUsers[1]->id,
            'ticket_id' => $ticket6->id,
            'title' => 'Tugas prioritas kritis: LPR-2026-0006',
            'message' => 'Segera cek lampu utama Lab BRAVE (D3) yang berkedip dan padam.',
            'is_read' => false,
        ]);

        // Contoh riwayat chat awal di Asisten AI
        ChatMessage::create([
            'user_id' => $ghozi->id,
            'session_id' => 'user-' . $ghozi->id,
            'sender' => 'user',
            'message' => 'Berapa lama target SLA perbaikan AC di Gedung Selaru?',
            'created_at' => now()->subMinutes(20),
        ]);
        ChatMessage::create([
            'user_id' => $ghozi->id,
            'session_id' => 'user-' . $ghozi->id,
            'sender' => 'assistant',
            'message' => 'Target SLA untuk kategori AC & Ventilasi adalah 12 jam sejak laporan masuk. Jika ada AC yang menetes di atas perangkat komputer, segera matikan unit dari remote dan buat tiket agar teknisi HVAC dapat menanganinya.',
            'created_at' => now()->subMinutes(19),
        ]);
    }

    /**
     * Gunakan file foto wajah jika sudah tersedia di disk public, atau buat fallback PNG berinisial.
     */
    protected function ensureAvatar(string $filename, string $initials, array $rgb): string
    {
        $relativePath = "avatars/{$filename}";
        if (Storage::disk('public')->exists($relativePath)) {
            return $relativePath;
        }

        Storage::disk('public')->makeDirectory('avatars');
        $fullPath = Storage::disk('public')->path($relativePath);

        $size = 256;
        $img = imagecreatetruecolor($size, $size);
        imagealphablending($img, true);

        $bg = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
        $accent = imagecolorallocate($img, min(255, $rgb[0] + 28), min(255, $rgb[1] + 28), min(255, $rgb[2] + 28));
        $white = imagecolorallocate($img, 255, 255, 255);

        imagefill($img, 0, 0, $bg);
        imagefilledellipse($img, 200, 56, 150, 150, $accent);

        $font = 5;
        $text = strtoupper(substr($initials, 0, 2));
        $charW = imagefontwidth($font);
        $charH = imagefontheight($font);

        $tmpW = $charW * strlen($text) + 4;
        $tmpH = $charH + 4;
        $tmp = imagecreatetruecolor($tmpW, $tmpH);
        imagefill($tmp, 0, 0, $bg);
        imagestring($tmp, $font, 2, 2, $text, $white);

        $scale = 7;
        $dstW = $tmpW * $scale;
        $dstH = $tmpH * $scale;
        $dstX = (int) (($size - $dstW) / 2);
        $dstY = (int) (($size - $dstH) / 2);
        imagecopyresized($img, $tmp, $dstX, $dstY, 0, 0, $dstW, $dstH, $tmpW, $tmpH);

        imagejpeg($img, $fullPath, 90);
        imagedestroy($tmp);
        imagedestroy($img);

        return $relativePath;
    }

    protected function ticketPhoto(string $relativePath): ?string
    {
        return Storage::disk('public')->exists($relativePath) ? $relativePath : null;
    }
}
