<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'country',
        'shop_id',
        'product_id',
        'price',
        'discounted_price',
        'quantity',
        'variable',
        'variations',
        'in_stock'
    ];

    protected $casts = [
        'variations' => 'array',
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->country = 'Беларусь';
            $model->quantity = 1;
            $model->in_stock = 1;
        });
    }

//    public function setVariationsAttribute($value)
//    {
//        $contacts = is_string($value) ? json_decode($value, true) : $value;
//
//        foreach ($contacts as &$contact) {
//            $contact['price'] = (int)$contact['price'];
//            $contact['quantity'] = (int)$contact['quantity'];
//            $contact['priceDiscount'] = (int)$contact['priceDiscount'];
//        }
//
//        $this->attributes['variations'] = json_encode($contacts);
//    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
