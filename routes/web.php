<?php

use App\Http\Controllers\site\PageController;
use App\Http\Controllers\site\ProfileController;
use App\Http\Controllers\site\TicketController;
use Illuminate\Support\Facades\Route;

use App\Models\Cart;
use App\Http\Controllers\site\CartController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;

use App\Events\MessageSent;
use App\Models\Message;

use App\Models\Product;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


/*Route::post('/pusher/auth', function (Illuminate\Http\Request $request) {
    return Broadcast::auth($request);
});*/

// Route::get('/send-test-message', function () {
//     // dd(auth()->user()->id);
//     // $message = Message::create([
//     //     'user_id' => auth()->user()->id,
//     //     'message' => 'Hello, World!',
//     // ]);

//     $message = Message::create([
//         'user_id' => 49,
//         'message' => 'ЧТО ТО НОВОЕ ТЕПЕРЬ 2.0',
//         'type' => 'admin',
//     ]);

//     broadcast(new MessageSent($message));

//     return 'Message sent!';
// });

// Route::get('/testMessage', function(){
//     return view('testmessage');
// })->name('verify');

// ТУТ ПОМЕНЯЙ!
Route::get('/verif', function(){
    return view('site.auth.verificate_email');
})->name('verify');

Route::get('/info', [\App\Http\Controllers\site\InfoController::class, 'index'])->name('info');
Route::get('/info/{slug}', [\App\Http\Controllers\site\InfoController::class, 'actionPage'])->name('info.action');

//обратная связь
Route::post('/obratnayaMessage', 'App\Http\Controllers\site\MailController@obratnayaMessage');
Route::post('/franshizaMessage', 'App\Http\Controllers\site\MailController@franshizaMessage');

Route::get('/', 'App\Http\Controllers\site\MainController@index')->name('home');

//каталог
Route::get('/catalog', 'App\Http\Controllers\site\CatalogController@indexAll')->name('catalogAll');
Route::get('/catalog/{slug}', 'App\Http\Controllers\site\CatalogController@index')->name('catalog');

//Поиск
Route::get('/search', 'App\Http\Controllers\site\CatalogController@search')->name('search');

 //страница продукта
 Route::get('/product/{slug}', 'App\Http\Controllers\site\ProductDetailController@productDetails')->name('site.product');

//страница о нас
Route::get('/about', 'App\Http\Controllers\site\PageController@about')->name('about');

// страница система лояльности
Route::get('/sistema_loyalnosti', 'App\Http\Controllers\site\PageController@sistema_loyalnosti')->name('sistema_loyalnosti');

//страница подарочный сертификат
Route::get('/podarichnyi_sertificat', 'App\Http\Controllers\site\PageController@podarichnyi_sertificat')->name('podarichnyi_sertificat');

//страница информация для клиентов
Route::get('/informacia_dly_clientov', 'App\Http\Controllers\site\PageController@informacia_dly_clientov')->name('informacia_dly_clientov');


//контакты
Route::get('/contact-us', 'App\Http\Controllers\site\PageController@contact_us')->name('contact_us');

//кузовной ремонт
Route::get('/kuzovnoy-remont', 'App\Http\Controllers\site\PageController@kuzovnoy_remont')->name('kuzovnoy_remont');

//техосмотр
Route::get('/tehosmotr', 'App\Http\Controllers\site\PageController@tehosmotr')->name('tehosmotr');

//политика обработки персональных данных
Route::get('/politika-obrabotki-personalnyh-dannyh', 'App\Http\Controllers\site\PageController@politika_obrabotki_personalnyh_dannyh')->name('politika_obrabotki_personalnyh_dannyh');

//vw центр
Route::get('/vw-centr', 'App\Http\Controllers\site\PageController@vw_centr')->name('vw_centr');

//skoda центр
Route::get('/skoda-centr', 'App\Http\Controllers\site\PageController@skoda_centr')->name('skoda_centr');

//kia центр
Route::get('/kia-centr', 'App\Http\Controllers\site\PageController@kia_centr')->name('kia_centr');

//haval центр
Route::get('/haval-centr', 'App\Http\Controllers\site\PageController@haval_centr')->name('haval_centr');

//jac центр
Route::get('/jac-centr', 'App\Http\Controllers\site\PageController@jac_centr')->name('jac_centr');

//bestune центр
Route::get('/bestune-centr', 'App\Http\Controllers\site\PageController@bestune_centr')->name('bestune_centr');

//bosh центр
Route::get('/bosch-avtoservis', 'App\Http\Controllers\site\PageController@bosch_centr')->name('bosch_centr');


Route::get('/politika-konfidencialinosti', function(){
    return view('site.page.politica');
})->name('politika_konfidencialinosti');

