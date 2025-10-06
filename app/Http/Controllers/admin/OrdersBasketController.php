<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Basket;
use App\Models\BasketItem;

class OrdersBasketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Сортируем заказы от старых к новым по id
        $baskets = Basket::orderBy('id', 'desc')->get();
        return view('admin.ordersBasket.index', compact('baskets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $basket = Basket::find($id);
        $basket_items = BasketItem::where('basket_id', $basket->id)->get();
        return view('admin.ordersBasket.edit', compact('basket', 'basket_items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Найдите корзину по идентификатору
        $basket = Basket::find($id);

        // Проверьте, существует ли корзина
        if ($basket) {
            // Обновите корзину с помощью данных из запроса
            $basket->update([
                'obrabotka' => $request->obrabotka,
                'messageDostavka_ru' => $request->messageDostavka_ru,
                'messageDostavka_kz' => $request->messageDostavka_kz,
            ]);

            // Обновите элементы корзины, если поле 'oplata' присутствует в запросе
            if (isset($request->oplata)) {
                BasketItem::where('basket_id', $basket->id)->whereIn('id', $request->oplata)->update([
                    'no_payment' => 1,
                ]);
                BasketItem::where('basket_id', $basket->id)->whereNotIn('id', $request->oplata)->update([
                    'no_payment' => 0,
                ]);
            } else {
                BasketItem::where('basket_id', $basket->id)->update([
                    'no_payment' => 0,
                ]);
            }
        } else {
            // Обработайте случай, когда корзина не найдена
            return redirect()->back()->withErrors(['message' => 'Корзина не найдена']);
        }

        // Перенаправьте обратно на страницу списка корзин
        return redirect(route('ordersBasket.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
