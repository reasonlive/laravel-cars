<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSettings extends Model
{
    use HasFactory;
    protected $table = 'site_settings';
    protected $fillable = [
        'name',
        'link',
        'logo',
        'favicon',
        'phone',
        'email',
        'address',
        'social_networks',
        'data',
    ];
    protected $casts = [
        'data' => 'array',
        'social_networks' => 'array',
    ];
}
