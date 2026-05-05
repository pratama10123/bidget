# 🏆 Sistem Lelang Online

Aplikasi **Sistem Lelang Online** berbasis web yang dibangun menggunakan **Laravel 13**, **Livewire 4**, dan **Bootstrap 5**. Aplikasi ini memungkinkan masyarakat untuk mengikuti lelang barang secara *real-time* serta petugas untuk mengelola barang, lelang, petugas, dan laporan dengan pemisahan hak akses berdasarkan level.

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

### 5. Buat symlink storage

```bash
php artisan storage:link
```

### 6. Jalankan migrasi & seeder

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat seluruh tabel (6 tabel utama + tabel pendukung)
- Menambah kolom `gambar` pada tabel `tb_barang`
- Mengisi data awal: level, petugas, barang, masyarakat, lelang, dan riwayat penawaran

### 7. Jalankan server

```bash
php artisan serve
```

Akses aplikasi di **http://localhost:8000**

---

## 👤 Akun Testing

| Role | Username | Password |
|---|---|---|
| **Administrator** | `admin` | `password` |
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
| 4 | `tb_barang` | `id_barang` (bigIncrements) | Data barang yang dilelang, memiliki kolom `gambar` |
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

Semua route `/admin` membutuhkan middleware `auth:petugas`.  
Route tertentu dibatasi lebih lanjut dengan middleware `role:administrator` atau `role:petugas`.

| Method | URI | Name | Middleware Role | Keterangan |
|---|---|---|---|---|
| GET | `/petugas/login` | `petugas.login` | — | Form login petugas |
| POST | `/petugas/login` | — | — | Proses login petugas |
| POST | `/petugas/logout` | `petugas.logout` | `auth:petugas` | Logout petugas |
| GET | `/admin` | `admin.dashboard` | — | Dashboard (semua level) |
| GET | `/admin/barang` | `admin.barang.index` | — | CRUD Barang (semua level) |
| GET | `/admin/barang/create` | `admin.barang.create` | — | — |
| POST | `/admin/barang` | `admin.barang.store` | — | — |
| GET | `/admin/barang/{id}/edit` | `admin.barang.edit` | — | — |
| PUT | `/admin/barang/{id}` | `admin.barang.update` | — | — |
| DELETE | `/admin/barang/{id}` | `admin.barang.destroy` | — | — |
| GET | `/admin/petugas` | `admin.petugas.index` | `administrator` | CRUD Petugas (admin only) |
| GET | `/admin/petugas/create` | `admin.petugas.create` | `administrator` | — |
| POST | `/admin/petugas` | `admin.petugas.store` | `administrator` | — |
| GET | `/admin/petugas/{id}/edit` | `admin.petugas.edit` | `administrator` | — |
| PUT | `/admin/petugas/{id}` | `admin.petugas.update` | `administrator` | — |
| DELETE | `/admin/petugas/{id}` | `admin.petugas.destroy` | `administrator` | — |
| GET | `/admin/lelang` | `admin.lelang.index` | `petugas` | Manajemen lelang (petugas only) |
| GET | `/admin/lelang/create` | `admin.lelang.create` | `petugas` | Form buka lelang |
| POST | `/admin/lelang` | `admin.lelang.store` | `petugas` | Proses buka lelang |
| POST | `/admin/lelang/{id}/tutup` | `admin.lelang.tutup` | `petugas` | Tutup lelang |
| GET | `/admin/laporan` | `admin.laporan.index` | — | Laporan lelang selesai (semua level) |

---

## 🛡️ Sistem Role & Hak Akses

### Pemisahan Hak Akses

| Fitur | Administrator | Petugas |
|---|---|---|
| Dashboard | ✅ | ✅ |
| Kelola Barang (CRUD + Gambar) | ✅ | ✅ |
| Kelola Petugas (CRUD) | ✅ | ❌ |
| Buka/Tutup Lelang | ❌ | ✅ |
| Lihat Laporan | ✅ | ✅ |

### Middleware CheckRole

- Alias: `role` (didafarkan di `bootstrap/app.php`)
- Parameter: `role:administrator` atau `role:petugas`
- Mengecek `auth('petugas')->user()->level->level` sesuai parameter

### Sidebar Dinamis

Sidebar di `layouts/admin.blade.php` menyesuaikan menu berdasarkan level:

- **Administrator:** Dashboard, Barang, **Petugas**, Laporan
- **Petugas:** Dashboard, Barang, **Lelang**, Laporan

---

## 📦 Komponen Livewire

### `⚡lelang-list` — Daftar Lelang Publik

- Menampilkan grid kartu barang yang sedang dilelang (`status = 'dibuka'`)
- Setiap kartu: gambar barang (`gambarUrl()`), nama barang, jumlah tawaran, harga akhir, tombol "Lihat Detail"
- **Auto-polling setiap 10 detik** (`wire:poll.10s`)

### `⚡lelang-detail` — Detail & Bidding

- Menampilkan detail barang (termasuk gambar via `gambarUrl()`), harga saat ini, dan deskripsi
- **Polling 10 detik** untuk update harga dan status otomatis
- Form input penawaran dengan `wire:model`
- **DB Transaction + row lock** (`lockForUpdate`) untuk mencegah *race condition*
- Tombol submit dengan loading state (`wire:loading`)
- Tabel riwayat penawaran
- Jika lelang ditutup → form disembunyikan, tampilkan pesan "Lelang telah ditutup"

---

## 🖼️ Fitur Gambar Barang

Setiap barang dapat memiliki satu gambar yang diunggah saat tambah atau edit.

