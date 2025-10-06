<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutoBody extends Model
{
    use HasFactory;
    protected $table = 'auto_body';
    protected $fillable = [
        'name',
        'type',
        'image',
        'link',
    ];
}
