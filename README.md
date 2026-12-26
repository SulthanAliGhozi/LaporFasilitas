# LaporFasilitas

Sistem helpdesk dan pelacakan perbaikan fasilitas kampus berbasis web untuk Gedung Selaru (Fakultas Ilmu Terapan). Pelapor dapat mengirim aduan kerusakan beserta foto dan lokasi ruangan, memantau progres penanganan, serta memakai Asisten AI untuk pengecekan awal dan mengubah keluhan langsung menjadi draf tiket. Teknisi memiliki portal khusus untuk mengerjakan tiket yang ditugaskan dan mengunggah foto bukti perbaikan, sementara Admin mengelola seluruh master data, SLA, dan penugasan lewat panel Filament.

---

## Identitas

| | |
|---|---|
| Mata kuliah | Pemrograman Berbasis Web 2 (GBK2CAB4) |
| Program studi | D3 Rekayasa Perangkat Lunak Aplikasi |
| Kelas | D3IF-49-02 |
| Nama | Sulthan Ali Ghozi (607062530015) |

---

## Arsitektur Sistem

| Bagian | Teknologi | Port | Letak di Repositori |
|---|---|---|---|
| **Frontend Portal (Pelapor)** | Laravel 13 · Blade · Tailwind CSS · SPA | `8000` | Root (`/`) |
| **Panel Admin** | Laravel 13 · Filament v5 | `8000/admin` | `app/Filament/` |
| **Panel Teknisi** | Laravel 13 · Filament v5 | `8000/teknisi` | `app/Filament/Technician/` |
| **Backend REST API** | Laravel 13 · Sanctum · JSON API | `8001` | `backend/` |
| **Basis Data** | PostgreSQL | `5432` | `backend/database/` |
| **Message Broker & Consumer** | RabbitMQ · Node.js (`amqplib`) · Brevo | `5672` / `8002` | `notification-service/` & `docker-compose.yml` |
| **Asisten AI** | OpenRouter API (dengan fallback lokal) | — | `backend/app/Services/OpenRouterService.php` |

> Portal user (`/`) mengambil seluruh data secara penuh dari `backend/` (`http://127.0.0.1:8001/api`). Jika server backend mati, portal menampilkan halaman galat HTTP `502`.

---

## Cara Menjalankan

### Prasyarat
- PHP `^8.4` dengan ekstensi `pdo_pgsql`, `pgsql`, `bcmath`, dan `sockets`
- Composer `2.x` & Node.js `22+`
- PostgreSQL aktif di `127.0.0.1:5432`
- Docker (opsional, untuk menjalankan RabbitMQ lokal)

### 1. Siapkan Database PostgreSQL

```bash
psql -h 127.0.0.1 -U postgres -c "CREATE DATABASE laporfasilitas;"
```

### 2. Jalankan Backend API (`backend/` — Port `8001`)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8001
```

### 3. Jalankan Frontend & Admin Panel (Root — Port `8000`)

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

### 4. Jalankan RabbitMQ & Microservice Notifikasi *(Opsional)*

```bash
docker compose up -d rabbitmq
cd notification-service
npm install
cp .env.example .env
npm start
```

---

## Akun Uji Coba (Seeder)

| Peran | Email | Kata Sandi | Akses |
|---|---|---|---|
| **Admin** | `admin@laporfasilitas.test` | `password123` | `/admin/login` |
| **Pelapor** | `ghozi@laporfasilitas.test` | `password123` | `/login` |
| **Teknisi** | `pak.hendra@laporfasilitas.test` | `password123` | `/teknisi/login` |

---

## Pengujian Otomatis

```bash
# Test Frontend
php artisan test

# Test Backend API
cd backend && php artisan test
```
