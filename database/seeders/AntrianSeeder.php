<?php

namespace Database\Seeders;

use App\Models\Antrian;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AntrianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Antrian::create([
                'nomor_antrian' => $i,
                'status' => $i === 1 ? 'dipanggil' : 'menunggu'
            ]);
        }
    }
}
