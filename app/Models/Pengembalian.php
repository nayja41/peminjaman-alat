<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    public $timestamps = false; // ⬅ WAJIB TAMBAH INI
   protected $fillable = [
    'peminjaman_id',
    'tanggal_kembali',
    'denda',
    'kondisi'
];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }


}
