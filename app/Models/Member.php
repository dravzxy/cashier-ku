<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_member',
        'no_telepon',
        'alamat',
        'email',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public static function findByPhone($phone)
    {
        return self::where('no_telepon', $phone)->first();
    }
}