<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MtrWarna extends Model
{
    protected $fillable = [
        'warna',
    ];

    public function kendaraans()
    {
        return $this->hasMany(MtrKendaraan::class, 'warna_id');
    }
}
