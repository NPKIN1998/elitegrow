<?php

namespace App\Providers;


use App\Helpers\CurrencyHelper;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Middleware\Authenticate;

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
        Authenticate::redirectUsing(function ($request) {
            // 👇 change this to match your login route name
            return route('login');
        });
        View::composer('*', function ($view) {
            $currencyHelper = app(CurrencyHelper::class);

            $view->with([
                'currency' => [
                    'symbol' => $currencyHelper->symbol(),
                    'rate'   => $currencyHelper->rate(),
                    // Add more currency-related data if needed
                ],
                // Optional: Direct helper method for common use cases
                'currencyFormat' => function ($amount) use ($currencyHelper) {
                    return $currencyHelper->format($amount);
                }
            ]);
        });
    }
}
