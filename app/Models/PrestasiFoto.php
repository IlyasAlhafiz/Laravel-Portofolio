<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestasiFoto extends Model
{
    protected $fillable = ['id_prestasi', 'file_foto', 'cover'];

    public function prestasi()
    {
        return $this->belongsTo(Prestasi::class, 'id_prestasi');
    }
}
