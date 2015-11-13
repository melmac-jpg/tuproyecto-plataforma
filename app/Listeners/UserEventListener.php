<?php

namespace App\Listeners;

use Log, Session, Request;

use App\RegistroSesion, App\UsuarioInstitucion, App\AceptacionTerminos, App\Estado;

class UserEventListener
{
    /**
     * Handle user login events.
     */
    public function onUserLogin($user) {
        // Set code user institution
        $user->codigo_institucion = RegistroSesion::getInstitution();
        $user->save();

        // Session prepare
        RegistroSesion::sessionPrepare($user);

        // User status institution
        $userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario, $user->codigo_institucion);
        Session::put('_user_status', $userInstitution->codigo_estado);
    }

    /**
     * Handle user logout events.
     */
    public function onUserLogout($user) {
        Session::flush();
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  Illuminate\Events\Dispatcher  $events
     * @return array
     */
    public function subscribe($events)
    {
        $events->listen('auth.login', 'App\Listeners\UserEventListener@onUserLogin');
        $events->listen('auth.logout', 'App\Listeners\UserEventListener@onUserLogout');
    }
}
