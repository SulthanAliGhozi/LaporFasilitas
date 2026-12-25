# LaporFasilitas

Sistem helpdesk dan pelacakan perbaikan fasilitas kampus berbasis web. Pelapor dapat mengirim aduan kerusakan beserta foto dan lokasi ruangan, memantau progres penanganan, serta memakai asisten chat untuk pengecekan awal dan cek status tiket. Pengelola mengelola tiket, penugasan teknisi, batas waktu penanganan (SLA), dan bukti penyelesaian lewat panel admin.

---

## Identitas

| | |
|---|---|
| Mata kuliah | Pemrograman Berbasis Web 2 (GBK2CAB4) |
| Program studi | D3 Rekayasa Perangkat Lunak Aplikasi |
| Kelas | D3IF-49-02 |
| Nama | Sulthan Ali Ghozi (607062530015) |

---

## Arsitektur Singkat

Aplikasi dibagi menjadi layanan backend dan frontend yang terpisah:

| Bagian | Teknologi | Port | Letak di Repositori |
|---|---|---|---|
| **Frontend (Portal Pelapor)** | Laravel 12 · Blade · Tailwind CSS | `8000` | Root (`/`) |
| **Backend (REST API & Admin Panel)** | Laravel 12 · Filament · REST API | `8001` | `backend/` |
| **Basis Data** | PostgreSQL | `5432` | `backend/database/` |
| **Message Broker** | RabbitMQ *(tahap lanjut)* | — | — |
| **Layanan AI** | OpenRouter API *(tahap lanjut)* | — | — |

---

## Cara Menjalankan

### Prasyarat
- PHP `^8.3` dengan ekstensi `pdo_pgsql` dan `pgsql`
- Composer `2.x`
- PostgreSQL aktif di `127.0.0.1:5432`
- Node.js & npm (untuk build aset Tailwind CSS)

### 1. Siapkan Database PostgreSQL

```bash
psql -h 127.0.0.1 -U postgres -c "CREATE DATABASE laporfasilitas;"
```

### 2. Jalankan Backend (`backend/` — Port `8001`)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8001
```

### 3. Jalankan Frontend (Root — Port `8000`)

Buka terminal baru di folder root proyek:

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8000
```

---

## Berkas `.env` yang Perlu Disalin

`.env` **tidak pernah ikut ter-commit**. Yang ada di repositori hanya `.env.example`.

| Berkas | Disalin menjadi | Yang wajib diisi / dicek |
|---|---|---|
| `.env.example` | `.env` | `BACKEND_API_URL=http://127.0.0.1:8001` |
| `backend/.env.example` | `backend/.env` | `DB_CONNECTION=pgsql`, `DB_DATABASE=laporfasilitas`, kredensial PostgreSQL |

---

## Alamat Staging

| | |
|---|---|
| Frontend | [ diisi menjelang Assessment 3 ] |
| Backend | [ diisi menjelang Assessment 3 ] |

---

## Titik Periksa

Tandai dengan `git tag`, lalu `git push origin <tag>`.

| Tag | Diminta setelah materi | Yang sudah harus berdiri | Status |
|---|---|---|---|
| `m1` | Authentication dan RBAC | Repositori, ERD, login, dua peran | [ ] |
| `m2` | REST API dan integrasi frontend | CRUD lengkap, backend API terpisah | [ ] |
| `m3` | Dasar microservices dan API eksternal | Satu integrasi API eksternal berjalan | [ ] |
| `assessment-2` | — | Ditandai sebelum demo Assessment 2 | [ ] |
| `assessment-3` | — | Ditandai sebelum demo Assessment 3 | [ ] |

---

## Yang Membatalkan Nilai

- Menyalin proyek kelompok lain, angkatan sebelumnya, atau repositori publik tanpa menyebutkan sumbernya
- Seluruh commit berasal dari satu akun, sementara anggota lain tidak punya jejak sama sekali (untuk kerja tim)
- Ada anggota yang sama sekali tidak menulis kode
- Mengganti judul atau studi kasus tanpa persetujuan
- Tidak hadir saat presentasi tanpa keterangan
