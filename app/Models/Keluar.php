<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluar extends Model
{
    protected $table = 'keluar';
    protected $primaryKey = 'idkeluar';
    public $timestamps = false;

    protected $fillable = [
        'idbarang',
        'tanggal',
        'penerima',
        'qty'
    ];

    protected $casts = [
        'tanggal' => 'datetime'
    ];

    // Relationship
    public function stock()
    {
        return $this->belongsTo(Stock::class, 'idbarang', 'idbarang');
    }
}
