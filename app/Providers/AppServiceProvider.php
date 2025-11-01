<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SiteSetting;
use App\Observers\OrderObserver;
use App\Observers\OrderItemObserver;
use App\View\ViewModels\SiteInfoViewModel;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    // merge resolved: kept observers + view composer
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Enregistrer les Observers
        Order::observe(OrderObserver::class);
        OrderItem::observe(OrderItemObserver::class);

        // En développement : afficher les erreurs strictement
        if ($this->app->environment('local')) {
            Model::shouldBeStrict();
        }

        View::composer('*', function (\Illuminate\View\View $view) {
            static $siteInfo;

            if ($siteInfo === null) {
                $settings = SiteSetting::query()->first();
                $siteInfo = SiteInfoViewModel::fromSettings($settings)->toArray();
            }

            $view->with('siteInfo', $siteInfo);
        });
    }
}
