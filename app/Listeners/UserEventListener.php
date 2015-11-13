<?php

namespace App\Listeners;

use Log, Session, Request;

use App\RegistroSesion, App\UsuarioInstitucion, App\Estado, App\TerminosCondiciones;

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

        // Acceptance terms
        $query = TerminosCondiciones::query();
        $query->join('param.version_terminos', 'terminos_condiciones.codigo_terminos_condiciones', '=', 'version_terminos.codigo_terminos_condiciones');        
        $query->join('seguridad.aceptacion_terminos', function($join) use($userInstitution) {
            $join->on('aceptacion_terminos.codigo_version_terminos', '=', 'terminos_condiciones.version_actual_terminos')
                ->where('aceptacion_terminos.codigo_usuario_institucion', '=', $userInstitution->codigo_usuario_institucion);
        });
        $query->whereRaw('version_actual_terminos = numero_version_terminos');
        $query->where('codigo_institucion', RegistroSesion::getInstitution());
        $query->where('terminos_condiciones.codigo_estado', Estado::getState('active'));
        $query->where('aceptacion_terminos.codigo_estado', Estado::getState('active'));
        $query->where('tipo_terminos', TerminosCondiciones::getTypeTerms('terms'));
        $terms = $query->first();
        Session::put('_acceptance_terms', $terms instanceof TerminosCondiciones);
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
