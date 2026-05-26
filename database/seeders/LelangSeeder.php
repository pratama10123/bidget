<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class LelangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ──────────────────────────────────────────────
        // 1. Buat 3 Barang Contoh
        // ──────────────────────────────────────────────
        DB::table('tb_barang')->insert([
            [
                'nama_barang'      => 'Vintage Vespa Sprint 1968',
                'tgl'              => '2025-04-01',
                'harga_awal'       => 15000000,
                'deskripsi_barang' => 'Vespa Sprint tahun 1968, kondisi original, mesin masih sehat. Cocok untuk kolektor.',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'nama_barang'      => 'Lukisan Affandi "Matahari"',
                'tgl'              => '2025-04-05',
                'harga_awal'       => 50000000,
                'deskripsi_barang' => 'Lukisan karya maestro Affandi, bertanda tangan asli, ukuran 100x120 cm.',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'nama_barang'      => 'Sepeda Gunung Polygon Xtrada 6',
                'tgl'              => '2025-04-10',
                'harga_awal'       => 8500000,
                'deskripsi_barang' => 'Sepeda gunung Polygon Xtrada 6, tahun 2023, frame aluminium, kondisi 90%.',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);

        // ──────────────────────────────────────────────
        // 2. Buat 5 Masyarakat
        // ──────────────────────────────────────────────
        DB::table('tb_masyarakat')->insert([
            [
                'nama_lengkap' => 'Budi Santoso',
                'username'     => 'budi',
                'password'     => Hash::make('password'),
                'email'        => 'budi@example.com',
                'remember_token' => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_lengkap' => 'Siti Rahmawati',
                'username'     => 'siti',
                'password'     => Hash::make('password'),
                'email'        => 'siti@example.com',
                'remember_token' => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_lengkap' => 'Ahmad Hidayat',
                'username'     => 'ahmad',
                'password'     => Hash::make('password'),
                'email'        => 'ahmad@example.com',
                'remember_token' => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_lengkap' => 'Dewi Lestari',
                'username'     => 'dewi',
                'password'     => Hash::make('password'),
                'email'        => 'dewi@example.com',
                'remember_token' => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_lengkap' => 'Rudi Hartono',
                'username'     => 'rudi',
                'password'     => Hash::make('password'),
                'email'        => 'rudi@example.com',
                'remember_token' => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);

        // ──────────────────────────────────────────────
        // 3. Buat Lelang 1 — Ditutup (dengan pemenang)
        //    Barang: Vespa Sprint
        //    Petugas: admin (id_petugas = 1)
        //    Pemenang: Budi (id_user = 1)
        // ──────────────────────────────────────────────
        DB::table('tb_lelang')->insert([
            'id_barang'   => 1,   // Vespa Sprint
            'tgl_lelang'  => '2025-04-02',
            'harga_akhir' => 17500000,
            'id_user'     => 1,   // Budi (pemenang)
            'id_petugas'  => 1,   // admin
            'status'      => 'ditutup',
            'created_at'  => Carbon::parse('2025-04-02 09:00:00'),
            'updated_at'  => Carbon::parse('2025-04-02 12:00:00'),
        ]);

        // ──────────────────────────────────────────────
        // 4. History Bid untuk Lelang 1
        // ──────────────────────────────────────────────
        DB::table('history_lelang')->insert([
            [
                'id_lelang'       => 1,
                'id_barang'       => 1,
                'id_user'         => 2, // Siti
                'penawaran_harga' => 15500000,
                'created_at'      => Carbon::parse('2025-04-02 09:15:00'),
            ],
            [
                'id_lelang'       => 1,
                'id_barang'       => 1,
                'id_user'         => 3, // Ahmad
                'penawaran_harga' => 16000000,
                'created_at'      => Carbon::parse('2025-04-02 09:30:00'),
            ],
            [
                'id_lelang'       => 1,
                'id_barang'       => 1,
                'id_user'         => 1, // Budi
                'penawaran_harga' => 16500000,
                'created_at'      => Carbon::parse('2025-04-02 10:00:00'),
            ],
            [
                'id_lelang'       => 1,
                'id_barang'       => 1,
                'id_user'         => 2, // Siti
                'penawaran_harga' => 17000000,
                'created_at'      => Carbon::parse('2025-04-02 10:30:00'),
            ],
            [
                'id_lelang'       => 1,
                'id_barang'       => 1,
                'id_user'         => 1, // Budi (winning bid)
                'penawaran_harga' => 17500000,
                'created_at'      => Carbon::parse('2025-04-02 11:00:00'),
            ],
        ]);

        // ──────────────────────────────────────────────
        // 5. Buat Lelang 2 — Dibuka (dengan beberapa bid)
        //    Barang: Lukisan Affandi
        //    Petugas: petugas1 (id_petugas = 2)
        //    Belum ada pemenang (id_user = null)
        // ──────────────────────────────────────────────
        DB::table('tb_lelang')->insert([
            'id_barang'   => 2,   // Lukisan Affandi
            'tgl_lelang'  => '2025-04-28',
            'harga_akhir' => 55000000,
            'id_user'     => 4,   // Dewi (pemenang sementara)
            'id_petugas'  => 2,   // petugas1
            'status'      => 'dibuka',
            'created_at'  => Carbon::parse('2025-04-28 08:00:00'),
            'updated_at'  => Carbon::parse('2025-04-28 10:30:00'),
        ]);

        // ──────────────────────────────────────────────
        // 6. History Bid untuk Lelang 2 (sedang berlangsung)
        // ──────────────────────────────────────────────
        DB::table('history_lelang')->insert([
            [
                'id_lelang'       => 2,
                'id_barang'       => 2,
                'id_user'         => 1, // Budi
                'penawaran_harga' => 52000000,
                'created_at'      => Carbon::parse('2025-04-28 08:30:00'),
            ],
            [
                'id_lelang'       => 2,
                'id_barang'       => 2,
                'id_user'         => 5, // Rudi
                'penawaran_harga' => 53500000,
                'created_at'      => Carbon::parse('2025-04-28 09:00:00'),
            ],
            [
                'id_lelang'       => 2,
                'id_barang'       => 2,
                'id_user'         => 4, // Dewi
                'penawaran_harga' => 55000000,
                'created_at'      => Carbon::parse('2025-04-28 10:00:00'),
            ],
        ]);
    }
}
