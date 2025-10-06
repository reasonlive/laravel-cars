<?php

namespace App\Imports;

use App\Imports\ImportStrategy;
use App\Models\Attribute;
use App\Models\AttributeVariant;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Shop;
use App\Models\ShopProduct;
use Illuminate\Support\Facades\Log;

class CarsImportStrategy implements ImportStrategy
{
    public function handleRow(array $row): void
    {
        if (is_null($row['product_name'])) {
            return;
        }

        if ($categoryName = $row['parent_category'] ?? null) {
            $category = Category::where('name', $categoryName)->first();

            if (!$category) {
                $category = new Category(['name' => $categoryName]);
                $category->save();
            }
        }
        else {
            Log::info('Категория не указана: '.$row['product_name']);
            return;
        }

        if ($brandName = $row['brand'] ?? null) {
            $brand = Brand::where('name', $brandName)->first();

            if (!$brand) {
                $order = Brand::latest()->first()->id + 1;
                $brand = new Brand(['name' => $brandName, 'order' => $order]);
                $brand->save();
            }
        }
        else {
            Log::info('Бренд не указан: '.$row['product_name']);
            return;
        }

        $gallery = [];
        if ($image = $row['img'] ?? null) {
            foreach (explode(';', $image) as $img) {
                $gallery[] = 'assets/images/' . trim($img);
            }
        }

        $product = Product::where('name', $row['product_name'])->first();
        if (!$product) {
            $product = Product::create([
                'name' => $row['product_name'],
                'article' => $row['sku'] ?? '',
                'description' => $row['description'] ?? '',
                'gallery' => $gallery,
                'main_image' => $gallery[0] ?? null,
                'category_id' => $category->id,
                'brand_id' => $brand->id,
            ]);
        }
        else {
            // NOTE: requests every 30 minutes
            if (empty($product->gallery) && !empty($gallery)) {
                $product->update([
                    'gallery' => $gallery,
                    'main_image' => !$product->main_image ? $gallery[0] : $product->main_image
                ]);
            }
        }


        if ($centerName = $row['name_center'] ?? null) {
            if (!$shop = Shop::where('name', $centerName)->first()) {
                $shop = new Shop(['name' => $centerName]);
                $shop->save();
            }

            if (!ShopProduct::where('shop_id', $shop->id)->where('product_id', $product->id)->first()) {
                ShopProduct::create([
                    'shop_id' => $shop->id,
                    'product_id' => $product->id,
                    'price' => $row['product_price'] ?? 0,
                    'discounted_price' => $row['product_discounted_price'] ?? 0,
                    'in_stock' => $row['in_stock'] ?? 1,
                ]);
            }
        }

        if ($characteristics = $row['characteristics'] ?? null) {
            $attributeArrays = explode(';', $characteristics);

            foreach ($attributeArrays as $attributeArray) {
                // Проверяем, что строка не пустая
                if (empty($attributeArray)) {
                    continue; // Пропускаем обработку пустой строки и переходим к следующей итерации
                }

                try {
                    $attributeElement = explode('::', $attributeArray);
                    $attribute = null;
                    $variation = null;

                    // Проверяем, что есть как минимум две части разделенные '::'
                    if(count($attributeElement) != 2) {
                        Log::error('Неправильный формат атрибута: '.$attributeArray.'  '.count($attributeElement).' '.$row['product_name'].' '.$attributeElement[0]);
                        continue; // Пропускаем обработку неправильного формата и переходим к следующей итерации
                    } else {
                        // Проверяем, что значение не пустое перед созданием модели Attribute
                        if(!empty($attributeElement[0])) {
                            $attribute = Attribute::firstOrCreate(['name' => trim($attributeElement[0])]);
                        } else {
                            Log::error('Пустое значение атрибута');
                            continue; // Пропускаем обработку пустого значения атрибута
                        }

                        // Проверяем, что значение не пустое перед созданием модели AttributeVariant
                        if(!empty($attributeElement[1])) {
                            $variation = AttributeVariant::firstOrCreate([
                                'name' => trim($attributeElement[1]),
                                'attribute_id' => $attribute->id
                            ]);
                        } else {
                            Log::error('Пустое значение варианта атрибута');
                            continue; // Пропускаем обработку пустого значения варианта атрибута
                        }
                    }

                    // Если модели успешно созданы, продолжаем обработку
                    if ($attribute && $variation) {
                        //$product->variants()->attach($variation->id);
                        //$product->attributes()->attach($attribute->id);
                        $productAttribute = ProductAttribute::firstOrCreate([
                            'product_id' => $product->id,
                            'attribute_id' => $attribute->id,
                            'attribute_variant_id' => $variation->id,
                        ]);
                    }

                } catch(\Exception $e) {
                    Log::error('Ошибка в описании товара: ' . $e->getMessage());
                    // Если произошла ошибка, мы ее записываем в журнал и продолжаем выполнение цикла
                }
            }
        }
    }
}
