<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'stok_saat_ini',
        'stok_minimum',
        'status',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}