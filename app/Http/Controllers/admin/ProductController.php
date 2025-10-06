<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\AttributeVariant;
use App\Models\ProductAttribute;
use App\Models\Metka;

use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['category','brand'])->get();
        return view('admin.product.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::all();
        $categorys = Category::all();

        $attributes = Attribute::all();

        $metkas = Metka::all();

        return view('admin.product.add',compact('categorys', 'brands', 'attributes','metkas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {

        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'article' => $request->article,
            'gallery'=> json_decode($request->uploadedUrls, true),
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'sostav' => $request->sostav,
            'dop_info' => $request->dop_info,
        ]);

        if($product) {
            foreach ($request->select_attribute as $key=>$value) {
                $attribute = Attribute::where('id', $value[0])->first();

                foreach($request->select_variant[$key] as $variant){

                    $variation = AttributeVariant::where(['id' => $variant, 'attribute_id' => $attribute->id])->first();
                    $productAttribute = ProductAttribute::firstOrCreate([
                        'product_id' => $product->id,
                        'attribute_id' => $attribute->id,
                        'attribute_variant_id' => $variation->id,
                    ]);
                }
            }
        }

        // Присвоение меток продукту
        $metkas = $request->input('metkas'); // Получаем массив меток из запроса
        if ($metkas) {
            $product->metkas()->sync($metkas);
        }

        if($product)
            return redirect(route('product.index'));

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $product = Product::where('slug', $slug)->first();
        $metkas = Metka::all();
        $brands = Brand::all();
        $categorys = Category::all();
        $attributes = Attribute::all();
        $productMetkas = $product->metkas->pluck('id')->toArray();

        $productAttributes = ProductAttribute::where('product_id', $product->id)->get();

        $groupedAttributes = $productAttributes->groupBy('attribute_id');

        $productAttributes = $groupedAttributes->map(function ($item, $key) {
            return [
                'attribute_id' => $key,
                'attribute_variant_ids' => $item->pluck('attribute_variant_id')->unique()->values()
            ];
        })->values();

        return view('admin.product.edit',compact('categorys', 'brands', 'product','attributes','productAttributes','metkas','productMetkas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $slug)
    {

        $product = Product::where('slug',$slug)->first();

        $currentGallery = $product->gallery ?? [];

        $newGallery = json_decode($request->uploadedUrls, true) ?? [];

        $urlsToDelete = array_diff($currentGallery, $newGallery);

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'article' => $request->article,
            'gallery'=> json_decode($request->uploadedUrls, true),
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'sostav' => $request->sostav,
            'dop_info' => $request->dop_info,
        ]);

        if($product) {
            $productAttribute = ProductAttribute::where('product_id', $product->id)->delete();
            foreach ($request->select_attribute as $key=>$value) {
                $attribute = Attribute::where('id', $value[0])->first();

                foreach($request->select_variant[$key] as $variant){

                    $variation = AttributeVariant::where(['id' => $variant, 'attribute_id' => $attribute->id])->first();
                    $productAttribute = ProductAttribute::firstOrCreate([
                        'product_id' => $product->id,
                        'attribute_id' => $attribute->id,
                        'attribute_variant_id' => $variation->id,
                    ]);
                }
            }
        }

         // Вызываем метод для удаления изображений
        if (!empty($urlsToDelete)) {
            $deleteRequest = new Request(['image_urls' => array_values($urlsToDelete)]);
            $this->deleteImages($deleteRequest);
        }

        // Присвоение меток продукту
        $metkas = $request->input('metkas'); // Получаем массив меток из запроса
        $product->metkas()->sync([]);
        if ($metkas) {
            $product->metkas()->sync($metkas);
        }


        if($product)
            return redirect(route('product.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $product = Product::where('slug',$slug)->first();
        $urlsToDelete = $product->gallery;
        if($product->delete()){

            $deleteRequest = new Request(['image_urls' => array_values($urlsToDelete)]);
            $this->deleteImages($deleteRequest);

            return 'true';
        }
        else return 'false';
    }

    public function productVariant(Request $request){
        $variants = AttributeVariant::where('attribute_id',$request->id)->get();
        return $variants;
    }

    public function productCreateImages(Request $request) {
        $imagePath = null;
        $success = false;


        if ($request->hasFile('files')) {
            // Получаем файл из запроса
            $file = $request->file('files');

            if ($file->isValid()) {
                try {
                    $fileName = time() . '.' . $file->getClientOriginalExtension();

                    // Сохраняем файл в директории uploads/images
                    $file->move(public_path('assets/images'), $fileName);
                    $imagePath = app('url')->to('/')."/assets/images/".$fileName;
                    $success = true;
                } catch (\Exception $e) {
                    // Логируем ошибку, если необходимо
                    \Log::error('Ошибка загрузки файла: ' . $e->getMessage());
                    return response()->json([
                        "success" => false,
                        "error" => "Ошибка при загрузке файла."
                    ]);
                }
            } else {
                return response()->json([
                    "success" => false,
                    "error" => "Недопустимый файл."
                ]);
            }
        } else {
            return response()->json([
                "success" => false,
                "error" => "Файл не загружен."
            ]);
        }

        return response()->json([
            "success" => $success,
            "file_name" => $fileName ?? null,
            "file_url" => $imagePath ?? null
        ]);
    }

    //удаление 1 картинки
    public function deleteImage(Request $request) {
        $success = false;

        // Проверяем наличие URL изображения в запросе
        if ($request->filled('image_url')) {
            $imageUrl = $request->input('image_url');

            // Получаем путь к файлу из URL
            $imagePath = parse_url($imageUrl, PHP_URL_PATH);

            // Проверяем существует ли файл
            if (file_exists(public_path($imagePath))) {
                try {
                    // Удаляем файл
                    unlink(public_path($imagePath));
                    $success = true;
                } catch (\Exception $e) {
                    // Логируем ошибку, если необходимо
                    \Log::error('Ошибка удаления файла: ' . $e->getMessage());
                    return response()->json([
                        "success" => false,
                        "error" => "Ошибка при удалении файла."
                    ]);
                }
            } else {
                return response()->json([
                    "success" => false,
                    "error" => "Файл не найден."
                ]);
            }
        } else {
            return response()->json([
                "success" => false,
                "error" => "URL изображения не предоставлен."
            ]);
        }

        return response()->json([
            "success" => $success
        ]);
    }

    // удаление множества картинок
    public function deleteImages(Request $request) {
        $success = true;

        // Проверяем наличие URL'ов изображений в запросе
        if ($request->filled('image_urls')) {
            $imageUrls = $request->input('image_urls');

            foreach ($imageUrls as $imageUrl) {
                // Получаем путь к файлу из URL
                $imagePath = parse_url($imageUrl, PHP_URL_PATH);

                // Проверяем существует ли файл
                if (file_exists(public_path($imagePath))) {
                    try {
                        // Удаляем файл
                        unlink(public_path($imagePath));
                    } catch (\Exception $e) {
                        // Логируем ошибку, если необходимо
                        \Log::error('Ошибка удаления файла: ' . $e->getMessage());
                        $success = false;
                    }
                } else {
                    // Если файл не найден, устанавливаем флаг ошибки
                    $success = false;
                }
            }
        } else {
            // Если URL'ы изображений не предоставлены, устанавливаем флаг ошибки
            $success = false;
        }

        return response()->json([
            "success" => $success
        ]);
    }


}
