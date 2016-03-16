<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Auth, Cache;

use App\Encuesta, App\PasoIngresoInstitucion, App\PasoUsuario, App\RegistroSesion, App\Estado, App\Modulo, App\RequisitoFase, App\OrientacionConvocatoria, App\Proyecto,
    App\ProyectoEncuesta, App\UsuarioEncuesta;

class EncuestaController extends Controller
{
    /**
     * Instantiate a new EncuestaController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort(404);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        // list($survey, $id) = explode('-', $id);
        // $survey = Encuesta::find($id);
        // if(!$survey instanceof Encuesta) {
            // abort(404);
        // }

        // $url_survey = sprintf('www.surveygizmo.com/s3/%s/%s?%s=%s', $survey->codigo_surveygizmo, $survey->name_surveygizmo, $survey->keyname_surveygizmo, Auth::user()->codigo_usuario);

        // return view('core.survey.survey', ['url_survey' => $url_survey]);
        
        $survey = Encuesta::getSurveyUrl($id);
        if(!$survey instanceof Encuesta) {
            abort(404);
        }
        
        if ($request->ajax()) {
            return response()->json( [Encuesta::buildSurvey($survey)] );
        }
        
        return view('core.survey.main');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Callback response resource to surveygizmo.
     *
     * @return \Illuminate\Http\Response
     */
    public function callback(Request $request)
    {
        if ($request->has('survey')) {
            $survey = Encuesta::find($request->survey);
            if(!$survey instanceof Encuesta){
                abort(403);
            }

            // Check middleware requirements
            $step = PasoIngresoInstitucion::query()
                ->where('codigo_institucion', RegistroSesion::getInstitution())
                ->where('codigo_estado', Estado::getState('active'))
                ->where('codigo_modulo', Modulo::getModule('surveys'))
                ->where('codigo_recurso_modulo', $survey->codigo_encuesta)->first();
            if($step instanceof PasoIngresoInstitucion)
            {
                $response = PasoUsuario::query()
                    ->where('codigo_institucion', $step->codigo_institucion)
                    ->where('codigo_paso_ingreso', $step->codigo_paso_ingreso)
                    ->where('codigo_usuario', Auth::user()->codigo_usuario)->first();
                if(!$response instanceof PasoUsuario) {
                    $response = new PasoUsuario();
                    $response->codigo_institucion = $step->codigo_institucion;
                    $response->codigo_paso_ingreso = $step->codigo_paso_ingreso;
                    $response->codigo_usuario = Auth::user()->codigo_usuario;
                    $response->fecha_paso_usuario = date('Y-m-d H:i:s');
                    $response->hora_paso_usuario = date('H:i:s');
                    $response->save();
                }

                // Remove cache Requirements Middleware
                Cache::forget( sprintf('_%s_%s_%s', 'requirements_middleware', $response->codigo_institucion, $response->codigo_usuario) );
            }

            // Get project resource
            if ($request->has('project')) {
                $project = Proyecto::find($request->get('project'));
            }

            // Check stage middleware programs
            $phase = RequisitoFase::join('core.fase', 'requisito_fase.codigo_fase', '=', 'fase.codigo_fase')
                ->join('core.convocatoria', 'fase.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria')
                ->where('requisito_fase.codigo_estado', Estado::getState('active'))
                ->where('requisito_fase.codigo_modulo', Modulo::getModule('surveys'))
                ->where('requisito_fase.codigo_registro_modulo', $survey->codigo_encuesta)
                ->get();
            if($phase->count() > 0)
            {
                foreach ($phase as $value) {
                    switch ($value->codigo_orientacion_convocatoria) {
                        // Case 1 (Project)
                        case OrientacionConvocatoria::getOrientation('project'):
                            if($project instanceof Proyecto) {
                                // Project survey
                                $projectSurvey = ProyectoEncuesta::where('codigo_proyecto', '=', $project->codigo_proyecto)->where('codigo_encuesta','=', $survey->codigo_encuesta)->first();
                                if($projectSurvey instanceof ProyectoEncuesta) {
                                    // Update state
                                    ProyectoEncuesta::where('codigo_encuesta', $survey->codigo_encuesta)->where('codigo_proyecto', $project->codigo_proyecto)->update(['codigo_estado' => Estado::getState('complete')]);
                                }else{
                                    $projectSurvey = new ProyectoEncuesta;
                                    $projectSurvey->codigo_encuesta = $survey->codigo_encuesta;
                                    $projectSurvey->codigo_proyecto = $project->codigo_proyecto;
                                    $projectSurvey->codigo_estado = Estado::getState('complete');
                                    $projectSurvey->fecha_proyecto_encuesta = date('Y-m-d');
                                    $projectSurvey->hora_proyecto_encuesta = date('H:i:s');
                                    $projectSurvey->save();
                                }
                            }
                        break;

                        // Case 2 (User)
                        case OrientacionConvocatoria::getOrientation('user'):
                            // User survey
                            $userSurvey = UsuarioEncuesta::where('usuario_encuesta.codigo_encuesta', '=', $survey->codigo_encuesta)
                                ->where('usuario_encuesta.codigo_usuario', '=', Auth::user()->codigo_usuario)->first();
                            if($userSurvey instanceof UsuarioEncuesta) {
                                // Update state
                                UsuarioEncuesta::where('codigo_encuesta', $survey->codigo_encuesta)->where('codigo_usuario', Auth::user()->codigo_usuario)->update(['codigo_estado' => Estado::getState('complete')]);
                            }else{
                                $userSurvey = new UsuarioEncuesta;
                                $userSurvey->codigo_encuesta = $survey->codigo_encuesta;
                                $userSurvey->codigo_usuario = Auth::user()->codigo_usuario;
                                $userSurvey->codigo_estado = Estado::getState('complete');
                                $userSurvey->fecha_usuario_encuesta = date('Y-m-d');
                                $userSurvey->hora_usuario_encuesta = date('H:i:s');
                                $userSurvey->save();
                            }
                        break;
                    }
                }
            }
            // Evaluate redirect
            if($request->has('redirect')){
                return redirect($request->redirect);
            }
            return redirect()->route('home');
        }
        abort(403);
    }

}
