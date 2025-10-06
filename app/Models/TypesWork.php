<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeWork extends Model
{
    use HasFactory;

    // Укажите имя таблицы, если оно не соответствует стандартному
    protected $table = 'types_work';

    // Укажите, какие поля можно массово заполнять
    protected $fillable = [
        'service_name',
        'phone',
    ];

    // Определите связь с моделью OrderWork
    public function orders()
    {
        return $this->hasMany(OrderWork::class, 'type_work');
    }
}