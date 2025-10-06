<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Cookie;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Product extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'article',
        'category_id',
        'brand_id',
        'gallery',
        'sostav',
        'dop_info',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * Получить магазины и цены продукта.
     */
    public function shopProducts()
    {
        return $this->hasMany(ShopProduct::class, 'product_id');
    }

    // public function shopProductsWeb(): HasMany
    // {
    //     $country = get_country_from_cookie();

    //     return $this->hasMany(ShopProduct::class, 'product_id')->where('country', $country);
    // }

    public function shopProductsWeb()
    {
        return $this->hasMany(ShopProduct::class, 'product_id');
    }





    //способ с хранением атрибута и варианта
    public function variants()
    {
        return $this->belongsToMany(AttributeVariant::class, 'product_attributes')->orderBy('order');
    }

    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'product_attributes')->orderBy('order');
    }

    public function metkas()
    {
        return $this->belongsToMany(Metka::class);
    }

    /**
     * Получить категорию продукта.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Получить бренд продукта.
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function isFavoritedByUser()
    {
        // $user = auth()->user();
        $user = Auth::guard('web')->user();
        if ($user) {
            return $user->whishlists()->where('product_id', $this->id)->exists();
        }

        return false;
    }

    //Отзывы на продукт
    public function reviews()
    {
        return $this->hasMany(Review::class)->where('active', 1);
    }

    public function mainImage()
    {
        $img = $this->main_image;
        if (!$img) {
            $images = $this->gallery;

            if (count($images)) {
                $img = $images[0];
            }
            else {
                $img = '/assets/img/new-car-image.png';
            }
        }

        return $img;
    }
}
