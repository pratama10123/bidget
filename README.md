Berikut dokumentasi yang telah diperbarui secara lengkap tanpa ada bagian yang disingkat, serta dilengkapi diagram ASCII untuk memperjelas alur.

---

# 🏆 Sistem Lelang Online

Aplikasi **Sistem Lelang Online** berbasis web yang dibangun menggunakan **Laravel 13**, **Livewire 4**, dan **Bootstrap 5**. Aplikasi ini memungkinkan masyarakat untuk mengikuti lelang barang secara *real-time* serta petugas untuk mengelola barang, lelang, petugas, laporan, dan transaksi pemenang. Sistem dilengkapi notifikasi email otomatis, verifikasi pembayaran manual, dan mekanisme blokir akun bagi pemenang yang tidak menyelesaikan pembayaran tepat waktu.

---

## 🔧 Persyaratan Sistem

- PHP ^8.3
- Composer
- Database: MySQL / MariaDB / SQLite
- Node.js & NPM (untuk Vite/asset building — opsional)
- Mail server / layanan SMTP (untuk pengiriman notifikasi email)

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

Sesuaikan konfigurasi database dan **pengaturan email** di `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siswa
DB_USERNAME=root
DB_PASSWORD=

# Konfigurasi Email (contoh untuk Mailtrap / SMTP lokal)
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="lelang@example.com"
MAIL_FROM_NAME="Sistem Lelang"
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
- Membuat seluruh tabel (8 tabel + tabel pendukung)
- Menambah kolom `gambar` pada tabel `tb_barang`
- Menambah kolom `is_blocked` dan `blocked_at` pada `tb_masyarakat`
- Mengisi data awal: level, petugas, barang, masyarakat, lelang, riwayat penawaran, dan transaksi

### 7. Jadwalkan cron job (untuk notifikasi otomatis)

Tambahkan perintah scheduler Laravel ke crontab server:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### 8. Jalankan server

```bash
php artisan serve
```

Akses aplikasi di **http://localhost:8000**

---

## 👤 Akun Testing

| Role | Username | Password | Email |
|---|---|---|---|
| **Administrator** | `admin` | `password` | — |
| **Petugas** | `petugas1` | `petugas1` | — |
| **Masyarakat (Budi)** | `budi` | `password` | `budi@example.com` |
| **Masyarakat (Siti)** | `siti` | `password` | `siti@example.com` |
| **Masyarakat (Ahmad)** | `ahmad` | `password` | `ahmad@example.com` |
| **Masyarakat (Dewi)** | `dewi` | `password` | `dewi@example.com` |
| **Masyarakat (Rudi)** | `rudi` | `password` | `rudi@example.com` |

---

## 📂 Struktur Database

### Tabel Utama

| No | Tabel | Primary Key | Keterangan |
|---|---|---|---|
| 1 | `tb_level` | `id_level` (tinyIncrements) | Level petugas: `administrator`, `petugas` |
| 2 | `tb_petugas` | `id_petugas` (integer) | Data petugas dengan relasi ke `tb_level` |
| 3 | `tb_masyarakat` | `id_user` (bigIncrements) | Data masyarakat, memiliki `is_blocked` & `blocked_at` |
| 4 | `tb_barang` | `id_barang` (bigIncrements) | Data barang yang dilelang, memiliki kolom `gambar` |
| 5 | `tb_lelang` | `id_lelang` (bigIncrements) | Data sesi lelang (status: `dibuka`/`ditutup`) |
| 6 | `history_lelang` | `id_history` (bigIncrements) | Riwayat penawaran harga |
| 7 | `tb_transaksi` | `id_transaksi` (bigIncrements) | Transaksi pembayaran pemenang lelang |
| 8 | `tb_email_logs` | `id_log` (bigIncrements) | Log pengiriman email notifikasi |

### Relasi Antar Tabel

```
tb_level (1) ──< (N) tb_petugas
tb_barang (1) ──< (N) tb_lelang
tb_masyarakat (1) ──< (N) tb_lelang (pemenang)
tb_petugas (1) ──< (N) tb_lelang (petugas pembuka)

tb_lelang (1) ──< (N) history_lelang
tb_barang (1) ──< (N) history_lelang
tb_masyarakat (1) ──< (N) history_lelang (penawar)

