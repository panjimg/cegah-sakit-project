<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('search', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        RateLimiter::for('quiz', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('registration', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return [
                Limit::perHour(10)->by('registration-ip:'.$request->ip()),
                Limit::perHour(3)->by('registration-email:'.hash('sha256', $email.'|'.$request->ip())),
            ];
        });

        RateLimiter::for('otp-verification', function (Request $request) {
            return [
                Limit::perMinute(10)->by('otp-verification-ip:'.$request->ip()),
                Limit::perMinute(10)->by('otp-verification-session:'.hash('sha256', $request->session()->getId())),
            ];
        });

        RateLimiter::for('otp-resend', function (Request $request) {
            return [
                Limit::perHour(10)->by('otp-resend-ip:'.$request->ip()),
                Limit::perHour(5)->by('otp-resend-session:'.hash('sha256', $request->session()->getId())),
            ];
        });
    }
}
