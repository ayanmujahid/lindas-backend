<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Setting;
use Exception;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        Schema::defaultStringLength(191);
        try {

            $setting = Setting::first();
            $settingvalue = json_decode($setting->value)->website_details ?? '';
            $categories =  Category::where('parent_id', 0)->where('is_active', 1)->where('is_featured', 1)->get();
            Relation::morphMap([
                'App\Models\Public/category' => \App\Models\Category::class,
            ]);

            View::share(['global_categories' => $categories, 'setting_value' => json_decode($settingvalue)]);
        } catch (\Exception $ex) {
        }
    }
}
