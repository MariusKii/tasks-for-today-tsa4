<?php

namespace App\Providers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use RuntimeException;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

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
        Mail::extend('brevo', function () {
            $key = config('services.brevo.key');
            if (! is_string($key) || trim($key) === '') {
                throw new RuntimeException('The Brevo API key is not configured.');
            }
            $factory = new BrevoTransportFactory(client: HttpClient::create(['timeout' => 10, 'max_duration' => 15]));

            return $factory->create(new Dsn('brevo+api', 'default', $key));
        });

        if ($this->app->environment('production') && str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
