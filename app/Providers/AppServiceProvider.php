<?php

namespace App\Providers;

use App\Models\AutoBody;
use App\Models\Brand;
use App\Models\Shop;
use App\Models\SiteSettings;
use App\Utils\ExcelUtils;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

use App\Models\Category;
use App\Models\Discount;
use PhpOffice\PhpSpreadsheet\Calculation\Web\Service;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ExcelUtils::class, function () {
            return new ExcelUtils();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['site.include.header2','site.include.headerMobile'], function ($view) {
            $categories = Category::all();
            $brands = Brand::all();
            $settings = SiteSettings::find(1);
            $shops = Shop::all();
            $view
                ->with('categories', $categories)
                ->with('brands', $brands)
                ->with('settings', $settings)
                ->with('shops', $shops)
                ;
        });

        View::composer(['site.include.footer'], function ($view) {
            $settings = SiteSettings::find(1);

            $view->with('settings', $settings);
        });

        View::composer(['site.index'], function ($view) {
            $autoBodies = AutoBody::all();
            $view->with('autoBodies', $autoBodies);
        });

    }
}
