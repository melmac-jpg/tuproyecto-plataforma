<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Auth, Cache, DB, Log, Lang;

use TuProyecto;

use App\Encuesta, App\PasoIngresoInstitucion, App\PasoUsuario, App\RegistroSesion, App\Estado, App\Modulo, App\RequisitoFase, App\OrientacionConvocatoria, App\Proyecto,
    App\ProyectoEncuesta, App\UsuarioEncuesta, App\PreguntaEncuesta, App\RespuestaEncuesta;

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
        //     abort(404);
        // }

        // $url_survey = sprintf('www.surveygizmo.com/s3/%s/%s?%s=%s', $survey->codigo_surveygizmo, $survey->name_surveygizmo, $survey->keyname_surveygizmo, Auth::user()->codigo_usuario);

        // return view('core.survey.survey', ['url_survey' => $url_survey]);

        $survey = Encuesta::getSurveyUrl($id);
        if(!$survey instanceof Encuesta) {
            abort(404);
        }

        if ($request->ajax()) {
            return response()->json(Encuesta::buildSurvey($survey));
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
        if ($request->ajax()) {
            // Decrypt src-params
            list($codigo_encuesta) = TuProyecto::decryptSrcParams($id);
            if(!$codigo_encuesta || !is_numeric($codigo_encuesta)) {
                abort(403);
            }

            $survey = Encuesta::find($codigo_encuesta);
            if(!$survey instanceof Encuesta) {
                abort(404);
            }

            $answers = [];
            $questions = $survey->questions()->where('pregunta_encuesta.codigo_estado', Estado::getState('active'))->get();
            if($questions->count()) {

                DB::beginTransaction();
                try {
                    foreach ($questions as $question) 
                    {
                        // Prepare answer response
                        $answerResponse = new \stdClass();
                        $answerResponse->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta;

                        switch ($question->tipo_pregunta_encuesta) {
                            // Case open questions
                            case PreguntaEncuesta::getType('open'):
                                if($request->has("pregunta_$question->codigo_pregunta_encuesta")) {
                                    $answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->where('respuesta_encuesta.codigo_usuario', Auth::user()->codigo_usuario)->where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta )->first();

                                    if(!$answer instanceof RespuestaEncuesta) {
                                        $answer = new RespuestaEncuesta;
                                        $answer->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta; 
                                        $answer->codigo_usuario = Auth::user()->codigo_usuario; 
                                    }
                                    $answer->codigo_estado = Estado::getState('active'); 
                                    $answer->texto_respuesta_encuesta = $request->input("pregunta_$question->codigo_pregunta_encuesta"); 
                                    $answer->fecha_respuesta_encuesta = date('Y-m-d');
                                    $answer->hora_respuesta_encuesta = date('H:i:s');
                                    $answer->save();

                                    // Add answer response
                                    $answerResponse->respuesta = $answer->texto_respuesta_encuesta;
                                    $answers[] = $answerResponse;
                                } 

                            break;
                           
                            // Case single questions
                            case PreguntaEncuesta::getType('single'):
                                if($request->has(sprintf("pregunta_%s_opcion", $question->codigo_pregunta_encuesta))){

                                    $answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->where('respuesta_encuesta.codigo_usuario', Auth::user()->codigo_usuario)->where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta )->first();

                                    if(!$answer instanceof RespuestaEncuesta) {
                                        $answer = new RespuestaEncuesta;
                                        $answer->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta; 
                                        $answer->codigo_usuario = Auth::user()->codigo_usuario; 
                                    }
                                    $answer->codigo_estado = Estado::getState('active');
                                    $answer->codigo_opcion_encuesta = $request->input(sprintf("pregunta_%s_opcion", $question->codigo_pregunta_encuesta)); 
                                    $answer->fecha_respuesta_encuesta = date('Y-m-d');
                                    $answer->hora_respuesta_encuesta = date('H:i:s');
                                    $answer->save();

                                    // Add answer response
                                    $answerResponse->respuesta = $answer->codigo_opcion_encuesta;
                                    $answers[] = $answerResponse;
                                }   
                    
                            break;
                            
                            // Case multiple questions
                            case PreguntaEncuesta::getType('multiple'):
                                $choices = $question->choices()->where('opcion_encuesta.codigo_estado', Estado::getState('active'))->get();         
                                $flag = true;

                                $answerChoices = [];
                                foreach ($choices as $choice) {
                                    if($request->has(sprintf("pregunta_%s_opcion_%s", $question->codigo_pregunta_encuesta, $choice->codigo_opcion_encuesta))) {
                                        if($flag){
                                            $answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->where('respuesta_encuesta.codigo_usuario', Auth::user()->codigo_usuario)->where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->delete();
                                            $flag = false;
                                        }
                                        $answer = new RespuestaEncuesta;
                                        $answer->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta; 
                                        $answer->codigo_usuario = Auth::user()->codigo_usuario; 
                                        $answer->codigo_estado = Estado::getState('active'); 
                                        $answer->codigo_opcion_encuesta = $request->input(sprintf("pregunta_%s_opcion_%s", $question->codigo_pregunta_encuesta, $choice->codigo_opcion_encuesta)); 
                                        $answer->fecha_respuesta_encuesta = date('Y-m-d');
                                        $answer->hora_respuesta_encuesta = date('H:i:s');
                                        $answer->save();

                                        $answerChoices[] = $answer->codigo_opcion_encuesta;
                                    }
                                }

                                // Add answer response
                                if(count($answerChoices) > 0) {
                                    $answerResponse->respuesta = $answerChoices;
                                    $answers[] = $answerResponse;
                                }
                            break;
                        }
                    }

                    // Assign user response
                    $userSurvey = UsuarioEncuesta::where('usuario_encuesta.codigo_encuesta', '=', $survey->codigo_encuesta)
                        ->where('usuario_encuesta.codigo_usuario', '=', Auth::user()->codigo_usuario)->first();
                    if($userSurvey instanceof UsuarioEncuesta) {
                        // Update state
                    //     UsuarioEncuesta::where('codigo_encuesta', $survey->codigo_encuesta)->where('codigo_usuario', Auth::user()->codigo_usuario)->update(['codigo_estado' => Estado::getState('complete')]);
                    }else{
                        $userSurvey = new UsuarioEncuesta;
                    //     $userSurvey->codigo_encuesta = $survey->codigo_encuesta;
                    //     $userSurvey->codigo_usuario = Auth::user()->codigo_usuario;
                    //     $userSurvey->codigo_estado = Estado::getState('complete');
                    //     $userSurvey->fecha_usuario_encuesta = date('Y-m-d');
                    //     $userSurvey->hora_usuario_encuesta = date('H:i:s');
                        $userSurvey->save();
                    }
                    

                    // Commit Transaction
                    DB::commit();
                    return response()->json(['success' => true, 'message' => '', 'respuestas' => $answers]);

                }catch(\Exception $e){
                    DB::rollback();
                    Log::error($e->getMessage());
                    return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
                }
            }
        }
        abort(404);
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