### Upload & Validasi

- **Field:** `gambar` (nullable)
- **Format:** `jpeg`, `png`, `jpg`, `gif`, `webp`
- **Ukuran maksimal:** 2 MB
- **Penyimpanan:** `storage/app/public/barang/`

### Model `Barang`

| Method | Keterangan |
|---|---|
| `gambarUrl()` | Mengembalikan URL lengkap gambar (`asset('storage/...')`) atau placeholder `images/placeholder.jpg` jika kosong |

### Controller `BarangController`

| Method | Perilaku |
|---|---|
| `store()` | Validasi gambar opsional; upload ke `barang/`, simpan path ke DB |
| `update()` | Jika ada file baru → hapus file lama dulu, lalu upload yang baru. Jika tidak ada, biarkan kolom tetap |
| `destroy()` | Hapus file fisik dari storage sebelum menghapus record |

### Alur di View

- **create.blade.php** — Form dengan `enctype="multipart/form-data"`, input file
- **edit.blade.php** — Form `enctype`, input file, pratinjau gambar lama menggunakan `$barang->gambarUrl()`
- **index.blade.php** — Kolom **Gambar** dengan thumbnail `60×60` (`object-fit: cover`)
- **Halaman publik (Livewire)** — Gambar ditampilkan dari `$lelang->barang->gambarUrl()`

---

## 🛡️ Middleware

| Middleware | Alias | Fungsi |
|---|---|---|
| `auth:web` | — | Autentikasi guard masyarakat |
| `auth:petugas` | — | Autentikasi guard petugas |
| `guest:web` | — | Redirect jika sudah login masyarakat |
| `guest:petugas` | — | Redirect jika sudah login petugas |
| `CheckRole` | `role` | Cek level petugas (`administrator` / `petugas`) |

---

## 📁 Struktur Direktori (Controllers & Views)

```
app/Http/Controllers/
├── Admin/
│   ├── BarangController.php      # CRUD Barang + upload/hapus gambar
│   ├── LelangController.php      # Manajemen lelang — buka/tutup (petugas only)
│   ├── LaporanController.php     # Laporan lelang selesai (semua level)
│   └── PetugasController.php     # CRUD Petugas (administrator only)
├── Auth/
│   ├── LogoutController.php      # Unified logout multi-guard
│   ├── MasyarakatLoginController.php
│   ├── PetugasLoginController.php
│   └── RegisterController.php
├── DashboardController.php       # Dashboard admin (semua level)
└── LelangPublicController.php    # Halaman publik

resources/views/
├── layouts/
│   ├── admin.blade.php           # Layout admin (sidebar dinamis berdasarkan level)
│   └── guest.blade.php           # Layout publik
├── auth/
│   ├── login.blade.php
│   ├── petugas-login.blade.php
│   └── register.blade.php
├── admin/
│   ├── dashboard.blade.php
│   ├── barang/
│   │   ├── index.blade.php       # Tabel barang + thumbnail gambar
│   │   ├── create.blade.php      # Form tambah + upload gambar
│   │   └── edit.blade.php        # Form edit + upload/pratinjau gambar
│   ├── petugas/
│   │   ├── index.blade.php       # Tabel data petugas
│   │   ├── create.blade.php      # Form tambah petugas
│   │   └── edit.blade.php        # Form edit petugas (password opsional)
│   ├── lelang/
│   │   ├── index.blade.php
│   │   └── create.blade.php
│   └── laporan/
│       └── index.blade.php
├── lelang/
│   ├── index.blade.php
│   └── show.blade.php
└── components/
    ├── ⚡lelang-list.blade.php    # Livewire SFC — tampilkan gambar barang
    └── ⚡lelang-detail.blade.php  # Livewire SFC — tampilkan gambar barang
```

---

## 🧪 Data Seeder

Seeder akan mengisi data contoh sebagai berikut:

| Tabel | Jumlah | Detail |
|---|---|---|
| `tb_level` | 2 | `administrator`, `petugas` |
| `tb_petugas` | 2 | `admin` (administrator), `petugas1` (petugas) |
| `tb_masyarakat` | 5 | Budi, Siti, Ahmad, Dewi, Rudi |
| `tb_barang` | 3 | Vespa Sprint 1968, Lukisan Affandi, Polygon Xtrada 6 |
| `tb_lelang` | 2 | 1 ditutup (Vespa), 1 dibuka (Lukisan) |
| `history_lelang` | 8 | 5 bid untuk lelang 1, 3 bid untuk lelang 2 |

---

## 🛠️ Fitur Unggulan

- ✅ **Multi-Autentikasi Manual** — Dua guard terpisah (`web` untuk masyarakat, `petugas` untuk petugas) tanpa Breeze/Jetstream
- ✅ **Pemisahan Role Administrator & Petugas** — Hak akses berbeda untuk CRUD petugas, manajemen lelang, dan laporan
- ✅ **Middleware Role Spesifik** — Parameter tunggal `role:administrator` / `role:petugas`
- ✅ **Sidebar Dinamis** — Menu menyesuaikan level user yang login
- ✅ **Upload Gambar Barang** — Upload, pratinjau, dan hapus otomatis file gambar pada CRUD barang
- ✅ **CRUD Barang** — Manajemen data barang dengan validasi dan upload gambar
- ✅ **CRUD Petugas** — Manajemen data petugas oleh administrator (dengan proteksi hapus jika lelang aktif)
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

# Buat symlink storage (wajib untuk akses gambar)
php artisan storage:link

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