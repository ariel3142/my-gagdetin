<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_number',  // ✅ Tambah ini
        'user_id',
        'product_id',
        'quantity',
        'total_price',
        'method',
        'va_number',
        'status',
        'proof'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}