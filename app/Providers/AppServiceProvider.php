<?php

namespace App\Providers;

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsUser;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
 use App\Http\Middleware\GuestRedirectAndNoCache;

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
            Route::aliasMiddleware('is_admin', IsAdmin::class);
            Route::aliasMiddleware('is_user', IsUser::class);
            Route::aliasMiddleware('block_admin', \App\Http\Middleware\BlockAdmin::class);
            Route::prefix('api')->middleware('api')->group(base_path('routes/api.php'));
              if (config('app.env') === 'production') {
        URL::forceScheme('https');
       
            Route::aliasMiddleware('guest.redirect', GuestRedirectAndNoCache::class);

    }
    }

    

}
