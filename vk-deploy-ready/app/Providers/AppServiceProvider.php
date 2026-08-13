<?php

namespace App\Providers;

use App\Helpers\Frontend\Auth\Socialite;
use App\Models\Locale;
use App\Models\Blog;
use App\Models\Config;
use App\Models\Course;
use App\Models\Slider;
use Barryvdh\TranslationManager\Models\Translation;
use Carbon\Carbon;
use Harimayco\Menu\Facades\Menu;
use Harimayco\Menu\Models\MenuItems;
use Harimayco\Menu\Models\Menus;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

/**
 * Class AppServiceProvider.
 */
class AppServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        
        /*
         * Application locale defaults for various components
         *
         * These will be overridden by LocaleMiddleware if the session local is set
         */

        /*
         * setLocale for php. Enables ->formatLocalized() with localized values for dates
         */
        setlocale(LC_TIME, config('app.locale_php'));


        /*
         * Set the session variable for whether or not the app is using RTL support
         * For use in the blade directive in BladeServiceProvider
         */
//        if (! app()->runningInConsole()) {
//            if (config('locale.languages')[config('app.locale')][2]) {
//                session(['lang-rtl' => true]);
//            } else {
//                session()->forget('lang-rtl');
//            }
//        }

        // Force SSL in production
        if ($this->app->environment() == 'production') {
            //URL::forceScheme('https');
        }

        // Set the default string length for Laravel5.4
        Schema::defaultStringLength(191);

        // Set the default template for Pagination to use the included Bootstrap 4 template
        \Illuminate\Pagination\AbstractPaginator::defaultView('pagination::bootstrap-4');
        \Illuminate\Pagination\AbstractPaginator::defaultSimpleView('pagination::simple-bootstrap-4');


        if(!app()->runningInConsole()){

            // Set Default Configs from the Database as set by Administrator
            if (Schema::hasTable('configs') && config('app.env') != 'local') {
                foreach (Config::all() as $setting) {
                    \Illuminate\Support\Facades\Config::set($setting->key, $setting->value);
                }
            }else{
                \Illuminate\Support\Facades\Config::set('theme_layout',1);
                \Illuminate\Support\Facades\Config::set('favicon_image','1572928728-ssss.png');
                \Illuminate\Support\Facades\Config::set('logo_popup','1572928728-ssss.png');
            }

            /*
            * setLocale to use Carbon source locales. Enables diffForHumans() localized
            */

            Carbon::setLocale(config('app.locale'));
            App::setLocale(config('app.locale'));
            
            if (Schema::hasTable('locales')) {
                $locales = Locale::get();
                // $locales = Locale::pluck('short_name as locale')->toArray();
            }

            view()->composer(['frontend.layouts.partials.right-sidebar', 'frontend-rtl.layouts.partials.right-sidebar'], function ($view) {


                $recent_news = Blog::orderBy('created_at', 'desc')->whereHas('category')->take(2)->get();

                $view->with(compact('recent_news','featured_courses'));
            });

            view()->composer(['frontend.*', 'backend.*', 'frontend-rtl.*','vendor.invoices.*'], function ($view) use($locales) {

            //    if (Schema::hasTable('ltm_translations')) {
            //        $locales = Translation::groupBy('locale')->pluck('locale')->toArray();

            //    }
            //    $view->with(compact('locales'));

                $locales = $locales->pluck('short_name')->toArray();
                $appCurrency = getCurrency(config('app.currency'));

                // testing
                $view->with(compact('locales','appCurrency'));

            });

        view()->composer(['frontend.*', 'frontend-rtl.*'], function ($view) {

            $global_featured_course = Course::withoutGlobalScope('filter')
                ->whereHas('category')
                ->where('published', '=', 1)
                ->where('featured', '=', 1)->where('trending', '=', 1)->first();

            $featured_courses = Course::withoutGlobalScope('filter')->where('published', '=', 1)
                ->whereHas('category')
                ->where('featured', '=', 1)->take(8)->get();



            $view->with(compact('global_featured_course','featured_courses'));
        });

            view()->composer(['backend.*'], function ($view) use($locales) {

                $locale_full_name = 'English';
                // This variable was being sent hard coded
                // I am adding these comments here if in case in the future this particular functionality is required -- Rishabh
                // I refactored previous code to this
                // $locale_full_name = $locales->where('short_name',config('app.locale'))->first();
                // isset($locale_full_name) ? $locale_full_name = $locale_full_name->name : $locale_full_name='English';

                $view->with(compact('locale_full_name'));
            });

        }

    }

    // function menuList($array)
    // {
    //     $temp_array = array();
    //     foreach ($array as $item) {
    //         if ($item->getsons($item->id)->except($item->id)) {
    //             $item->subs = $this->menuList($item->getsons($item->id)->except($item->id)); // here is the recursion
    //             $temp_array[] = $item;
    //         }
    //     }
    //     return $temp_array;
    // }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    
        \Illuminate\Support\Collection::macro('lists', function ($a, $b = null) {
            return collect($this->items)->pluck($a, $b);
        });
    }
}
