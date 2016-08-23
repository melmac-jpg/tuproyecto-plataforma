<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Laravel\Socialite\One\TwitterProvider;
use League\OAuth1\Client\Server\Twitter as TwitterServer;

use App\RegistroSesion;

use Session;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Socialite
        $socialite = $this->app->make('Laravel\Socialite\Contracts\Factory');
        $socialite->extend(
            'twitter',
            function ($app) use ($socialite) {
                return new TwitterProvider(
                    $app['request'], new TwitterServer([
                        'identifier' => RegistroSesion::getTwitterApiKey(),
                        'secret' =>  RegistroSesion::getTwitterSecretKey(),
                        'callback_uri' => route('auth.twitter', ['typeuser' =>  $app['request']->typeuser])
                    ])
                );
            }
        );
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
