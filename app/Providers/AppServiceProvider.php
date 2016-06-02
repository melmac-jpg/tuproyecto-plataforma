<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Laravel\Socialite\One\TwitterProvider;
use League\OAuth1\Client\Server\Twitter as TwitterServer;

use App\Handlers\Events\SessionDatabaseHandler;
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

        // Session
        Session::extend('database', function($app)
        {
            return new SessionDatabaseHandler($app['db']->connection($app['config']['session.connection']), $app['config']['session.table'], $app);
        });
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
