<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BasketItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'basket_id',
        'product_name_ru',
        'product_name_kz',
        'nameBrandRu',
        'nameBrandKz',
        'imgUrl',
        'price',
        'discount',
        'quantity',
        'isVariation',
        'nameAttributeRu',
        'nameAttributeKz',
        'nameVariationRu',
        'nameVariationKz',
        'no_payment',
        
        'discount_user',//----
        'article',//
        'shopMagazine',//

        
    ];

    protected $casts = [
        'shopMagazine' => 'array',
    ];

}
