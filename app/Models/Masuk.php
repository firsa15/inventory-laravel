<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masuk extends Model
{
    protected $table = 'masuk';
    protected $primaryKey = 'idmasuk';
    public $timestamps = false;

    protected $fillable = [
        'idbarang',
        'tanggal',
        'keterangan',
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
