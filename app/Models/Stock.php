<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $table = 'stock';
    protected $primaryKey = 'idbarang';

    protected $fillable = [
        'kode',
        'kode_barcode',
        'namabarang',
        'deskripsi',
        'stock'
    ];

    // Relationships
    public function masuk()
    {
        return $this->hasMany(Masuk::class, 'idbarang', 'idbarang');
    }

    public function keluar()
    {
        return $this->hasMany(Keluar::class, 'idbarang', 'idbarang');
    }
}
