<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


use App\Models\Product;
use App\Models\ShopProduct;
use App\Models\Baner;
use App\Models\Brand;

class MainController extends Controller
{
    public function index()
    {
        $countryResult = get_country_from_cookie();

        // Уникальные продукты
        $uniqueProductIds = ShopProduct::select('product_id')
            ->where('country', $countryResult)
            ->distinct()
            ->pluck('product_id');

        // Загружаем продукты с магазинами
        $products = Product::whereIn('id', $uniqueProductIds)
            ->with(['shopProductsWeb.shop', 'brand', 'category', 'reviews.user', 'metkas'])
            ->get()
            ->filter(function ($product) {
                // Оставляем только магазины с доступными продуктами
                $product->shopProductsWeb = $product->shopProductsWeb->filter(function ($shopProduct) {
                    if ($shopProduct->variable) {
                        // Фильтруем вариации
                        $shopProduct->variations = collect($shopProduct->variations)
                            ->filter(fn($variation) => $variation['quantity'] > 0)
                            ->values() // Сбрасываем ключи
                            ->toArray();

                        // Исключаем магазин, если все вариации недоступны
                        return !empty($shopProduct->variations);
                    }

                    // Проверка для товаров без вариаций
                    return $shopProduct->quantity > 0;
                });

                // Исключаем товар, если все магазины недоступны
                return $product->shopProductsWeb->isNotEmpty();
            })->take(30);

        // Баннеры
        $banners = Baner::where('country', $countryResult)->get();

        $brands = Brand::all();

        return view('site.index', [
            'products' => $products->makeHidden(['category_id', 'brand_id', 'created_at', 'updated_at']),
            'banners' => $banners,
            'brands' => $brands,
        ]);
    }



}
