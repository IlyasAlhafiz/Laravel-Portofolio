<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Verifikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipe', 
        'id_data', 
        'status',
        'catatan',
    ];

    public function verifiable()
    {
        return $this->morphTo();
    }

}
