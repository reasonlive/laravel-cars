<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Attribute;

use App\Http\Requests\AttributeRequest;

class AttributeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attributes = Attribute::all();
        return view('admin.attribute.index',compact('attributes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.attribute.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AttributeRequest $request)
    {
        $attribute = Attribute::create([
            'name'=> $request->name,
            'order'=> $request->order,
            'haracteristic'=> $request->haracteristic,
            // 'type_attribut'=> $request->type_attribut,
            'filter'=> $request->filter,
        ]);

        if($attribute)
            return redirect(route('attribute.index'));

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
        $attribute = Attribute::where('slug',$slug)->first();
        return view('admin.attribute.edit',compact('attribute'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        $attribute = Attribute::where('slug',$slug)->first();

        $attribute->update([
            'name'=> $request->name,
            'order'=> $request->order,
            'haracteristic'=> $request->haracteristic,
            // 'otobrazhenie'=> $request->otobrazhenie,
            // 'type_attribut'=> $request->type_attribut,
            'filter'=> $request->filter,
        ]);

        if($attribute)
            return redirect(route('attribute.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $attribute = Attribute::where('slug',$slug)->first();
        if($attribute->delete()){
            return 'true';
        }
        else return 'false';
    }
}