tb_lelang (1) ──< (1) tb_transaksi
tb_masyarakat (1) ──< (N) tb_transaksi
tb_petugas (1) ──< (N) tb_transaksi (verified_by)

tb_transaksi (1) ──< (N) tb_email_logs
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
| GET | `/register` | `register` | Form registrasi masyarakat (meminta **email**) |
| POST | `/register` | — | Proses registrasi |
| POST | `/logout` | `logout` | Logout masyarakat |

### Halaman Masyarakat (setelah login)

Middleware: `auth:web` + `not.blocked` (akun yang diblokir tidak dapat mengakses)

| Method | URI | Name | Keterangan |
|---|---|---|---|
| GET | `/transaksi` | `transaksi.index` | Daftar transaksi saya |
| GET | `/transaksi/{id}` | `transaksi.show` | Detail transaksi & upload bukti bayar |
| POST | `/transaksi/{id}/upload-proof` | `transaksi.upload-proof` | Upload bukti transfer |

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
| GET | `/admin/barang/create` | `admin.barang.create` | — | Form tambah barang |
| POST | `/admin/barang` | `admin.barang.store` | — | Simpan barang baru |
| GET | `/admin/barang/{id}/edit` | `admin.barang.edit` | — | Form edit barang |
| PUT | `/admin/barang/{id}` | `admin.barang.update` | — | Update barang |
| DELETE | `/admin/barang/{id}` | `admin.barang.destroy` | — | Hapus barang |
| GET | `/admin/petugas` | `admin.petugas.index` | `administrator` | CRUD Petugas (admin only) |
| GET | `/admin/petugas/create` | `admin.petugas.create` | `administrator` | Form tambah petugas |
| POST | `/admin/petugas` | `admin.petugas.store` | `administrator` | Simpan petugas baru |
| GET | `/admin/petugas/{id}/edit` | `admin.petugas.edit` | `administrator` | Form edit petugas |
| PUT | `/admin/petugas/{id}` | `admin.petugas.update` | `administrator` | Update petugas |
| DELETE | `/admin/petugas/{id}` | `admin.petugas.destroy` | `administrator` | Hapus petugas |
| GET | `/admin/lelang` | `admin.lelang.index` | `petugas` | Manajemen lelang (petugas only) |
| GET | `/admin/lelang/create` | `admin.lelang.create` | `petugas` | Form buka lelang |
| POST | `/admin/lelang` | `admin.lelang.store` | `petugas` | Proses buka lelang |
| POST | `/admin/lelang/{id}/tutup` | `admin.lelang.tutup` | `petugas` | Tutup lelang |
| GET | `/admin/laporan` | `admin.laporan.index` | — | Laporan lelang selesai (semua level) |
| GET | `/admin/transaksi` | `admin.transaksi.index` | — | Daftar semua transaksi |
| GET | `/admin/transaksi/{id}` | `admin.transaksi.show` | — | Detail transaksi |
| POST | `/admin/transaksi/{id}/verify` | `admin.transaksi.verify` | — | Verifikasi pembayaran |
| POST | `/admin/transaksi/{id}/reject` | `admin.transaksi.reject` | — | Tolak bukti bayar |
| POST | `/admin/transaksi/{id}/unblock` | `admin.transaksi.unblock` | — | Buka blokir user |
| GET | `/admin/users/blocked` | `admin.users.blocked` | `administrator` | Daftar user terblokir |
| POST | `/admin/users/{id}/unblock` | `admin.users.unblock` | `administrator` | Buka blokir user |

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
| Kelola Transaksi (lihat, verifikasi, tolak) | ✅ | ✅ |
| Kelola User Terblokir (buka blokir) | ✅ | ❌ |

### Middleware CheckRole

- Alias: `role` (didaftarkan di `bootstrap/app.php`)
- Parameter: `role:administrator` atau `role:petugas`
- Mengecek `auth('petugas')->user()->level->level` sesuai parameter

### Middleware CheckMasyarakatBlocked

- Alias: `not.blocked`
- Diterapkan pada route masyarakat yang memerlukan status akun aktif
- Jika user diblokir, otomatis logout dan redirect ke login dengan pesan peringatan

---

## 📧 Sistem Notifikasi Email

