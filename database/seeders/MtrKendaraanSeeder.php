<?php

namespace Database\Seeders;

use App\Models\MtrKendaraan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MtrKendaraanSeeder extends Seeder
{
      public function run(): void
    {
        MtrKendaraan::create([
            'model_id' => 1,
            'warna_id' => 1,
            'cc' => 125,
            'no_mesin' => 'H12-DD23445',
            'no_rangka' => 'H12-DD23445-X',
        ]);
        MtrKendaraan::create([
            'model_id' => 1,
            'warna_id' => 1,
            'cc' => 125,
            'no_mesin' => 'H12-DD23446',
            'no_rangka' => 'H12-DD23446-X',
        ]);
        MtrKendaraan::create([
            'model_id' => 2,
            'warna_id' => 2,
            'cc' => 110,
            'no_mesin' => 'H13-DD23445-X',
            'no_rangka' => 'H13-DD23445-X',
        ]);
        MtrKendaraan::create([
            'model_id' => 3,
            'warna_id' => 3,
            'cc' => 100,
            'no_mesin' => 'H01-DD23445-X',
            'no_rangka' => 'H01-DD23445-X',
        ]);
        MtrKendaraan::create([
            'model_id' => 4,
            'warna_id' => 2,
            'cc' => 110,
            'no_mesin' => 'K13-DD23445-X',
            'no_rangka' => 'K13-DD23445-X',
        ]);
    }
}
