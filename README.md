# 🏆 Sistem Lelang Online

Aplikasi **Sistem Lelang Online** berbasis web yang dibangun menggunakan **Laravel 13**, **Livewire 4**, dan **Bootstrap 5**. Aplikasi ini memungkinkan masyarakat untuk mengikuti lelang barang secara *real-time* serta petugas untuk mengelola barang, lelang, dan laporan.

---

## 🔧 Persyaratan Sistem

- PHP ^8.3
- Composer
- Database: MySQL / MariaDB / SQLite
- Node.js & NPM (untuk Vite/asset building — opsional)

---

## 🚀 Instalasi & Menjalankan Aplikasi

### 1. Clone atau salin project

```bash
cd /path/to/project
```

### 2. Install dependency

```bash
composer install
```

### 3. Konfigurasi environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database di `.env`, misalnya:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siswa
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Jalankan migrasi & seeder

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat seluruh tabel (6 tabel utama + tabel pendukung)
- Mengisi data awal: level, petugas, barang, masyarakat, lelang, dan riwayat penawaran

### 6. Jalankan server

```bash
php artisan serve
```

Akses aplikasi di **http://localhost:8000**

---

## 👤 Akun Testing

| Role | Username | Password |
|---|---|---|
| **Admin Petugas** | `admin` | `password` |
| **Petugas** | `petugas1` | `petugas1` |
| **Masyarakat (Budi)** | `budi` | `password` |
| **Masyarakat (Siti)** | `siti` | `password` |
| **Masyarakat (Ahmad)** | `ahmad` | `password` |
| **Masyarakat (Dewi)** | `dewi` | `password` |
| **Masyarakat (Rudi)** | `rudi` | `password` |

---

## 📂 Struktur Database

### Tabel Utama

| No | Tabel | Primary Key | Keterangan |
|---|---|---|---|
| 1 | `tb_level` | `id_level` (tinyIncrements) | Level petugas: `administrator`, `petugas` |
| 2 | `tb_petugas` | `id_petugas` (integer) | Data petugas dengan relasi ke `tb_level` |
| 3 | `tb_masyarakat` | `id_user` (bigIncrements) | Data masyarakat (pengikut lelang) |
| 4 | `tb_barang` | `id_barang` (bigIncrements) | Data barang yang dilelang |
| 5 | `tb_lelang` | `id_lelang` (bigIncrements) | Data sesi lelang (status: `dibuka`/`ditutup`) |
| 6 | `history_lelang` | `id_history` (bigIncrements) | Riwayat penawaran harga |

### Relasi Antar Tabel

```
tb_level (1) ──< (N) tb_petugas
tb_barang (1) ──< (N) tb_lelang
tb_masyarakat (1) ──< (N) tb_lelang (pemenang)
tb_petugas (1) ──< (N) tb_lelang (petugas pembuka)

tb_lelang (1) ──< (N) history_lelang
tb_barang (1) ──< (N) history_lelang
tb_masyarakat (1) ──< (N) history_lelang (penawar)
```

---

## 🧭 Route & Halaman

### Halaman Publik (tanpa login)

| Method | URI | Name | Keterangan |
|---|---|---|---|
| GET | `/` | `home` | Halaman utama daftar lelang (Livewire) |
| GET | `/lelang` | `lelang.index` | Daftar lelang publik |
| GET | `/lelang/{id}` | `lelang.show` | Detail lelang & form bidding |
| GET | `/login` | `login` | Form login masyarakat |
| POST | `/login` | — | Proses login masyarakat |
| GET | `/register` | `register` | Form registrasi masyarakat |
| POST | `/register` | — | Proses registrasi |
| POST | `/logout` | `logout` | Logout masyarakat |

### Halaman Petugas / Admin

| Method | URI | Name | Middleware |
|---|---|---|---|
| GET | `/petugas/login` | `petugas.login` | `guest:petugas` |
| POST | `/petugas/login` | — | `guest:petugas` |
| POST | `/petugas/logout` | `petugas.logout` | `auth:petugas` |
| GET | `/admin` | `admin.dashboard` | `auth:petugas`, `role` |
| GET | `/admin/barang` | `admin.barang.index` | CRUD Barang |
| GET | `/admin/barang/create` | `admin.barang.create` | — |
| POST | `/admin/barang` | `admin.barang.store` | — |
| GET | `/admin/barang/{id}/edit` | `admin.barang.edit` | — |
| PUT | `/admin/barang/{id}` | `admin.barang.update` | — |
| DELETE | `/admin/barang/{id}` | `admin.barang.destroy` | — |
| GET | `/admin/lelang` | `admin.lelang.index` | Daftar lelang (filter status) |
| GET | `/admin/lelang/create` | `admin.lelang.create` | Form buka lelang |
| POST | `/admin/lelang` | `admin.lelang.store` | Proses buka lelang |
| POST | `/admin/lelang/{id}/tutup` | `admin.lelang.tutup` | Tutup lelang |
| GET | `/admin/laporan` | `admin.laporan.index` | Laporan lelang selesai |

