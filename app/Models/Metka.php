<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Metka extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ru',
        'name_kz',
        'image',
        'order',
        'colorBackground',
        'colorText',
        'activeMain'
    ];
}