//страница о нас
Route::get('/garantiya-kachestva', 'App\Http\Controllers\site\PageController@garantiya_kachestva')->name('garantiya_kachestva');
Route::get('/dostavka-i-oplata', 'App\Http\Controllers\site\PageController@dostavka_i_oplata')->name('dostavka_i_oplata');
Route::get('/dostavka-i-oplata-rus', 'App\Http\Controllers\site\PageController@dostavka_i_oplata_rus')->name('dostavka_i_oplata_rus');
Route::get('/franshiza', 'App\Http\Controllers\site\PageController@franshiza')->name('franshiza');


//страница избранного
Route::get('/wishlist', 'App\Http\Controllers\site\WishlistController@index')->name('wishlist');


Route::post('/newOrder', 'App\Http\Controllers\site\BasketController@newOrder');


Route::post('/set-cookie-site', 'App\Http\Controllers\site\CookiesController@setCookieElement');
Route::post('/set-cookie', 'App\Http\Controllers\site\CookiesController@setCookie');
Route::get('/check-cookie', 'App\Http\Controllers\site\CookiesController@checkCookie');

Route::post('/set-cookie-language', 'App\Http\Controllers\site\CookiesController@setCookieLanguage');
Route::post('/set-cookie-country', 'App\Http\Controllers\site\CookiesController@setCookieCountry');

//работа с корзиной
Route::post('/cart/add', [CartController::class, 'addToCart']);
Route::get('/cart-order', [CartController::class, 'getCart'])->name('cartOrder');
Route::get('/plasing-an-order', [CartController::class, 'placingAnOrder'])->name('plasingAnOrder');
Route::post('/cart/update', [CartController::class, 'updateCart']);
Route::post('/cart/remove', [CartController::class, 'removeFromCart']);
Route::post('/cart/plus', [CartController::class, 'cartPlus']);
Route::post('/cart/minus', [CartController::class, 'cartMinus']);
Route::get('/cart/count', [CartController::class, 'getCartCount']);
Route::post('/cart/deleteOrderCartProduct', [CartController::class, 'deleteOrderCartProduct']);

Route::get('/discount/{slug}', 'App\Http\Controllers\site\InfoController@actionPage')->name('actionPage');



// Route::get('/{any}','App\Http\Controllers\MainController@index')->where('any','.*');
Route::middleware(['guest:web'])->group(function () {

    // Route::get('/login', function(){
    //     return view('site.auth.login');
    // });

    Route::get('/forgot-password', 'App\Http\Controllers\admin\AuthController@forgoutPasswordIndex')->name('forgout-password');
    Route::post('/forgout-password-send', 'App\Http\Controllers\admin\AuthController@forgoutPassword');


    //страница регистрации
    Route::get('/registration', 'App\Http\Controllers\admin\AuthController@registration')->name('registration');
    Route::post('/registrationUser', 'App\Http\Controllers\admin\AuthController@registrationUser')->name('registrationUser');



    //страница входа
    Route::get('/authorization', 'App\Http\Controllers\admin\AuthController@index')->name('login');
    //страница авторизации
    Route::post('/login_auth', 'App\Http\Controllers\admin\AuthController@login')->name('login_auth');
});

Route::middleware(['auth:web'])
    ->prefix('profile')
    ->group(function () {

        Route::get('/', [ProfileController::class, 'index'])->name('profile');
        Route::get('/notifications', [ProfileController::class, 'notifications'])->name('profile.notifications');
        Route::get('/points', [ProfileController::class, 'points'])->name('profile.points');

        Route::get('/garage', [ProfileController::class, 'garage'])->name('profile.garage');
        Route::get('/garage/add', [ProfileController::class, 'garageAdd'])->name('profile.garage.add');
        Route::get('/garage/{userAuto:id}', [ProfileController::class, 'myCar'])->name('profile.garage.car');


        Route::get('/requests', [ProfileController::class, 'requests'])->name('profile.requests');
        Route::get('/requests/{ticket:id}', [ProfileController::class, 'ticket'])->name('profile.ticket');
        Route::get('/repair', [ProfileController::class, 'repair'])->name('profile.repair');
        Route::get('/support', [ProfileController::class, 'support'])->name('profile.support');

        #form
        Route::post('/save-car', [ProfileController::class, 'saveCar'])->name('profile.save.car');

    Route::post('/change-password', 'App\Http\Controllers\admin\AuthController@changePassword')->name('changePassword');
    Route::post('/update-profile', 'App\Http\Controllers\admin\AuthController@updateProfile')->name('updateProfile');

    Route::get('/logout', 'App\Http\Controllers\admin\AuthController@logout')->name('logout');

    Route::post('/add-edit-wishlist', 'App\Http\Controllers\site\WishlistController@updateWishlistProduct');

    Route::post('/new_reviews_user', 'App\Http\Controllers\site\ReviewsController@newReviews')->name('new_reviews_user');
    Route::get('/list-orders', 'App\Http\Controllers\site\ProfileController@listOrders')->name('list_orders');


    Route::post('/change-profile', [ProfileController::class, 'changeProfile']);
    Route::post('/upload-profile-image', [ProfileController::class, 'uploadImage']);

    Route::post('/tickets/store', [TicketController::class, 'store'])->name('tickets.store');
    Route::post('/tickets/update', [TicketController::class, 'update'])->name('tickets.update');

});

