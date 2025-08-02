<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prestasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'nama',
        'slug',
        'tingkat',
        'penyelenggara',
        'file_foto',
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
        return $this->hasMany(PrestasiFoto::class, 'id_prestasi');
    }

}
