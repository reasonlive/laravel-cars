<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\AttributeVariant;
use App\Models\Attribute;
use App\Http\Requests\VariantRequest;
use Illuminate\Support\Facades\File;

class VariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $variants = AttributeVariant::all();
        return view('admin.variant.index',compact('variants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $attributes = Attribute::all();
        return view('admin.variant.add',compact('attributes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VariantRequest $request)
    {
        $variant = AttributeVariant::create([
            'name'=> $request->name,
            'order' => $request->order,
            'attribute_id'=>$request->attribute_id,
        ]);

        if($variant)
            return redirect(route('variant.index'));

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
        $attributes = Attribute::all();
        $variant = AttributeVariant::find($id);
        return view('admin.variant.edit',compact('variant','attributes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VariantRequest $request, string $id)
    {
        // dd($request);
        $variant = AttributeVariant::find($id);

        $variant->update([
            'name'=> $request->name,
            'order' => $request->order,
            'attribute_id'=>$request->attribute_id,
        ]);

        if($variant)
            return redirect(route('variant.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $variant = AttributeVariant::find($id);
        $imgPath = $variant->image;
        if($variant->delete()){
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
