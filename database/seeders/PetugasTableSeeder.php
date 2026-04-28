<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PetugasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert admin petugas
        DB::table('tb_petugas')->insert([
            'nama_petugas' => 'Administrator',
            'username'     => 'admin',
            'password'     => Hash::make('password'),
            'id_level'     => 1, // administrator
        ]);

        // Insert petugas1
        DB::table('tb_petugas')->insert([
            'nama_petugas' => 'Petugas Satu',
            'username'     => 'petugas1',
            'password'     => Hash::make('petugas1'),
            'id_level'     => 2, // petugas
        ]);
    }
}
