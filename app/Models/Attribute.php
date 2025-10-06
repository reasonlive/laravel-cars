<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Attribute extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = ['name', 'order','filter','haracteristic','slug'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function variants()
    {
        return $this->hasMany(AttributeVariant::class);
    }

    public function variant()
    {
        return $this->belongsTo(AttributeVariant::class);
    }
}
