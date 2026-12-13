<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        // Contact form: 5 a minute and 20 a day per IP. Over the limit, back to the form with a message.
        RateLimiter::for('contact', function (Request $request) {
            $tooMany = fn () => redirect()->to(route('home').'#contact')
                ->withInput($request->except('_token'))
                ->withErrors(['form' => 'You have sent several messages in a short time. Please wait a few minutes, or email us directly.']);

            return [
                Limit::perMinute(5)->by('contact-min|'.$request->ip())->response($tooMany),
                Limit::perDay(20)->by('contact-day|'.$request->ip())->response($tooMany),
            ];
        });
    }
}
