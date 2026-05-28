Berikut dokumentasi yang telah diperbarui secara lengkap tanpa ada bagian yang disingkat, serta dilengkapi diagram ASCII untuk memperjelas alur.

---

# 🏆 Sistem Lelang Online

Aplikasi **Sistem Lelang Online** berbasis web yang dibangun menggunakan **Laravel 13**, **Livewire 4**, dan **Bootstrap 5**. Aplikasi ini memungkinkan masyarakat untuk mengikuti lelang barang secara *real-time* serta petugas untuk mengelola barang, lelang, petugas, laporan, dan transaksi pemenang. Pembayaran terintegrasi dengan **Midtrans Snap** secara otomatis — pemenang langsung diarahkan ke halaman pembayaran Midtrans melalui link di email, tanpa perlu upload bukti transfer manual. Dilengkapi notifikasi email, mekanisme blokir akun otomatis, dan backup database.

---

## 🔧 Persyaratan Sistem

- PHP ^8.3
- Composer
- Database: MySQL / MariaDB / SQLite
- Mail server / layanan SMTP (untuk pengiriman notifikasi email)
- Akun [Midtrans Dashboard](https://dashboard.midtrans.com) (Sandbox)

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

# Konfigurasi Midtrans (Sandbox)
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

> Dapatkan Server Key & Client Key dari [Midtrans Dashboard](https://dashboard.midtrans.com) → pilih environment **Sandbox**.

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
- Menambah kolom `order_id` (unique) dan `snap_token` pada `tb_transaksi`, mengubah enum status menjadi `pending`/`paid`/`failed`
- Mengisi data awal: level, petugas, barang, masyarakat, lelang, riwayat penawaran, dan transaksi

### 7. Jalankan server

Karena sistem **tidak menggunakan job queue** (email dikirim langsung via `send()`), Anda cukup menjalankan development server:

```bash
php artisan serve
```

Akses aplikasi di **http://localhost:8000**

---

## 👤 Akun Testing

| Role | Username | Password | Email |
|---|---|---|---|
| **Administrator** | `admin` | `password` | — |
| **Petugas** | `petugas1` | `password` | — |
| **Masyarakat (Budi)** | `budi` | `password` | `budi@example.com` |
| **Masyarakat (Siti)** | `siti` | `password` | `siti@example.com` |
| **Masyarakat (Ahmad)** | `ahmad` | `password` | `ahmad@example.com` |
| **Masyarakat (Dewi)** | `dewi` | `password` | `dewi@example.com` |
| **Masyarakat (Rudi)** | `rudi` | `password` | `rudi@example.com` |
| **Masyarakat (pratama)** | `pratama` | `password` | `pratama27649@gmail.com` |

> 📁 File `data-user.txt` berisi daftar lengkap semua akun yang terdaftar.

---

## 📂 Struktur Database
lokasi db hasil ekspor: `database/backup-lelang.sql`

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
| GET | `/payment/checkout/{snap_token}` | `payment.checkout` | Redirect ke halaman Midtrans |
| GET | `/payment/success` | `payment.success` | Halaman sukses (update status jadi paid) |
| GET | `/payment/failed` | `payment.failed` | Halaman gagal pembayaran |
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

Setiap kali lelang ditutup, sistem secara otomatis mengirimkan email kepada pemenang secara **sinkron** (`send()`). Seluruh email menggunakan template Markdown dan dicatat di `tb_email_logs`. Pengiriman dilakukan langsung tanpa antrian (tanpa queue).

| Email | Trigger | Penerima |
|---|---|---|
| **WinnerNotification** | Petugas menutup lelang (via Midtrans) | Pemenang lelang |
| **PaymentSuccessConfirmation** | Midtrans redirect back sukses | Pemenang |
| **AccountBlockedNotification** | Transaksi failed via scheduler | Pemenang yang tidak bayar |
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
| Panggil Midtrans  |
| Snap API          |
| - order_id        |
| - gross_amount    |
| - customer_detail |
| - callbacks.finish|
+--------+----------+
         |
         v
+--------+----------+
| Dapat snap_token  |
| & redirect_url    |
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
| "WinnerNotification"|
| berisi redirect_url|
| Midtrans langsung |
| (via send)        |
+--------+----------+
         |
         v
+--------+------------------------------------+
| Pemenang buka email & klik link Midtrans   |
+-----+-----------------+--------------------+
      |                 |
      | (bayar)         | (batal/gagal)
      v                 v
+-----+-----------+   +---------------------------+
| Redirect ke     |   | Redirect ke               |
| /payment/success|   | /payment/failed           |
| ?order_id=...   |   | ?order_id=...             |
+-----+-----------+   +---------------------------+
      |
      v
+-----+-----------+
| Status: paid    |
| paid_at: now()  |
+-----------------+
```

---

## ⏱️ Proses Transaksi & Blokir Otomatis

1. Petugas **menutup lelang** → Midtrans Snap API dipanggil, transaksi dibuat, email berisi **link redirect Midtrans** dikirim langsung ke pemenang.
2. Pemenang klik link di email → diarahkan ke halaman pembayaran Midtrans.
3. Setelah bayar sukses → Midtrans redirect ke `/payment/success?order_id=...` → status transaksi otomatis **paid**.
4. Jika pemenang tidak membayar dalam 24 jam:
   - Scheduler `payment:check-expired` mengubah status transaksi menjadi `failed`
   - Akun pemenang **diblokir** (`is_blocked = true`)
   - Email pemberitahuan blokir dikirim
5. Admin dapat **membuka blokir** secara manual dari panel User Terblokir.

**Command Scheduler:**
- `payment:check-expired` – setiap 30 menit, memeriksa dan memproses transaksi yang melewati deadline (status jadi `failed`, user diblokir).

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
├── PaymentController.php          # Midtrans checkout, success, failed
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
├── payment/
│   ├── success.blade.php         # Halaman sukses bayar Midtrans
│   └── failed.blade.php          # Halaman gagal bayar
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

## 💳 Integrasi Midtrans (Pembayaran Otomatis)

Mulai **25 Mei 2026**, sistem telah diintegrasikan dengan **Midtrans Snap** untuk pembayaran otomatis menggantikan sistem upload bukti transfer manual. Berikut detail perubahan dan cara kerjanya:

### ✨ Perubahan yang Dilakukan

| Area | Sebelum | Sesudah |
|------|---------|---------|
| **Pembayaran** | Upload bukti transfer → verifikasi petugas | Bayar langsung via Midtrans (CC, Virtual Account, dll) |
| **Notifikasi** | Email berisi link halaman detail transaksi | Email berisi **link redirect langsung** ke halaman Midtrans |
| **Update Status** | Petugas verifikasi manual → status `paid` | Otomatis `paid` saat Midtrans redirect balik |
| **Tabel `tb_transaksi`** | Kolom `payment_link`, status `expired`/`cancelled` | Kolom `order_id` (unique), `snap_token`, status `pending`/`paid`/`failed` |
| **Pengiriman Email** | `queue()` via job queue | `send()` langsung (tanpa queue/cron) |

### 📁 File Baru

| File | Fungsi |
|------|--------|
| `database/migrations/2025_06_01_000001_add_midtrans_columns_to_transaksi.php` | Migrasi: tambah kolom `order_id` (unique), `snap_token`, ubah enum status |
| `config/midtrans.php` | Konfigurasi Midtrans (server key, client key, environment) |
| `app/Http/Controllers/PaymentController.php` | 3 method: `checkout`, `success`, `failed` |
| `resources/views/payment/success.blade.php` | Halaman sukses setelah bayar Midtrans |
| `resources/views/payment/failed.blade.php` | Halaman gagal pembayaran |

### 📝 File yang Dimodifikasi

| File | Perubahan |
|------|-----------|
| `app/Http/Controllers/Admin/LelangController.php` | Method `tutup()`: panggil Midtrans Snap API, simpan `order_id` + `snap_token`, kirim `redirect_url` via email |
| `app/Models/Transaksi.php` | Tambah `order_id`, `snap_token` ke `$fillable`; hapus method `markAsExpired()` |
| `app/Mail/WinnerNotification.php` | Hapus `Queueable` trait (pakai `send()` langsung) |
| `resources/views/emails/winner-notification.blade.php` | Button link mengarah ke URL redirect Midtrans |
| `routes/web.php` | Tambah 3 route publik: `/payment/checkout`, `/payment/success`, `/payment/failed` |

### 🔄 Alur Pembayaran Midtrans

```
Petugas tutup lelang
    │
    ▼
LelangController@tutup()
    │  ├─ Generate order_id: "LELANG-{id}-{timestamp}"
    │  ├─ Panggil Midtrans Snap API → dapat snap_token & redirect_url
    │  ├─ Simpan order_id, snap_token ke tb_transaksi
    │  └─ Kirim email ke pemenang berisi LINK REDIRECT MIDTRANS
    ▼
Pemenang buka email → klik link
    │
    ▼
https://app.sandbox.midtrans.com/snap/v1/transactions/{token}/redirect
    │
    ▼
Halaman Pembayaran Midtrans (pilih metode: CC, VA, dll)
    │  ├─ [SUCCESS] → redirect ke /payment/success?order_id=...
    │  │               → PaymentController@success()
    │  │               → update status = paid, paid_at = now
    │  │
    │  └─ [FAILED/CANCEL] → redirect ke /payment/failed?order_id=...
    │                      → PaymentController@failed()
    │                      → tampilkan halaman gagal
```

### ⚙️ Konfigurasi .env

Tambahkan ke file `.env` Anda:

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

Dapatkan Server Key & Client Key dari [Midtrans Dashboard](https://dashboard.midtrans.com) → pilih environment **Sandbox**.

### 🚀 Cara Menjalankan Server

Karena sistem sekarang tidak lagi menggunakan job queue (pengiriman email langsung `send()` bukan `queue()`), Anda tidak perlu menjalankan queue worker. Cukup jalankan development server saja:

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`.

### 🧪 Cara Testing

#### Persiapan
1. Daftar akun di [Midtrans Dashboard](https://dashboard.midtrans.com)
2. Pilih menu **Settings → Access Keys** → salin `Server Key` (sandbox) dan `Client Key` (sandbox)
3. Masukkan ke `.env` seperti di atas
4. Jalankan migration:
   ```bash
   php artisan migrate
   ```

#### Skenario Test

##### 1. Test Lelang & Dapat Link Midtrans
- Login sebagai **petugas** (`petugas1` / `password`)
- Buka menu **Lelang** → klik **Buka Lelang Baru** → pilih barang → simpan
- Login sebagai **masyarakat** di tab lain → buka lelang → lakukan bidding
- Kembali ke akun petugas → klik **Tutup** pada lelang yang aktif
- Sistem akan:
  - Generate `order_id` unik (`LELANG-{id}-{timestamp}`)
  - Panggil API Midtrans Snap → dapat `snap_token` dan `redirect_url`
  - Simpan data ke `tb_transaksi`
  - Kirim email ke pemenang berisi **link pembayaran Midtrans**

> 💡 Tips: Untuk cek email tanpa server SMTP sungguhan, gunakan **Mailtrap** →
> Set `.env`: `MAIL_MAILER=smtp`, `MAIL_HOST=sandbox.smtp.mailtrap.io`, `MAIL_PORT=2525`,
> `MAIL_USERNAME=your_mailtrap_username`, `MAIL_PASSWORD=your_mailtrap_password`

##### 2. Test Pembayaran Sukses (Simulasi Kartu Kredit)
- Buka email pemenang (atau dashboard Mailtrap)
- Klik tombol **"Bayar via Midtrans"** di email
- Anda akan diarahkan ke halaman pembayaran Midtrans Sandbox
- Pilih metode **"Credit Card"**
- Isi data kartu:

  | Field | Value |
  |-------|-------|
  | Card Number | `4811 1111 1111 1114` |
  | Expiry Month/Year | Bulan/tahun depan (contoh: `12` / `28`) |
  | CVV | `123` |

- Klik **Bayar**
- Masukkan OTP: `112233` (opsional, jika diminta)
- Setelah sukses, Midtrans akan redirect ke:
  `http://localhost:8000/payment/success?order_id=LELANG-1-xxxxx`
- Status transaksi otomatis berubah menjadi **paid**, `paid_at` tercatat

##### 3. Test Pembayaran Gagal / Dibatalkan
- Ulangi langkah lelang & dapatkan link Midtrans lagi
- Klik link Midtrans di email
- Di halaman Midtrans, klik tombol **Cancel** atau **Back**
- Akan redirect ke `/payment/failed`
- Transaksi tetap berstatus **pending** (belum berubah)

##### 4. Cek Database
```sql
SELECT id_transaksi, order_id, snap_token, status, paid_at
FROM tb_transaksi
WHERE status = 'paid' OR status = 'pending';
```

---

## 🧪 Data Seeder

Seeder akan mengisi data contoh sebagai berikut:

| Tabel | Jumlah | Detail |
|---|---|---|
| `tb_level` | 2 | `administrator`, `petugas` |
| `tb_petugas` | 2 | `admin` (administrator), `petugas1` (petugas) |
| `tb_masyarakat` | 6 | Budi, Siti, Ahmad, Dewi, Rudi, Pratama (masing-masing dengan email) |
| `tb_barang` | 3 | Vespa Sprint 1968, Lukisan Affandi, Polygon Xtrada 6 |
| `tb_lelang` | 2 | 1 ditutup (Vespa), 1 dibuka (Lukisan) |
| `history_lelang` | 8 | 5 bid untuk lelang 1, 3 bid untuk lelang 2 |
| `tb_transaksi` | 1 | Transaksi untuk lelang Vespa (pemenang: Budi, status: pending) |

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
- ✅ **Integrasi Midtrans Snap** — Pembayaran otomatis via Kartu Kredit, Virtual Account, dll
- ✅ **Redirect Pembayaran** — Pemenang diarahkan langsung ke halaman Midtrans dari email
- ✅ **Update Status Otomatis** — Transaksi jadi `paid` saat Midtrans redirect balik
- ✅ **Tanpa Queue / Cron** — Semua proses sinkron, tidak perlu worker antrian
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

# Buat symlink storage (wajib untuk akses gambar)
php artisan storage:link

# Cek transaksi yang melewati deadline (ubah jadi failed & blokir user)
php artisan payment:check-expired

# Clear cache
php artisan view:clear
php artisan cache:clear

# Lihat daftar route
php artisan route:list

# Backup database (via Docker)
docker exec tugas-28-apr-mysql_db-1 mysqldump -u pratama -ppassword siswa tb_level tb_petugas tb_masyarakat tb_barang tb_lelang history_lelang tb_transaksi tb_email_logs > database/backup-lelang.sql

# Akses Tinker (REPL)
php artisan tinker
```

---

## 📄 Lisensi

Proyek ini dikembangkan untuk keperluan **tugas akademik / pembelajaran**.  
Dibangun dengan ❤️ menggunakan Laravel.
