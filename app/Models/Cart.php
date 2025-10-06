<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shop_product_id',
        'variable',
        'variations',
        'quantity',
        'country',
    ];

    protected $casts = [
        'variations' => 'array',
    ];

    public function shopProduct()
    {
        return $this->belongsTo(ShopProduct::class);
    }
}
