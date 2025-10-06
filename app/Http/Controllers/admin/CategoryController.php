<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorys = Category::all();
        return view('admin.category.index',compact('categorys'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorys = Category::all();
        return view('admin.category.add',compact('categorys'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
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

        $category = new Category();
        $category->name = $request->get('name');
        $category->image = $imagePath;
        $category->order = $request->get('order');

        if ($parent_id = $request->get('parent_id')) {
            $category->parent_id = $parent_id;
        }

        if($category->save()) {
            return redirect(route('category.index'));
        }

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
        $categoryEdit = Category::where('slug',$slug)->first();
        $categorys = Category::all();
        return view('admin.category.edit',compact('categoryEdit','categorys'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, string $slug)
    {
        $category = Category::query()->where('slug', $slug)->first();
        $imagePath = null;

        if($request->delete_image=="notEdited"){
            $imagePath = $category->image;
        }
        else if($request->delete_image=="create"){
            $oldPath = $category->image;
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
            $oldPath = $category->image;
            $imagePathOld = public_path($oldPath);

            // Удаление изображения
            if(File::exists($imagePathOld)) {
                File::delete($imagePathOld);
            }
        }

        $updatable = [
            'name' => $request->get('name'),
            'image' => $imagePath,
            'order' => $request->get('order'),
        ];

        if ($parentId = $request->parent_id) {
            $updatable['parent_id'] = $parentId;
        }

        if ($category->update($updatable)) {
            return redirect(route('category.index'));
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $category = Category::where('slug',$slug)->first();
        $imgPath = $category->image;
        if($category->delete()){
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
