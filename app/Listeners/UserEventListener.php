<?php

namespace App\Listeners;

use Session;

use App\RegistroSesion, App\UsuarioInstitucion, App\Estado, App\AceptacionTerminos, App\TerminosCondiciones, App\PasoIngresoInstitucion;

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
        session(['_user_status' => $userInstitution->codigo_estado]);

        // Acceptance terms
        $query = AceptacionTerminos::query();
        $query->join('param.version_terminos', 'aceptacion_terminos.codigo_version_terminos', '=', 'version_terminos.codigo_version_terminos');        
        $query->join('param.terminos_condiciones', function($join) {
            $join->on('version_terminos.codigo_terminos_condiciones', '=', 'terminos_condiciones.codigo_terminos_condiciones')
                ->on('terminos_condiciones.version_actual_terminos', '=', 'version_terminos.numero_version_terminos');
        });
        $query->where('aceptacion_terminos.codigo_usuario_institucion', $userInstitution->codigo_usuario_institucion);
        $query->where('terminos_condiciones.codigo_estado', Estado::getState('active'));
        $terms = $query->lists('tipo_terminos')->toArray();

        session(['_acceptance_terms' => false]);
        if(in_array(TerminosCondiciones::getTypeTerms('terms'), $terms) && in_array(TerminosCondiciones::getTypeTerms('privacy'), $terms)){
            session(['_acceptance_terms' => true]);
        }

        // Middleware requirements
        $query = PasoIngresoInstitucion::query();
        $query->leftJoin('core.paso_usuario', function($join) use($user) {
            $join->on('paso_ingreso_institucion.codigo_paso_ingreso', '=', 'paso_usuario.codigo_paso_ingreso')
                ->on('paso_ingreso_institucion.codigo_institucion', '=', 'paso_usuario.codigo_institucion')
                ->where('paso_usuario.codigo_usuario', '=', $user->codigo_usuario);
        });
        $query->where('paso_ingreso_institucion.codigo_institucion', RegistroSesion::getInstitution());
        $query->where('paso_ingreso_institucion.codigo_estado', Estado::getState('active'));
        $query->whereNull('paso_usuario.fecha_paso_usuario');
        session(['_requirements' => $query->get()]);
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
