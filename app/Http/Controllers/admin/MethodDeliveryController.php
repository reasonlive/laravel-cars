<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MethodDelivery;
use App\Http\Requests\MethodDeliveryRequest;


class MethodDeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $methodDeliverys = MethodDelivery::all();
        return view('admin.methodDelivery.index',['methodDeliverys'=>$methodDeliverys]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.methodDelivery.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MethodDeliveryRequest $request)
    {
        $mathodDelivery = MethodDelivery::create([
            'name' => $request->name,
            'isMoney' => isset($request->isMoney) ? 'true' : 'false',
            'otPrice' => $request->otPrice ? $request->otPrice : 0,
            'price' => $request->price ? $request->price : 0,
            'isAddressUser' => isset($request->isAddressUser) ? 'true' : 'false',
            'country' => $request->country,
        ]);

        if($mathodDelivery)
            return redirect(route('methodDelivery.index'));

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
        $methodDelivery = MethodDelivery::find($id);
        return view('admin.methodDelivery.edit',['methodDelivery'=>$methodDelivery]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mathodDelivery = MethodDelivery::find($id)->update([
            'name_ru' => $request->name_ru,
            'name_kz' => $request->name_kz,
            'isMoney' => isset($request->isMoney) ? 'true' : 'false',
            'otPrice' => $request->otPrice ? $request->otPrice : 0,
            'price' => $request->price ? $request->price : 0,
            'isAddressUser' => isset($request->isAddressUser) ? 'true' : 'false',
            'country' => $request->country,
        ]);

        if($mathodDelivery)
            return redirect(route('methodDelivery.index'));

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $methodDeliverys = MethodDelivery::find($id);
        if($methodDeliverys->delete()){
            return 'true';
        }
        else return 'false';
    }
}
