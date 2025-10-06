<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Http\Requests\BlogRequest;
use Illuminate\Support\Facades\File;

use App\Models\Template;


class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::all();
        return view('admin.blog.index',compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $templates = Template::all();
        return view('admin.blog.add', compact('templates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('file')) {
            // Получаем файл из запроса
            $file = $request->file('file');

            if ($file->isValid()) {
                $fileName = time() . '.' . $file->getClientOriginalExtension();

                // Сохраняем файл в директории uploads/images
                $file->move(public_path('uploads/images'), $fileName);
                $imagePath = "uploads/images/".$fileName;
            }
        }

        $use_constructor = $request->select_page_type;
        if ($use_constructor == 'use_constructor') {
            $use_constructor_boolean = true;
            $constructor_page_link = $request->use_template;
        } else {
            $use_constructor_boolean = false;
            $constructor_page_link = null;
        }

        $blog = Blog::create([
            'name'=> $request->name,
            'description' => $request->description,
            'short_description' => $request->short_description,
            'image'=>$imagePath,
            'use_constructor'=>$use_constructor_boolean,
            'constructor_page_link'=>$constructor_page_link
        ]);

        if($blog)
            return redirect(route('blog.index'));

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $templates = Template::all();
        $blog = Blog::where('slug',$slug)->first();
        return view('admin.blog.edit',compact('blog', 'templates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogRequest $request, string $slug)
    {
        $blog = Blog::where('slug',$slug)->first();

        $imagePath = null;
        if($request->delete_image=="notEdited"){
            $imagePath = $blog->image;
        }
        else if($request->delete_image=="create"){
            $oldPath = $blog->image;
            if ($request->hasFile('file')) {
                // Получаем файл из запроса
                $file = $request->file('file');

                // Проверяем, была ли загрузка файла успешной
                if ($file->isValid()) {
                    // Генерируем уникальное имя файла
                    $fileName = time() . '.' . $file->getClientOriginalExtension();

                    // Сохраняем файл в директории uploads/images
                    $file->move(public_path('uploads/images'), $fileName);
                    $imagePath = "uploads/images/".$fileName;

                    $imagePathOld = public_path($oldPath);

                    // Удаление изображения
                    if(File::exists($imagePathOld)) {
                        File::delete($imagePathOld);
                    }
                }
            }
        }else{
            $imagePath = null;
            $oldPath = $blog->image;
            $imagePathOld = public_path($oldPath);

            // Удаление изображения
            if(File::exists($imagePathOld)) {
                File::delete($imagePathOld);
            }
        }

        $use_constructor = $request->select_page_type;
        if ($use_constructor == 'use_constructor') {
            $use_constructor_boolean = true;
            $constructor_page_link = $request->use_template;
        } else {
            $use_constructor_boolean = false;
            $constructor_page_link = null;
        }

        $blog->update([
            'name'=> $request->name,
            'description' => $request->description,
            'short_description' => $request->short_description,
            'image' => $imagePath,
            'use_constructor'=>$use_constructor_boolean,
            'constructor_page_link'=>$constructor_page_link
        ]);

        if($blog)
            return redirect(route('blog.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $blog = Blog::where('slug',$slug)->first();
        $imgPath = $blog->image;
        if($blog->delete()){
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
