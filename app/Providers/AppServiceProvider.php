<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\GeneralSetting;
use App\Models\Category;
use App\Models\Brand;
use App\Models\SocialMedia;
use App\Models\Contact;
use App\Models\CreatePage;
use App\Models\OrderStatus;
use App\Models\EcomPixel;
use App\Models\GoogleTagManager;
use App\Models\Order;
use App\Models\IncompleteOrder;

use App\Models\PaymentGateway;
use Config;
use Session;
use Illuminate\Support\Str;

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
        if (env('FORCE_PUBLIC_PATH', false)) {
            $rootUrl = rtrim(config('app.url') ?: url('/'), '/');
            $assetBase = Str::endsWith($rootUrl, '/public') ? $rootUrl : ($rootUrl . '/public');
            config(['app.asset_url' => $assetBase]);
        }
        // Force HTTPS and correct URL generation for cPanel/Production ONLY
        // Do NOT force URLs in local environment - allows php artisan serve to work correctly
        if (config('app.env') === 'production') {
            // Force HTTPS in production
            if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
                \URL::forceScheme('https');
            }

            // Force root URL from APP_URL in production only
            if (config('app.url')) {
                \URL::forceRootUrl(config('app.url'));
            }
        }
        $shurjopay = PaymentGateway::where(['status' => 1, 'type' => 'shurjopay'])->first();
        if ($shurjopay) {

            Config::set(['shurjopay.apiCredentials.username' => $shurjopay->username]);
            Config::set(['shurjopay.apiCredentials.password' => $shurjopay->password]);
            Config::set(['shurjopay.apiCredentials.prefix' => $shurjopay->prefix]);
            Config::set(['shurjopay.apiCredentials.return_url' => $shurjopay->success_url]);
            Config::set(['shurjopay.apiCredentials.cancel_url' => $shurjopay->return_url]);
            Config::set(['shurjopay.apiCredentials.base_url' => $shurjopay->base_url]);
        }
        $generalsetting = GeneralSetting::where('status', 1)->limit(1)->first();
        view()->share('generalsetting', $generalsetting);

        $sidecategories = Category::where('parent_id', '=', '0')->where('status', 1)->select('id', 'name', 'slug', 'status', 'image')->get();
        view()->share('sidecategories', $sidecategories);



        $menucategories = Category::where('status', 1)
            ->select('id', 'name', 'slug', 'short_title', 'status', 'meta_description', 'image', 'order_no')
            ->orderBy('id', 'asc')
            ->take(8)
            ->get();

        view()->share('menucategories', $menucategories);



        $randomCategory = Category::where('status', 1)
            ->select('id', 'name', 'slug', 'short_title', 'status', 'meta_description', 'image', 'order_no')
            ->inRandomOrder()
            ->take(6)
            ->get();

        view()->share('randomCategory', $randomCategory);


        $contact = Contact::where('status', 1)->first();
        view()->share('contact', $contact);

        $socialicons = SocialMedia::where('status', 1)->get();
        view()->share('socialicons', $socialicons);

        $pages = CreatePage::where('status', 1)->get();
        view()->share('pages', $pages);

        $pagesright = CreatePage::where('status', 1)->skip(3)->limit(10)->get();
        view()->share('pagesright', $pagesright);

        $cmnmenu = CreatePage::where('status', 1)->get();
        view()->share('cmnmenu', $cmnmenu);

        $brands = Brand::where('status', 1)->get();
        view()->share('brands', $brands);

        $neworder = Order::where('order_status', '1')->count();
        view()->share('neworder', $neworder);

        $pendingorder = Order::where('order_status', '1')->latest()->limit(9)->get();
        view()->share('pendingorder', $pendingorder);

        $orderstatus = OrderStatus::withCount('orders')->get();
        view()->share('orderstatus', $orderstatus);

        $totalOrders = Order::count();
        view()->share('totalOrders', $totalOrders);

        $incompleteOrderCount = IncompleteOrder::count();

view()->share('incompleteOrderCount', $incompleteOrderCount);

        $pixels = EcomPixel::where('status', 1)->get();
        view()->share('pixels', $pixels);

        $gtm_code = GoogleTagManager::where('status', 1)->get();
        view()->share('gtm_code', $gtm_code);
    }
}
