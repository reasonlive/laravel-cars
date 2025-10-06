<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ShopProduct;
use App\Models\Shop;
use App\Models\Product;

class ShopAndProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shop_and_products = ShopProduct::all();
        return view('admin.shopAndProduct.index',compact('shop_and_products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $shops = Shop::where('country','Беларусь')->get();
        $products = Product::all();
        return view('admin.shopAndProduct.add',compact('shops','products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(ShopProduct::where([['country',$request->country],['shop_id',$request->shop_id],['product_id',$request->product_id]])->exists())
            return back()->with('errorTextAdd', 'Вы пытаетесь добавить в магазин товар который там уже существует!');

        $discountedPrice = $request->discounted_price ?? 0;
        $quantity = $request->quantity ?? 0;

        if(isset($request->variable)){
            $shopProduct = ShopProduct::create([
                'country' => $request->country,
                'shop_id' => $request->shop_id,
                'product_id' => $request->product_id,
                'price' => 0,
                'discounted_price' => $discountedPrice,
                'quantity' => $quantity,
                'variable' => 'true',
                'variations' => $request->contacts,
            ]);

            if($shopProduct)
                return redirect(route('shopProduct.index'));

            return back();
            
        }else{
            $shopProduct = ShopProduct::create([
                'country' => $request->country,
                'shop_id' => $request->shop_id,
                'product_id' => $request->product_id,
                'price' => $request->price,
                'discounted_price' => $discountedPrice,
                'quantity' => $quantity,
                'variable' => 'false',
            ]);

            if($shopProduct)
                return redirect(route('shopProduct.index'));

            return back();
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
    public function edit(string $id)
    {
        $shop_and_product = ShopProduct::find($id);
        $shops = Shop::where('country',$shop_and_product->country)->get();
        $products = Product::all();     
        return view('admin.shopAndProduct.edit',compact('shops','products','shop_and_product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $shop_and_product = ShopProduct::find($id);
        if(ShopProduct::where([['country',$request->country],['shop_id',$request->shop_id],['product_id',$request->product_id],['id','!=',$shop_and_product->id]])->exists())
            return back()->with('errorTextAdd', 'Вы пытаетесь добавить в магазин товар который там уже существует!');


         $discountedPrice = $request->discounted_price ?? 0;
         $quantity = $request->quantity ?? 0;

        if(isset($request->variable)){
            $shopProduct = $shop_and_product->update([
                'country' => $request->country,
                'shop_id' => $request->shop_id,
                'product_id' => $request->product_id,
                'price' => 0,
                'discounted_price' => $discountedPrice,
                'quantity' => $quantity,
                'variable' => 'true',
                'variations' => $request->contacts,
            ]);

            if($shopProduct)
                return redirect(route('shopProduct.index'));

            return back();
            
        }else{
            $shopProduct = $shop_and_product->update([
                'country' => $request->country,
                'shop_id' => $request->shop_id,
                'product_id' => $request->product_id,
                'price' => $request->price,
                'discounted_price' => $discountedPrice,
                'quantity' => $quantity,
                'variable' => 'false',
            ]);

            if($shopProduct)
                return redirect(route('shopProduct.index'));

            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $shop = ShopProduct::find($slug);
        if($shop->delete()){
            return 'true';
        } 
        else return 'false';
    }

    public function shopCountryReturn(Request $request){
        $shops = Shop::where('country',$request->selectCountry)->get();
        return $shops;
    }
}
