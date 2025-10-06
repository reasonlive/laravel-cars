<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MethodDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ru',
        'name_kz',
        'isMoney',
        'otPrice',
        'price',
        'isAddressUser',
        'country',
    ];
}
