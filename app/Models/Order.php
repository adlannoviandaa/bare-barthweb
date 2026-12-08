<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total',
        'total_price', // Tambahkan ini
        'status',
        'shipping_address',
        'shipping',
        'snap_token',
        'payment_proof',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
