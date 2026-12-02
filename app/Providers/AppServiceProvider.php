<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        RateLimiter::for('login', function (Request $request): array {
            $email = Str::transliterate(Str::lower($request->string('email')->toString()));
            $tooManyAttempts = fn (Request $request, array $headers): RedirectResponse => redirect()
                ->route('login')
                ->withErrors(['email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam satu menit.'])
                ->withHeaders($headers);

            return [
                Limit::perMinute(5)->by('email:'.$email.'|'.$request->ip())->response($tooManyAttempts),
                Limit::perMinute(20)->by('ip:'.$request->ip())->response($tooManyAttempts),
            ];
        });
    }
}
