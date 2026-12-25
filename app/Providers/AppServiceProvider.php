<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use App\Services\AnalyticsService;
use App\Services\HtmlSanitizerService;
use App\Services\MediaStorageService;
use App\Services\SiteSettingsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SiteSettingsService::class);
        $this->app->singleton(HtmlSanitizerService::class);
        $this->app->singleton(MediaStorageService::class);
        $this->app->singleton(AnalyticsService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Gate::define('manage-content', static function (User $user): bool {
            return $user->is_active && in_array($user->role, [User::ROLE_ADMIN, User::ROLE_EDITOR], true);
        });

        Gate::define('manage-settings', static function (User $user): bool {
            return $user->is_active && $user->isAdmin();
        });

        Gate::define('manage-users', static function (User $user): bool {
            return $user->is_active && $user->isAdmin();
        });

        $this->configureRateLimiters();

        // Share lazy SiteSettingsService instance safely without running DB queries during boot/migrations.
        View::share('siteSettings', $this->app->make(SiteSettingsService::class));
    }

    private function configureRateLimiters(): void
    {
        RateLimiter::for('login', static function (Request $request): Limit {
            $email = strtolower(trim((string) $request->input('email', '')));

            return Limit::perMinute(5)->by($email.'|'.($request->ip() ?? 'unknown'));
        });

        RateLimiter::for('contact', function (Request $request): Limit {
            $analytics = $this->app->make(AnalyticsService::class);

            return Limit::perMinutes(10, 5)->by($analytics->ipHash($request));
        });

        RateLimiter::for('search', static function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->ip() ?? 'unknown');
        });
    }
}
