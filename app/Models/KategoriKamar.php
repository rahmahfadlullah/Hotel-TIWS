<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKamar extends Model
{
    // ⬅️ WAJIB karena nama tabel bukan plural default Laravel
    protected $table = 'kategori_kamars';

    protected $fillable = [
        'nama',
        'deskripsi'
    ];

    // Relasi ke tabel kamar
    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'id_kategori');
    }
}
