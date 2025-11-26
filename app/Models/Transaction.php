<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_transaksi',
        'user_id',
        'member_id',
        'total_harga',
        'diskon',
        'total_bayar',
        'metode_pembayaran',
        'jumlah_uang',
        'kembalian',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total_bayar' => 'decimal:2',
        'jumlah_uang' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public static function generateNoTransaksi()
    {
        $count = self::count() + 1;
        return 'TRX-' . date('Ymd') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}