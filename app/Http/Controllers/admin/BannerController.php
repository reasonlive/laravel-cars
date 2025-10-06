<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Baner;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Baner::all();
        return view('admin.banner.index',compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.banner.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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

        $slugElement = '';
        if($request->type_url=="product"){
            $slugElement = $request->product_slug;
        }else if($request->type_url=="action"){
            $slugElement = $request->action_slug;
        }else if($request->type_url=="Brand"){
            $slugElement = $request->brand_slug;
        }else if($request->type_url=="noUrl"){
            $slugElement = null;
        }else{
            $slugElement = $request->metka_slug;
        }


        $banner = Baner::create([
            'image'=>$imagePath,
            'type_url' => $request->type_url,
            'slug'=>$slugElement,
            'country'=>$request->country,
        ]);

        if($banner)
            return redirect(route('banner.index'));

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
    public function edit(string $id)
    {
        $banner = Baner::find($id);
        return view('admin.banner.edit',compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $banner = Baner::find($id);

        $imagePath = null;
        if($request->delete_image=="notEdited"){
            $imagePath = $banner->image;
        }
        else if($request->delete_image=="create"){
            $oldPath = $banner->image;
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
            $oldPath = $banner->image;
            $imagePathOld = public_path($oldPath);

            // Удаление изображения
            if(File::exists($imagePathOld)) {
                File::delete($imagePathOld);
            }
        }

        $slugElement = '';
        if($request->type_url=="product"){
            $slugElement = $request->product_slug;
        }else if($request->type_url=="action"){
            $slugElement = $request->action_slug;
        }else if($request->type_url=="Brand"){
            $slugElement = $request->brand_slug;
        }else if($request->type_url=="noUrl"){
            $slugElement = null;
        }else{
            $slugElement = $request->metka_slug;
        }


        $banner->update([
            'image'=>$imagePath,
            'type_url' => $request->type_url,
            'slug'=>$slugElement,
            'country'=>$request->country,
        ]);

        if($banner)
            return redirect(route('banner.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $banner = Baner::find($id);
        $imgPath = $banner->image;
        if($banner->delete()){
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
