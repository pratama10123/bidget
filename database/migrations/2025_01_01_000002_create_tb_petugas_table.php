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
        Schema::create('tb_petugas', function (Blueprint $table) {
            $table->integer('id_petugas', true);
            $table->string('nama_petugas', 25);
            $table->string('username', 25)->unique();
            $table->string('password', 255);
            $table->unsignedTinyInteger('id_level');
            $table->foreign('id_level')->references('id_level')->on('tb_level');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_petugas');
    }
};
