<?php

namespace App\Providers;

use App\Http\Controllers\OnlineStoreController;
use App\Models\Shop;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('online-store.*', function ($view) {
            $shopSlug = request()->route('shopSlug');
            if ($shopSlug) {
                $shop = Shop::where('slug', $shopSlug)->where('is_active', true)->first();
                if ($shop) {
                    $cartItemCount = app(OnlineStoreController::class)->getCartItemCount($shop->id);
                    $view->with('cartItemCount', $cartItemCount);
                }
            }
        });

        // Define HR gates so controllers using authorize('hr-...') work
        Gate::define('hr-view', function ($user) {
            return method_exists($user, 'canViewHR') ? $user->canViewHR() : false;
        });

        Gate::define('hr-manage', function ($user) {
            return method_exists($user, 'canManageHR') ? $user->canManageHR() : false;
        });

        Gate::define('hr-create', function ($user) {
            return method_exists($user, 'canManageHR') ? $user->canManageHR() : false;
        });
    }
}