Setiap kali lelang ditutup, sistem secara otomatis mengirimkan email kepada pemenang melalui queue. Seluruh email menggunakan template Markdown dan dicatat di `tb_email_logs`.

| Email | Trigger | Penerima |
|---|---|---|
| **WinnerNotification** | Petugas menutup lelang | Pemenang lelang |
| **PaymentReminder** | 6 jam sebelum deadline (via scheduler) | Pemenang yang belum bayar |
| **PaymentSuccessConfirmation** | Petugas verifikasi pembayaran | Pemenang |
| **AccountBlockedNotification** | Transaksi expired (via scheduler) | Pemenang yang tidak bayar |
| **AccountUnblockedNotification** | Admin membuka blokir manual | User yang dibuka blokirnya |

### Alur Notifikasi & Transaksi (Diagram ASCII)

```
+-------------------+
| Petugas menutup   |
| lelang            |
+--------+----------+
         |
         v
+--------+----------+
| Sistem mencari    |
| pemenang (bid     |
| tertinggi)        |
+--------+----------+
         |
         v
+--------+----------+
| Buat transaksi    |
| status: pending   |
| deadline: +24 jam |
+--------+----------+
         |
         v
+--------+----------+
| Kirim email       |
| "WinnerNotification" |
| ke pemenang       |
+--------+----------+
         |
         v
+--------+------------------------------------+
| Pemenang menerima email & melihat transaksi |
+-----+-----------------+--------------------+
      |                 |
      | (bayar)         | (tidak bayar)
      v                 v
+-----+-----------+   +---------------------------+
| Upload bukti    |   | Waktu berjalan...         |
| transfer        |   | Scheduler:               |
+-----+-----------+   | - payment:send-reminder  |
      |               |   (6 jam sebelum deadline)|
      v               | - payment:check-expired  |
+-----+-----------+   |   (setiap 30 menit)      |
| Petugas         |   +---------------------------+
| verifikasi      |               |
+-----+-----------+               v
      |               +-----------+-----------+
      v               | Deadline tercapai,    |
+-----+-----------+   | transaksi expired     |
| Status: paid    |   +-----------+-----------+
| Kirim email     |               |
| "PaymentSuccess |               v
| Confirmation"   |   +-----------+-----------+
+-----------------+   | Blokir akun pemenang  |
                      | Kirim email           |
                      | "AccountBlocked"      |
                      +-----------+-----------+
                                  |
                                  v
                      +-----------+-----------+
                      | Admin dapat membuka   |
                      | blokir manual via     |
                      | panel User Terblokir  |
                      +-----------------------+
```

---

## ⏱️ Proses Transaksi & Blokir Otomatis

1. Petugas **menutup lelang** → transaksi dibuat, email pemenang dikirim, batas waktu 24 jam.
2. Pemenang melihat detail transaksi, mentransfer sesuai nominal, dan **upload bukti**.
3. Petugas memverifikasi bukti → transaksi **lunas**, email konfirmasi dikirim.
4. Jika dalam 24 jam belum ada pembayaran:
   - Transaksi otomatis menjadi `expired`
   - Akun pemenang **diblokir** (`is_blocked = true`)
   - Email pemberitahuan blokir dikirim
5. Admin dapat **membuka blokir** secara manual dari panel User Terblokir.

**Command Scheduler:**
- `payment:check-expired` – setiap 30 menit, memeriksa dan memproses transaksi yang melewati deadline.
- `payment:send-reminder` – setiap jam, mengirim pengingat kepada transaksi yang mendekati deadline (6 jam tersisa).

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
| `CheckMasyarakatBlocked` | `not.blocked` | Cegah akses jika akun masyarakat diblokir |

---

## 📁 Struktur Direktori (Controllers & Views)

