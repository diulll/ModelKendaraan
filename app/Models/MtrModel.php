<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MtrModel extends Model
{
    protected $fillable = [
        'model',
        'harga',
    ];

    public function kendaraans()
    {
        return $this->hasMany(MtrKendaraan::class, 'model_id');
    }
}
