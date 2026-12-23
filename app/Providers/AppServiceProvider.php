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
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();
        $this->configureDefaults();

        // Force HTTPS hanya di production (bukan lokal)
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        // Ngrok handling
        if (str_contains(config('app.url'), 'ngrok')) {
            URL::forceRootUrl(config('app.url'));
            URL::forceScheme('https');
        }

        // ===== VIEW COMPOSER: hanya untuk layout public =====
        View::composer('public.layout', function ($view) {
            $view->with('settings', Setting::publicCached());
            $view->with('menuItems', MenuItems::root()
                ->ordered()
                ->with(['childrenRecursive', 'page'])
                ->get()
            );
        });
    }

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