```
app/Http/Controllers/
├── Admin/
│   ├── BarangController.php      # CRUD Barang + upload/hapus gambar
│   ├── LelangController.php      # Manajemen lelang — buka/tutup (petugas only)
│   │                              #   Method tutup() membuat transaksi & mengirim email
│   ├── LaporanController.php     # Laporan lelang selesai (semua level)
│   ├── PetugasController.php     # CRUD Petugas (administrator only)
│   ├── AdminTransaksiController.php  # Verifikasi pembayaran, tolak bukti, unblock user
│   └── AdminUserController.php       # Daftar user terblokir & buka blokir
├── Auth/
│   ├── LogoutController.php      # Unified logout multi-guard
│   ├── MasyarakatLoginController.php
│   ├── PetugasLoginController.php
│   └── RegisterController.php    # Validasi email wajib
├── DashboardController.php       # Dashboard admin (semua level)
├── LelangPublicController.php    # Halaman publik
└── TransaksiController.php       # Halaman transaksi masyarakat (index, show, upload bukti)

resources/views/
├── layouts/
│   ├── admin.blade.php           # Layout admin (sidebar dinamis + menu Transaksi & User Terblokir)
│   └── guest.blade.php           # Layout publik
├── auth/
│   ├── login.blade.php
│   ├── petugas-login.blade.php
│   └── register.blade.php        # Field email (menggantikan no.telp)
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
│   ├── laporan/
│   │   └── index.blade.php
│   ├── transaksi/
│   │   ├── index.blade.php       # Tabel transaksi + filter status
│   │   └── show.blade.php        # Detail transaksi, tombol verifikasi/tolak/unblock
│   └── users/
│       └── blocked.blade.php     # Tabel user terblokir
├── lelang/
│   ├── index.blade.php
│   └── show.blade.php
├── transaksi/                    # (folder baru)
│   ├── index.blade.php           # Daftar transaksi user
│   └── show.blade.php            # Detail transaksi, petunjuk bayar & upload bukti
├── components/
│   ├── ⚡lelang-list.blade.php    # Livewire SFC — tampilkan gambar barang
│   └── ⚡lelang-detail.blade.php  # Livewire SFC — tampilkan gambar barang
└── emails/                       # (folder baru)
    ├── winner-notification.blade.php
    ├── payment-reminder.blade.php
    ├── payment-success.blade.php
    └── account-blocked.blade.php
```

---

## 🧪 Data Seeder

Seeder akan mengisi data contoh sebagai berikut:

| Tabel | Jumlah | Detail |
|---|---|---|
| `tb_level` | 2 | `administrator`, `petugas` |
| `tb_petugas` | 2 | `admin` (administrator), `petugas1` (petugas) |
| `tb_masyarakat` | 5 | Budi, Siti, Ahmad, Dewi, Rudi (masing-masing dengan email) |
| `tb_barang` | 3 | Vespa Sprint 1968, Lukisan Affandi, Polygon Xtrada 6 |
| `tb_lelang` | 2 | 1 ditutup (Vespa), 1 dibuka (Lukisan) |
| `history_lelang` | 8 | 5 bid untuk lelang 1, 3 bid untuk lelang 2 |
| `tb_transaksi` | 1 | Transaksi otomatis untuk lelang Vespa (pemenang: Budi) |

---

## 🛠️ Fitur Unggulan

- ✅ **Multi-Autentikasi Manual** — Dua guard terpisah (`web` untuk masyarakat, `petugas` untuk petugas) tanpa Breeze/Jetstream
- ✅ **Pemisahan Role Administrator & Petugas** — Hak akses berbeda untuk CRUD petugas, manajemen lelang, dan laporan
- ✅ **Middleware Role Spesifik** — Parameter tunggal `role:administrator` / `role:petugas`
- ✅ **Sidebar Dinamis** — Menu menyesuaikan level user yang login
- ✅ **Upload Gambar Barang** — Upload, pratinjau, dan hapus otomatis file gambar pada CRUD barang
- ✅ **Live Bidding** — Penawaran real-time dengan polling otomatis
- ✅ **Race Condition Protection** — DB Transaction + `lockForUpdate`
- ✅ **Notifikasi Email Pemenang** — Otomatis kirim email saat lelang ditutup
- ✅ **Sistem Pembayaran Manual** — Pemenang upload bukti transfer, petugas verifikasi
- ✅ **Pengingat Pembayaran Otomatis** — Reminder 6 jam sebelum deadline via scheduler
- ✅ **Blokir Akun Otomatis** — Akun pemenang diblokir jika tidak membayar dalam 24 jam
- ✅ **Log Pengiriman Email** — Semua email tercatat di `tb_email_logs`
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

# Jalankan penjadwalan otomatis (untuk development, tanpa cron)
php artisan schedule:work

# Cek transaksi expired secara manual
php artisan payment:check-expired

# Kirim pengingat manual
php artisan payment:send-reminder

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
