<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $fillable = ['nama_kategori'];

    // ⛔ Matikan timestamps karena tabel tidak punya created_at & updated_at
    public $timestamps = false;

    public function alat()
    {
        return $this->hasMany(Alat::class, 'kategori_id');
    }
}
