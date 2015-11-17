<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Guard;

use App\Estado, App\RegistroSesion; 

class Confirm
{
    /**
     * The Guard implementation.
     *
     * @var Guard
     */
    protected $auth;

    /**
     * The URIs that should be excluded from Terms verification.
     *
     * @var array
     */
    protected $except = [
        'logout',
        'step/pendiente',
        'step/terminos',
        'step/confirmar',
        'step/perfil',
        'usuario/confirmacion/correo',
    ];

    /**
     * Create a new filter instance.
     *
     * @param  Guard  $auth
     * @return void
     */
    public function __construct(Guard $auth)
    {
        $this->auth = $auth;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($this->auth->check() && !$this->shouldPassThrough($request) && !$request->ajax()) {
            if ($this->auth->user()->codigo_estado == Estado::getState('confirm') || (empty($this->auth->user()->correo_electronico) && RegistroSesion::getConfirmEmail()) ) {
                return redirect()->route('step.confirmar');
            }
            if (session('_user_status') == Estado::getState('pendinginstitution')) {
                return redirect()->route('step.pendiente');
            }
            if (session('_user_status') == Estado::getState('pending')) {
                return redirect()->route('step.perfil');
            }
        }
        return $next($request);
    }

    /**
     * Determine if the request has a URI that should pass through Terms verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function shouldPassThrough($request)
    {
        foreach ($this->except as $except) {
            if ($request->is(trim($except, '/'))) {
                return true;
            }
        }
        return false;
    }
}
