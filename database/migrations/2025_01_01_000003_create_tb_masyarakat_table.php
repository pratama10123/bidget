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
        Schema::create('tb_masyarakat', function (Blueprint $table) {
            $table->bigIncrements('id_user');
            $table->string('nama_lengkap', 25);
            $table->string('username', 25)->unique();
            $table->string('password', 255);
            $table->string('email', 255)->unique();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_masyarakat');
    }
};