Route::middleware(['auth:web', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {

        return view('admin.index');
    })->name('dashboard');

    //выход из аккаунта
    // Route::get('/logout', 'App\Http\Controllers\admin\AuthController@logout')->name('logout');
    Route::get('/import', 'App\Http\Controllers\admin\ImportController@index')->name('import');

    Route::post('/importProduct', 'App\Http\Controllers\admin\ImportController@importProduct')->name('importFile');


    Route::resource('redactor', 'App\Http\Controllers\admin\RedactorController');
    Route::get('/site-settings', 'App\Http\Controllers\admin\RedactorController@siteSettings')
        ->name('redactor.site-settings');
    Route::post('/site-settings', 'App\Http\Controllers\admin\RedactorController@updateSiteSettings')
        ->name('redactor.update-site-settings');

    Route::resource('user', 'App\Http\Controllers\admin\UserController');
    Route::resource('category', 'App\Http\Controllers\admin\CategoryController');
    // Route::resource('tag', 'App\Http\Controllers\admin\TagController');
    Route::resource('attribute', 'App\Http\Controllers\admin\AttributeController');
    Route::resource('methodDelivery', 'App\Http\Controllers\admin\MethodDeliveryController');
    Route::resource('variant', 'App\Http\Controllers\admin\VariantController');
    Route::resource('brand', 'App\Http\Controllers\admin\BrandController');
    Route::resource('product', 'App\Http\Controllers\admin\ProductController');

    Route::resource('shop', 'App\Http\Controllers\admin\ShopController')->except(['store', 'update']);
    Route::post('shop/store', 'App\Http\Controllers\admin\ShopController@store')->name('shop.store');
    Route::post('shop/update', 'App\Http\Controllers\admin\ShopController@update')->name('shop.update');

    Route::post('product-variant', 'App\Http\Controllers\admin\ProductController@productVariant');
    Route::post('productCreateImages', 'App\Http\Controllers\admin\ProductController@productCreateImages');
    Route::post('deleteImage', 'App\Http\Controllers\admin\ProductController@deleteImage');

    Route::resource('discount', 'App\Http\Controllers\admin\DiscountController');

    Route::resource('blog', 'App\Http\Controllers\admin\BlogController');

    Route::resource('/orders', 'App\Http\Controllers\admin\OrderPageController');

    Route::resource('metka', 'App\Http\Controllers\admin\MetkaController');

    Route::resource('shopProduct', 'App\Http\Controllers\admin\ShopAndProductController');
    Route::post('shopCountryReturn', 'App\Http\Controllers\admin\ShopAndProductController@shopCountryReturn');

    Route::resource('ordersBasket', 'App\Http\Controllers\admin\OrdersBasketController');

    Route::resource('banner', 'App\Http\Controllers\admin\BannerController');


    Route::get('mainPage', 'App\Http\Controllers\admin\MainPageController@index')->name('mainPage');


    Route::get('messenger', 'App\Http\Controllers\admin\MessengerController@index')->name('messenger');
    Route::post('getMessagesUser', 'App\Http\Controllers\admin\MessengerController@getMessagesUser');
    Route::post('addNewMessageUser', 'App\Http\Controllers\admin\MessengerController@addNewMessageUser');
    Route::post('readMessageUser', 'App\Http\Controllers\admin\MessengerController@readMessageUser');
    //getMessagesUser

    // Route::resource('seo', 'App\Http\Controllers\admin\SeoPageController');

    // Route::post('/ajaxSaveProduct', 'App\Http\Controllers\admin\SeoPageController@ajaxSaveProduct');

});

Route::get('/service/1c/car/history', [\App\Http\Controllers\Api\ServiceCenterRequestsController::class, 'getCarRepairHistory'])
->name('1c.car.history');

Route::get('/service/1c/car/list', [\App\Http\Controllers\Api\ServiceCenterRequestsController::class, 'get1cCars'])
->name('1c.car.list');

Route::get('/{slug}', [PageController::class, 'page'])->name('page.page');
