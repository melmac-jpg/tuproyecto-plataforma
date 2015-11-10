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

        // Register login datatime
        $recordSession = new RegistroSesion;
        $recordSession->codigo_usuario = $user->codigo_usuario;
        $recordSession->fecha_inicio_registro_sesion = date('Y-m-d');
        $recordSession->hora_inicio_registro_sesion = date('H:i:s');
        $recordSession->ip_registro_sesion = Request::getClientIp();
        $recordSession->save();

        // Key session
        Session::put('_key_session', $recordSession->codigo_registro_sesion);
        Session::put('_user_key', $user->codigo_usuario);
            
        // Session prepare
        RegistroSesion::sessionPrepare($user);

        // User status institution
        $userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario, $user->codigo_institucion);
        Session::put('_user_status', $userInstitution->codigo_estado);

        // User acceptance of terms
        Session::put('_user_acceptance_terms', false);  
        $acceptanceTerms = AceptacionTerminos::where('codigo_usuario_institucion', '=', $userInstitution->codigo_usuario_institucion)->first();
        if($acceptanceTerms instanceof AceptacionTerminos && $acceptanceTerms->codigo_estado == Estado::getState('active')) {
            Session::put('_user_acceptance_terms', true);
        }
    }

    /**
     * Handle user logout events.
     */
    public function onUserLogout($event) {
        // Register logout datatime
        if(Session::has('_key_session')) {
            $recordSession = RegistroSesion::find(Session::get('_key_session'));
            if($recordSession instanceof RegistroSesion) {
                $recordSession->fecha_fin_registro_sesion = date('Y-m-d');
                $recordSession->hora_fin_registro_sesion = date('H:i:s');
                $recordSession->save();
            }
        }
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
