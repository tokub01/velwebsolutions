<?php

namespace App\Providers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\ServiceProvider;
use Laravel\Nightwatch\Facades\Nightwatch;
use Laravel\Nightwatch\Records\Request as NightwatchRequest;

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
        $this->configureNightwatch();
    }

    /**
     * Laravel Nightwatch (error and performance monitoring, see the privacy policy) gets neither the IP address of a
     * visitor nor the name or e-mail address of a signed-in account; the package would send both by default.
     */
    private function configureNightwatch(): void
    {
        Nightwatch::user(fn (Authenticatable $user): array => ['name' => '', 'username' => '']);
        Nightwatch::redactRequests(function (NightwatchRequest $request): void {
            $request->ip = '';
        });
    }
}
