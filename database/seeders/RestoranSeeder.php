<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RestoranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('area')->insertOrIgnore([
            ['id_area' => 1, 'nama_area' => 'Indoor'],
            ['id_area' => 2, 'nama_area' => 'Outdoor'],
            ['id_area' => 3, 'nama_area' => 'VIP'],
        ]);

        DB::table('meja')->insertOrIgnore([
            ['id_meja' => 1, 'nomor_meja' => 1, 'id_area' => 1, 'kapasitas' => 2],
            ['id_meja' => 2, 'nomor_meja' => 2, 'id_area' => 1, 'kapasitas' => 4],
            ['id_meja' => 3, 'nomor_meja' => 3, 'id_area' => 2, 'kapasitas' => 4],
            ['id_meja' => 4, 'nomor_meja' => 4, 'id_area' => 2, 'kapasitas' => 6],
            ['id_meja' => 5, 'nomor_meja' => 5, 'id_area' => 3, 'kapasitas' => 8],
        ]);
    }
}