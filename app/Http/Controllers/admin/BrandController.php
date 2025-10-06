<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Brand;
use App\Http\Requests\BrandRequest;
use Illuminate\Support\Facades\File;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::all();
        return view('admin.brand.index',compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brand.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandRequest $request)
    {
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

        $brand = Brand::create([
            'name' => $request->name,
            'image'=>$imagePath,
            'order' => $request->order,
        ]);

        if($brand)
            return redirect(route('brand.index'));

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
        $brand = Brand::where('slug',$slug)->first();
        return view('admin.brand.edit',compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BrandRequest $request, string $slug)
    {
        $brand = Brand::where('slug',$slug)->first();

        $imagePath = null;
        if($request->delete_image=="notEdited"){
            $imagePath = $brand->image;
        }
        else if($request->delete_image=="create"){
            $oldPath = $brand->image;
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
        }else{
            $imagePath = null;
            $oldPath = $brand->image;
            $imagePathOld = public_path($oldPath);

            // Удаление изображения
            if(File::exists($imagePathOld)) {
                File::delete($imagePathOld);
            }
        }

        $brande = $brand->update([
            'name' => $request->name,
            'image'=>$imagePath,
            'order' => $request->order,
        ]);

        if($brande)
            return redirect(route('brand.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $brand = Brand::where('slug',$slug)->first();
        $imgPath = $brand->image;
        if($brand->delete()){
            $imagePathOld = public_path($imgPath);

            // Удаление изображения
            if(File::exists($imagePathOld)) {
                File::delete($imagePathOld);
            }
            return 'true';
        }
        else return 'false';
    }
}
