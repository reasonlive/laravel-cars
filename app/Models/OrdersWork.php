<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdersWork extends Model
{
    use HasFactory;

    protected $table = 'orders_work';

    protected $fillable = [
        'type_work',
        'service_name',
        'user_id',
    ];

    // Определите связь с моделью TypeWork
    public function typeWork()
    {
        return $this->belongsTo(TypeWork::class, 'type_work');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); 
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class, 'shop_id'); // Исправлено
    }
}