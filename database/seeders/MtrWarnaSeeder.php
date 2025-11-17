<?php

namespace Database\Seeders;

use App\Models\MtrWarna;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MtrWarnaSeeder extends Seeder
{
   
    public function run(): void
    {
        MtrWarna::create([
            'warna' => 'Merah',
        ]);
        MtrWarna::create([
            'warna' => 'Biru',
        ]);
        MtrWarna::create([
            'warna' => 'Silver',
        ]);
        MtrWarna::create([
            'warna' => 'Kuning',
        ]);
    }
}
