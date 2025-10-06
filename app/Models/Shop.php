<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
        'description',
        'address',
        'phone',
        'oclock',
        'country',
        'image',
        'email',
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function (Model $model) {
            $model->city = 'Гродно';
        });
    }

    public function getAddress()
    {
        return 'r. ' . $this->city . ', ' . $this->address;
    }

    public function isServiceCenter()
    {
        return str_contains(mb_strtolower($this->name), 'центр');
    }
}
