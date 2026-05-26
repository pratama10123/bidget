<?php

namespace Database\Seeders;

use App\Models\Lelang;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lelangs = Lelang::with('barang', 'history.user')
            ->where('status', 'ditutup')
            ->get();

        foreach ($lelangs as $lelang) {
            if ($lelang->hasTransaction()) {
                continue;
            }

            $pemenang = $lelang->getPemenang();
            $hargaAkhir = $lelang->getHargaAkhir();

            if (!$pemenang || !$hargaAkhir) {
                continue;
            }

            Transaksi::create([
                'id_lelang'        => $lelang->id_lelang,
                'id_user'          => $pemenang->id_user,
                'total_harga'      => $hargaAkhir,
                'payment_deadline' => now()->addDay(),
                'status'           => 'pending',
                'payment_method'   => 'manual',
            ]);
        }
    }
}
