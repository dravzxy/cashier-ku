<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_diskon',
        'persentase',
        'min_pembelian',
        'category_id',
        'is_global',
    ];

    protected $casts = [
        'is_global' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public static function getApplicableDiscount($total, $categoryId = null)
    {
        $discount = self::where('min_pembelian', '<=', $total)
            ->orderBy('persentase', 'desc')
            ->first(function ($discount) use ($categoryId) {
                if ($discount->is_global) {
                    return true;
                }
                return $discount->category_id == $categoryId;
            });

        return $discount;
    }
}