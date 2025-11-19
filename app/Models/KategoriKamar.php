<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKamar extends Model
{
    protected $fillable = [
        'nama', 'deskripsi'
    ];

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'id_kategori');
    }
}
