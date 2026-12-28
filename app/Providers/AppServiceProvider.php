<?php

namespace App\Providers;

use App\Services\ProvinceService;
use Carbon\CarbonImmutable;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;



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
        // $this->configureDefaults();
        Schema::defaultStringLength(191);

        //Bắt buộc ép url dự án thành đường dẫn https thay vì mặc định là http (khi không có phần này)
        if ($this->app->environment('production') || str_starts_with((string)config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('authentications.register', function ($view) {
            $view->with('provinces', app(ProvinceService::class)->getAllProvinces());
        });

        Paginator::useBootstrapFive();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
