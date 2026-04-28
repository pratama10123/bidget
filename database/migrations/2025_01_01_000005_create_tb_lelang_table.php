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
        Schema::create('tb_lelang', function (Blueprint $table) {
            $table->bigIncrements('id_lelang');
            $table->foreignId('id_barang')->constrained('tb_barang', 'id_barang');
            $table->date('tgl_lelang');
            $table->bigInteger('harga_akhir');
            $table->foreignId('id_user')->nullable()->constrained('tb_masyarakat', 'id_user');
            $table->integer('id_petugas');
            $table->foreign('id_petugas')->references('id_petugas')->on('tb_petugas');
            $table->enum('status', ['dibuka', 'ditutup'])->default('dibuka');
            $table->timestamps();

            $table->index(['id_barang', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_lelang');
    }
};
