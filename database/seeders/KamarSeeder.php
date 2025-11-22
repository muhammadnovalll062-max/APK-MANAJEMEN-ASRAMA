<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kamar')->insert([
            ['nama_kamar' => 'Kamar A1'],
            ['nama_kamar' => 'Kamar A2'],
            ['nama_kamar' => 'Kamar B1'],
            ['nama_kamar' => 'Kamar B2'],
        ]);
    }
}
