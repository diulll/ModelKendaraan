<?php

namespace Database\Seeders;

use App\Models\MtrModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MtrModelSeeder extends Seeder
{
  
    public function run(): void
    {
        MtrModel::create([
            'model' => 'Supra X',
            'harga' => 14000000,
        ]);
        MtrModel::create([
            'model' => 'Supra XDD',
            'harga' => 14750000,
        ]);
        MtrModel::create([
            'model' => 'Beat',
            'harga' => 11000000,
        ]);
        MtrModel::create([
            'model' => 'Vario',
            'harga' => 13000000,
        ]);
        MtrModel::create([
            'model' => 'Revo 110',
            'harga' => 13000000,
        ]);
    }
}
