<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Pageconstruct;
use App\Models\Shop;

class PageController extends Controller
{
    public function about(){

        $pageconstruct = Pageconstruct::where('slug','about')->first();
        return view('site.page.about', compact('pageconstruct'));

    }

    public function contact_us(){
        $pageconstruct = Pageconstruct::where('slug','contact-us')->first();

        $country = get_country_from_cookie();
        $shops = Shop::where('country',$country)->get();

        return view('site.page.contact_us',compact('pageconstruct','shops'));
    }

    public function garantiya_kachestva(){
        $pageconstruct = Pageconstruct::where('slug','garantiya-kachestva')->first();
        return view('site.page.garantia', compact('pageconstruct'));

    }

    public function dostavka_i_oplata(){
        return view('site.page.dostavka_i_oplata');
    }

    public function dostavka_i_oplata_rus(){
        return view('site.page.dostavka_i_oplata_rus');
    }

    public function franshiza(){
        $pageconstruct = Pageconstruct::where('slug','franshiza')->first();
        return view('site.page.franshiza', compact('pageconstruct'));

    }

    public function sistema_loyalnosti(){
        $pageconstruct = Pageconstruct::where('slug','sistema_loyalnosti')->first();
        return view('site.page.sistema_loyalnosti', compact('pageconstruct'));
    }

    public function podarichnyi_sertificat(){
        $pageconstruct = Pageconstruct::where('slug','podarichnyi_sertificat')->first();
        return view('site.page.podarichnyi_sertificat', compact('pageconstruct'));

    }

    public function informacia_dly_clientov(){
        $pageconstruct = Pageconstruct::where('slug','informacia_dly_clientov')->first();
        return view('site.page.informacia_dly_clientov', compact('pageconstruct'));
    }

    public function models(){
        $pageconstruct = Pageconstruct::where('slug','models')->first();
        return view('site.page.models', compact('pageconstruct'));
    }

    public function kuzovnoy_remont(){
        $pageconstruct = Pageconstruct::where('slug','kuzovnoy-remont')->first();
        return view('site.page.kuzovnoy_remont', compact('pageconstruct'));
    }

    public function tehosmotr(){
        $pageconstruct = Pageconstruct::where('slug','tehosmotr')->first();
        return view('site.page.tehosmotr', compact('pageconstruct'));
    }

    public function politika_obrabotki_personalnyh_dannyh(){
        $pageconstruct = Pageconstruct::where('slug','politika-obrabotki-personalnyh-dannyh')->first();
        return view('site.page.politika_obrabotki_personalnyh_dannyh', compact('pageconstruct'));
    }

    public function vw_centr(){
        $pageconstruct = Pageconstruct::where('slug','vw-centr')->first();
        return view('site.page.vw_centr', compact('pageconstruct'));
    }

    public function skoda_centr(){
        $pageconstruct = Pageconstruct::where('slug','skoda-centr')->first();
        return view('site.page.skoda_centr', compact('pageconstruct'));
    }

    public function kia_centr(){
        $pageconstruct = Pageconstruct::where('slug','kia-centr')->first();
        return view('site.page.kia_centr', compact('pageconstruct'));
    }

    
    public function haval_centr(){
        $pageconstruct = Pageconstruct::where('slug','haval-centr')->first();
        return view('site.page.haval_centr', compact('pageconstruct'));
    }

    public function jac_centr(){
        $pageconstruct = Pageconstruct::where('slug','jac-centr')->first();
        return view('site.page.jac_centr', compact('pageconstruct'));
    }

    public function bestune_centr(){
        $pageconstruct = Pageconstruct::where('slug','bestune-centr')->first();
        return view('site.page.bestune_centr', compact('pageconstruct'));
    }

      public function bosch_centr(){
        $pageconstruct = Pageconstruct::where('slug','bosch-avtoservis')->first();
        return view('site.page.bosch_centr', compact('pageconstruct'));
    }

    public function page($slug)
    {
        return view('site.page', ['page' => Pageconstruct::where('slug', $slug)->first()]);
    }
}


