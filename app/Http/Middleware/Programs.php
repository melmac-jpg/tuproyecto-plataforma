<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Guard;

use TuProyecto;

use App\Convocatoria;

class Programs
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
        'convocatoria/*/aplicar/*'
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
            $programs = Convocatoria::applySteps();
            if($programs->count()) {
                return redirect()->route('convocatoria.proyecto.aplicar', ['proyecto' => TuProyecto::encryptSrcParams([2]), 'convocatoria' => TuProyecto::encryptSrcParams([2]), 'fase' => TuProyecto::encryptSrcParams([2])]);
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
