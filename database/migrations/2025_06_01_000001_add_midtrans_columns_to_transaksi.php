<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            // Tambah kolom baru
            $table->string('order_id', 100)->nullable()->unique()->after('id_transaksi');
            $table->string('snap_token', 255)->nullable()->after('order_id');

            // Ubah kolom status jadi enum baru: pending, paid, failed
            // MySQL tidak bisa langsung alter enum, jadi kita pake pendekatan:
            // Hapus kolom status lalu buat ulang. Atau gunakan raw statement.
            // Alternatif yang aman: gunakan DB::statement untuk modify column
            DB::statement("ALTER TABLE tb_transaksi MODIFY COLUMN status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->dropColumn(['order_id', 'snap_token']);

            // Kembalikan ke enum lama
            DB::statement("ALTER TABLE tb_transaksi MODIFY COLUMN status ENUM('pending', 'paid', 'expired', 'cancelled') NOT NULL DEFAULT 'pending'");
        });
    }
};
