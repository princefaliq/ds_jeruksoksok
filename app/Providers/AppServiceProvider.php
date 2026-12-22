<?php

namespace App\Providers;

use App\Models\MenuItems;
use App\Models\Setting;
use Carbon\CarbonImmutable;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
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
         // ▼▼▼ TAMBAHKAN INI ▼▼▼
        Paginator::useTailwind();
        // ▲▲▲ SAMPAI SINI ▲▲▲
        $this->configureDefaults();
        URL::forceScheme('https');
        if (str_contains(config('app.url'), 'ngrok')) {
            \Illuminate\Support\Facades\URL::forceRootUrl(config('app.url'));
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // 2. Bagikan menu navigasi (header/footer)
        View::composer('*', function ($view) {
            $view->with('settings', Setting::publicCached());
            $view->with('settings', Setting::publicCached());

            // HAPUS CACHE SEMENTARA UNTUK TES
            $menus = MenuItems::with([
                'page', 
                'children.page',
                'children.children.page',
                'children.children.children.page', // kalau butuh 4 level
                ])
                ->root()
                ->ordered()
                ->get();

            $view->with('menus', $menus);
        });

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
