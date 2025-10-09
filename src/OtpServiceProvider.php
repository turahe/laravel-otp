<?php

namespace Turahe\Otp;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Turahe\Otp\Rules\EmailProvider;
use Turahe\Otp\Services\Token;

class OtpServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('otp', function ($app) {
            // Return an anonymous class that delegates to Token instance
            return new class {
                private $token;
                
                public function __construct()
                {
                    // Create Token instance without constructor parameters
                    $this->token = new Token('', '', 0);
                }
                
                public function __call($method, $parameters)
                {
                    return $this->token->$method(...$parameters);
                }
            };
        });

        $this->mergeConfigFrom(
            __DIR__.'/../config/otp.php',
            'otp'
        );

        $this->mergeConfigFrom(
            __DIR__.'/../config/disposable-email-providers.php',
            'disposable-email-providers'
        );
    }

    public function boot()
    {
        $this->loadTranslationsFrom(
            dirname(__DIR__).'/resources/lang',
            'otp'
        );

        if (function_exists('config_path')) {
            $this->publishes([
                dirname(__DIR__).'/config/otp.php' => config_path('otp.php'),
            ], 'otp');
        }
        $this->loadViewsFrom(
            dirname(__DIR__).'/resources/views',
            'otp'
        );
        $this->loadMigrationsFrom([__DIR__.'/../database/migrations']);

        if ($this->app->runningInConsole()) {
            $this->commands([
                \Turahe\Otp\Commands\RemoveInvalidateOtp::class,
            ]);
        }

        Validator::extend('email_provider', EmailProvider::class);
    }
}
