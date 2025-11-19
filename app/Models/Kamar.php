<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $fillable = [
        'id_kategori', 'nama', 'jumlah_kamar', 'ukuran_kamar',
        'jumlah_ranjang', 'kapasitas_kamar', 'harga',
        'foto1', 'foto2'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriKamar::class, 'id_kategori');
    }
}
