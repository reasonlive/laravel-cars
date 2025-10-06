<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;

use App\Models\Discount;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $discounts = Discount::all();
        return view('admin.discount.index',compact('discounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $templates = Template::all();
        return view('admin.discount.add', compact('templates'));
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

        $discount = new Discount();
        $discount->name = $request->name;
        $discount->slug = Str::slug($request->name);
        $discount->description = $request->description;
        $discount->short_description = $request->short_description;
        $discount->image = $imagePath;
        $discount->use_constructor = $use_constructor_boolean;
        $discount->constructor_page_link = $constructor_page_link;
        $discount->order = $request->order;

        /*$discount = Discount::create([
            'name'=> $request->name,
            'slug' => ,
            'description' => $request->description,
            'short_description' => $request->short_description,
            'image'=>$imagePath,
            'use_constructor'=>$use_constructor_boolean,
            'constructor_page_link'=>$constructor_page_link
        ]);*/

        if($discount->save())
            return redirect(route('discount.index'));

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
        $discount = Discount::where('slug',$slug)->first();
        $templates = Template::all();
        return view('admin.discount.edit',compact('discount', 'templates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        $discount = Discount::where('slug',$slug)->first();


        $imagePath = null;
        if($request->delete_image=="notEdited"){
            $imagePath = $discount->image;
        }
        else if($request->delete_image=="create"){
            $oldPath = $discount->image;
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
            $oldPath = $discount->image;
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

        $updatable = [
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'short_description' => $request->short_description,
            'image' => $imagePath,
            'use_constructor'=>$use_constructor_boolean,
            'constructor_page_link'=>$constructor_page_link,
            'order' => $request->order,
            'name'=> $request->get('name'),
        ];

        if ($discount->update($updatable)) {
            return redirect(route('discount.index'));
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $discount = Discount::where('slug',$slug)->first();
        $imgPath = $discount->image;
        if($discount->delete()){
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
