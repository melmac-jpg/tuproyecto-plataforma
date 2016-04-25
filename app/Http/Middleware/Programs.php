<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Guard;

use TuProyecto;

use Auth;

use App\Convocatoria, App\OrientacionConvocatoria;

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
        'convocatoria/aplicar/*'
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
            $requirements = Convocatoria::applySteps();
            if($requirements->count()) {
                die('exite request');
            //     foreach ($requirements as $requirement) {
            //         switch ($requirement->codigo_modulo) {
            //             case Modulo::getModule('surveys'):
            //                 $surveys = Encuesta::findOrFail($requirement->codigo_recurso_modulo);
            //                 return redirect()->route('encuesta.show', ['encuesta' => $surveys->url_encuesta]);
            //             break;
            //         }
            //     }
            }

            die($requirements);
            // if($program instanceof Convocatoria) {
            //     switch ($program->codigo_orientacion_convocatoria) {
            //         case OrientacionConvocatoria::getOrientation('entity'):
            //                 return redirect()->route('convocatoria.proyecto.aplicar', ['convocatoria' => TuProyecto::encryptSrcParams([$program->codigo_convocatoria]), 'fase' => TuProyecto::encryptSrcParams([$program->codigo_fase]), 'nickname' => Auth::user()->nickname_usuario, 'proyecto' => $program->url_entidad, 'person' => TuProyecto::encryptSrcParams([$program->codigo_persona])]);
            //             break;
                    
            //         case OrientacionConvocatoria::getOrientation('user'):
            //                 return redirect()->route('convocatoria.proyecto.aplicar', ['convocatoria' => TuProyecto::encryptSrcParams([$program->codigo_convocatoria]), 'fase' => TuProyecto::encryptSrcParams([$program->codigo_fase]), 'nickname' => Auth::user()->nickname_usuario, 'person' => TuProyecto::encryptSrcParams([$program->codigo_persona])]);
            //             break;
            //     }
            // }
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