---

## 📦 Komponen Livewire

### `⚡lelang-list` — Daftar Lelang Publik

- Menampilkan grid kartu barang yang sedang dilelang (`status = 'dibuka'`)
- Setiap kartu: placeholder gambar, nama barang, jumlah tawaran, harga akhir, tombol "Lihat Detail"
- **Auto-polling setiap 10 detik** (`wire:poll.10s`)

### `⚡lelang-detail` — Detail & Bidding

- Menampilkan detail barang dan harga saat ini
- **Polling 10 detik** untuk update harga dan status otomatis
- Form input penawaran dengan `wire:model`
- **DB Transaction + row lock** (`lockForUpdate`) untuk mencegah *race condition*
- Tombol submit dengan loading state (`wire:loading`)
- Tabel riwayat penawaran
- Jika lelang ditutup → form disembunyikan, tampilkan pesan "Lelang telah ditutup"

---

## 🛡️ Middleware

| Middleware | Alias | Fungsi |
|---|---|---|
| `auth:web` | — | Autentikasi guard masyarakat |
| `auth:petugas` | — | Autentikasi guard petugas |
| `guest:web` | — | Redirect jika sudah login masyarakat |
| `guest:petugas` | — | Redirect jika sudah login petugas |
| `CheckRole` | `role` | Cek level petugas (`administrator`, `petugas`) |

---

## 📁 Struktur Direktori (Controllers & Views)

```
app/Http/Controllers/
├── Admin/
│   ├── BarangController.php      # CRUD Barang
│   ├── LelangController.php      # Manajemen lelang (buka/tutup)
│   └── LaporanController.php     # Laporan lelang selesai
├── Auth/
│   ├── LogoutController.php      # Unified logout multi-guard
│   ├── MasyarakatLoginController.php
│   ├── PetugasLoginController.php
│   └── RegisterController.php
├── DashboardController.php       # Dashboard admin
└── LelangPublicController.php    # Halaman publik

resources/views/
├── layouts/
│   ├── admin.blade.php           # Layout admin (sidebar + navbar)
│   └── guest.blade.php           # Layout publik
├── auth/
│   ├── login.blade.php
│   ├── petugas-login.blade.php
│   └── register.blade.php
├── admin/
│   ├── dashboard.blade.php
│   ├── barang/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── lelang/
│   │   ├── index.blade.php
│   │   └── create.blade.php
│   └── laporan/
│       └── index.blade.php
├── lelang/
│   ├── index.blade.php
│   └── show.blade.php
└── components/
    ├── ⚡lelang-list.blade.php    # Livewire SFC
    └── ⚡lelang-detail.blade.php  # Livewire SFC
```

---

## 🧪 Data Seeder

Seeder akan mengisi data contoh sebagai berikut:

| Tabel | Jumlah | Detail |
|---|---|---|
| `tb_level` | 2 | `administrator`, `petugas` |
| `tb_petugas` | 2 | `admin` (level 1), `petugas1` (level 2) |
| `tb_masyarakat` | 5 | Budi, Siti, Ahmad, Dewi, Rudi |
| `tb_barang` | 3 | Vespa Sprint 1968, Lukisan Affandi, Polygon Xtrada 6 |
| `tb_lelang` | 2 | 1 ditutup (Vespa), 1 dibuka (Lukisan) |
| `history_lelang` | 8 | 5 bid untuk lelang 1, 3 bid untuk lelang 2 |

---

## 🛠️ Fitur Unggulan

- ✅ **Multi-Autentikasi Manual** — Dua guard terpisah (`web` untuk masyarakat, `petugas` untuk petugas) tanpa Breeze/Jetstream
- ✅ **Middleware Role** — Pembatasan akses berdasarkan level petugas
- ✅ **CRUD Barang** — Manajemen data barang dengan validasi
- ✅ **Manajemen Lelang** — Buka & tutup lelang oleh petugas
- ✅ **Live Bidding** — Penawaran real-time dengan polling otomatis
- ✅ **Race Condition Protection** — DB Transaction + `lockForUpdate`
- ✅ **SweetAlert2** — Konfirmasi interaktif untuk aksi penting
- ✅ **Laporan Lelang** — Data lelang selesai dengan informasi pemenang
- ✅ **Unified Logout** — Single endpoint logout untuk kedua guard

---

## ⚙️ Perintah Berguna

```bash
# Reset database dan seed ulang
php artisan migrate:fresh --seed

# Hanya seed ulang (tanpa reset)
php artisan db:seed

# Clear cache
php artisan view:clear
php artisan cache:clear

# Lihat daftar route
php artisan route:list

# Akses Tinker (REPL)
php artisan tinker
```

---

## 📄 Lisensi

Proyek ini dikembangkan untuk keperluan **tugas akademik / pembelajaran**.  
Dibangun dengan ❤️ menggunakan Laravel.