<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Shop;

class ShopController extends Controller
{

    public function index(){

        // Получаем аутентифицированного пользователя по токену
        $user = Auth::user();
        
        // Если пользователь аутентифицирован, используем его страну для запроса магазинов
        if ($user) {
            $country = $user->country;
            $shops = Shop::where('country', $country)->get();
            return response()->json([
                'status' => 'success',
                'shops' => $shops,
            ]);
        } else {
            // Если пользователь не аутентифицирован, возвращаем сообщение об ошибке
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
    }
}
