<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Auth\Middleware\Authenticate;

class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        Paginator::useTailwind();
        require_once app_path('helpers.php');

        // Send unauthenticated admin requests to the admin login page, not the public one
        Authenticate::redirectUsing(function ($request) {
            return $request->is('admin', 'admin/*') ? route('admin.login') : route('login');
        });

        // Share site settings with every view so child views can use $siteName etc.
        View::composer('*', function ($view) {
            $view->with([
                'siteName'        => setting('site_name', 'BW Beers'),
                'siteLogo'        => setting('site_logo'),
                'siteFavicon'     => setting('site_favicon'),
                'siteDescription' => setting('site_description', 'BW Beers is a premium investment platform offering secure, high-yield investment plans.'),
                'siteKeywords'    => setting('site_keywords', 'BW Beers, investment platform, high yield investment, secure investing'),
                'brandColor'      => setting('brand_color', '#c8102e'),
                'brandColor2'     => setting('brand_color_2', '#ff3a58'),
            ]);
        });
    }
}
