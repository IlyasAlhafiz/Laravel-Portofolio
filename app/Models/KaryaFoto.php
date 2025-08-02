<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KaryaFoto extends Model
{
    use HasFactory;

    protected $fillable = ['id_karya', 'file_foto', 'cover'];

    public function karya()
    {
        return $this->belongsTo(Karya::class, 'id_karya');
    }
}
