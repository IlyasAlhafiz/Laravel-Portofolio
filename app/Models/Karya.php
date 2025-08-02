<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Karya extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'judul',
        'slug',
        'deskripsi',
        'file_foto',
        'kategori',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function verifikasi()
    {
        return $this->morphOne(Verifikasi::class, 'verifiable');
    }

    public function fotos()
    {
        return $this->hasMany(KaryaFoto::class, 'id_karya');
    }

}
