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
        Schema::create('tb_transaksi', function (Blueprint $table) {
            $table->bigIncrements('id_transaksi');
            $table->unsignedBigInteger('id_lelang');
            $table->unsignedBigInteger('id_user');
            $table->decimal('total_harga', 15, 2);
            $table->enum('status', ['pending', 'paid', 'expired', 'cancelled'])->default('pending');
            $table->string('payment_link', 500)->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->timestamp('payment_deadline');
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_proof', 255)->nullable();
            $table->integer('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->foreign('id_lelang')->references('id_lelang')->on('tb_lelang')->onDelete('restrict');
            $table->foreign('id_user')->references('id_user')->on('tb_masyarakat')->onDelete('cascade');
            $table->foreign('verified_by')->references('id_petugas')->on('tb_petugas')->onDelete('set null');

            $table->index('status');
            $table->index('payment_deadline');
            $table->index(['status', 'payment_deadline']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi');
    }
};
