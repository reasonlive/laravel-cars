<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Metka;

use App\Http\Requests\MetkaRequest;
use Illuminate\Support\Facades\File;

class MetkaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $metkas = Metka::all();
        return view('admin.metka.index',compact('metkas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.metka.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MetkaRequest $request)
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

        $metka = Metka::create([
            'name_ru' => $request->name_ru,
            'name_kz' => $request->name_kz,
            'image'=>$imagePath,
            'order' => $request->order,
            'colorBackground' => $request->colorBackground,
            'colorText' => $request->colorText,
            'activeMain' => isset($request->activeMain) ? true : false,
        ]);

        if($metka)
            return redirect(route('metka.index'));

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
        $metka = Metka::find($id);
        return view('admin.metka.edit',compact('metka'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MetkaRequest $request, string $id)
    {
        $metka = Metka::find($id);

        $imagePath = null;
        if($request->delete_image=="notEdited"){
            $imagePath = $metka->image;
        }
        else if($request->delete_image=="create"){
            $oldPath = $metka->image;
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
            $oldPath = $metka->image;
            $imagePathOld = public_path($oldPath);

            // Удаление изображения
            if(File::exists($imagePathOld)) {
                File::delete($imagePathOld);
            }
        }

        $metkas = $metka->update([
            'name_ru' => $request->name_ru,
            'name_kz' => $request->name_kz,
            'image'=>$imagePath,
            'order' => $request->order,
            'colorBackground' => $request->colorBackground,
            'colorText' => $request->colorText,
            'activeMain' => isset($request->activeMain) ? true : false,
        ]);

        if($metkas)
            return redirect(route('metka.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $metka = Metka::find($id);
        $imgPath = $metka->image;
        if($metka->delete()){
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
