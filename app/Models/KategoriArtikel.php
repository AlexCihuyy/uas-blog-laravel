<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriArtikel extends Model
{
    protected $table = 'kategori';

    protected $guarded = [];

    public $timestamps = false;

    public function artikel()
    {
        return $this->hasMany(
            Artikel::class,
            'id_kategori'
        );
    }
}