<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ShopRequest;

use App\Models\Shop;
use Illuminate\Support\Facades\File;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shops = Shop::all();
        return view('admin.shop.index',compact('shops'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.shop.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ShopRequest $request)
    {
        try {
            $imagePath = null;
            if ($request->hasFile('file')) {
                // Получаем файл из запроса
                $file = $request->file('file');

                if ($file->isValid()) {
                    $fileName = time() . '.' . $file->getClientOriginalExtension();

                    // Сохраняем файл в директории uploads/images
                    $file->move(public_path('assets/images'), $fileName);
                    $imagePath = app('url')->to('/')."/assets/images/".$fileName;
                }
            }

            $shop = Shop::create([
                'name' => $request->name,
                'city' => $request->city,
                'description' => $request->description,
                'address' => $request->address,
                'oclock' => $request->oclock,
                'phone' => $request->phone,
                'email' => $request->email,
                'country' => $request->country,
                'image' => $imagePath,
            ]);

            if ($shop) {
                return redirect(route('shop.index'));
            }

            return back();
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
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
        $shop = Shop::find($slug);
        return view('admin.shop.edit',compact('shop'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ShopRequest $request)
    {
        $shop = Shop::query()->findOrFail($request->shop);

        $imagePath = null;
        if ($request->delete_image == "notEdited") {
            $imagePath = $shop->image;
        }
        else if($request->delete_image == "create") {
            $oldPath = $shop->image;

            if ($request->hasFile('file')) {
                // Получаем файл из запроса
                $file = $request->file('file');

                // Проверяем, была ли загрузка файла успешной
                if ($file->isValid()) {
                    // Генерируем уникальное имя файла
                    $fileName = time() . '.' . $file->getClientOriginalExtension();

                    // Сохраняем файл в директории uploads/images
                    $file->move(public_path('assets/images'), $fileName);
                    $imagePath = app('url')->to('/')."/assets/images/".$fileName;

                    $imagePathOld = public_path($oldPath);

                    // Удаление изображения
                    if(File::exists($imagePathOld)) {
                        File::delete($imagePathOld);
                    }
                }
            }
        }
        else {
            $oldPath = $shop->image;
            $imagePathOld = public_path($oldPath);

            // Удаление изображения
            if(File::exists($imagePathOld)) {
                File::delete($imagePathOld);
            }
        }

        $shop = $shop->update([
            'name' => $request->name,
            'city' => $request->city,
            'description' => $request->description,
            'address' => $request->address,
            'oclock' => $request->oclock,
            'phone' => $request->phone,
            'email' => $request->email,
            'country' => $request->country,
            'image' => $imagePath,
        ]);

        if($shop)
            return redirect(route('shop.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $shop = Shop::find($slug);
        return $shop->delete();
    }
}
