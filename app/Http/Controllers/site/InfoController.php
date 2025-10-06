<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

use App\Models\Discount;

class InfoController extends Controller
{
    public function actionPage($slug)
    {
        $action = Discount::where('slug', $slug)->first();
        if (!$action) {
            $action = Blog::where('slug', $slug)->first();
        }

        return view('site.action.action_page', compact('action'));
    }

    public function index()
    {
        $discounts = Discount::all();
        $news = Blog::all();
        return view('site.page.info', compact('discounts','news'));
    }
}
