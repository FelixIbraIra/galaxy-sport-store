<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Order;
use App\Observers\OrderObserver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Auth\Events\Login;
use App\Listeners\MergeGuestCartToUser;
use App\Models\OrderReturn; 
use App\Observers\OrderReturnObserver; 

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

        Order::observe(OrderObserver::class);

        if(str_contains(request()->getHost(),'zariah-histopathologic-pinnately.ngrok-free.dev')){
            URL::forceScheme('https');
        }
        
        OrderReturn::observe(OrderReturnObserver::class);


    }

    /**
     * Logika Penggabungan Keranjang (Merge Cart)
     */
}