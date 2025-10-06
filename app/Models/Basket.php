<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Basket extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'name',
        'otchestvo',
        'email',
        'phone',
        'fullPrice',
        'discount',
        'deliveryPrice',
        'nameDeliveryRu',
        'nameDeliveryKz',
        'addressDelivery',
        'is_paid',
        'is_complete',
        'obrabotka',
        'country',
        'discountUser',
        'messageDostavka_ru',//---
        'messageDostavka_kz',//---

        
    ];

    protected $casts = [
        'addressDelivery' => 'array',
    ];

    public function basketitems()
    {
        return $this->hasMany(BasketItem::class);
    }

    public function getPriceItems(){
        $price = 0;
        foreach($this->basketitems as $item){
            if($item->discount<=0){
                $price += $item->price * $item->quantity;
            }else{
                $price += $item->discount * $item->quantity;
            }
        }
        return $price;
    }
}
