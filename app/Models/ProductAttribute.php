<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'attribute_id',
        'attribute_variant_id',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_attributes')->withTimestamps();
    }

    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes')->withTimestamps();
    }

    public function attributeVariants()
    {
        return $this->belongsToMany(AttributeVariant::class, 'product_attributes')->withTimestamps();
    }
}
