<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Auth, Cache, DB, Log, Lang;

use TuProyecto;

use App\Encuesta, App\PasoIngresoInstitucion, App\PasoUsuario, App\RegistroSesion, App\Estado, App\Modulo, App\RequisitoFase, App\OrientacionConvocatoria, App\Proyecto, App\UsuarioEncuesta, App\PreguntaEncuesta, App\RespuestaEncuesta, App\Usuario;

class EncuestaController extends Controller
{
	/**
	 * Instantiate a new EncuestaController instance.
	 */
	public function __construct()
	{
		$this->middleware('auth', ['except' => ['register', 'update']]);
	}

	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request)
	{
		if($request->ajax()) {
            if($request->has('user')) {
            	// Decrypt src-params
		        list($codigo_usuario) = TuProyecto::decryptSrcParams($request->user);
		        if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
		            abort(403);
		        }
                $user = Usuario::find($codigo_usuario);
                if(!$user instanceof Usuario) {
                    abort(404);
                }
                return response()->json(Encuesta::getSurveyEntity($user->codigo_usuario));
            }
        }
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
		$survey = Encuesta::getSurveyUrl($id);
		if(!$survey instanceof Encuesta) {
			abort(404);
		}

		if ($request->ajax()) {
			return response()->json(Encuesta::buildSurvey($survey));
		}
		// Case surveygizmo
		$url_survey = sprintf('www.surveygizmo.com/s3/%s/%s?%s=%s', $survey->codigo_surveygizmo, $survey->name_surveygizmo, $survey->keyname_surveygizmo, Auth::user()->codigo_usuario);

		return view('core.survey.main', ['url_survey' => $url_survey, 'survey' => $survey]);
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
				
				// custom actions before insert survey
				try {
					$result = $survey->before($request->all());
					if(!$result->success){
						return response()->json(['success' => false, 'errors' => $result->data]);
					}

					// Define user response survey 
					$user = Auth::check() ? Auth::user() : $result->data;
					if(!$user instanceof Usuario) {
						throw new \Exception('Error recuperando usuario');
					} 
				}catch(\Exception $e){
					Log::error($e->getMessage());
					return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}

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
									$answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->where('respuesta_encuesta.codigo_usuario', $user->codigo_usuario)->first();

									if(!$answer instanceof RespuestaEncuesta) {
										$answer = new RespuestaEncuesta;
										$answer->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta;
										$answer->codigo_usuario = $user->codigo_usuario;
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

									$answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->where('respuesta_encuesta.codigo_usuario', $user->codigo_usuario)->where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta )->first();

									if(!$answer instanceof RespuestaEncuesta) {
										$answer = new RespuestaEncuesta;
										$answer->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta;
										$answer->codigo_usuario = $user->codigo_usuario;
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
											$answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->where('respuesta_encuesta.codigo_usuario', $user->codigo_usuario)->where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->delete();
											$flag = false;
										}
										$answer = new RespuestaEncuesta;
										$answer->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta;
										$answer->codigo_usuario = $user->codigo_usuario;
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

							case PreguntaEncuesta::getType('upload'):
								
								if($request->has("pregunta_$question->codigo_pregunta_encuesta")) {
									$answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->where('respuesta_encuesta.codigo_usuario', $user->codigo_usuario)->first();

									if(!$answer instanceof RespuestaEncuesta) {
										$answer = new RespuestaEncuesta;
										$answer->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta;
										$answer->codigo_usuario = $user->codigo_usuario;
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
						}
					}

					// Call callback to ended response survey
					if ($request->has('ended')) {
						$survey->callback($user);
					}

					// Commit Transaction
					DB::commit();
					return response()->json(['success' => true, 'message' => $survey->respuesta_encuesta, 'respuestas' => $answers]);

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
	 * Get register survey session institution.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function register(Request $request)
	{
		if ($request->ajax()) {
			$survey = Encuesta::getSurveyRegister();
			if(!$survey instanceof Encuesta) {
				abort(404);
			}

			return response()->json(Encuesta::buildSurvey($survey));
		}
		abort(404);
	}

	/**
	 * Callback response resource to surveygizmo.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function callback(Request $request)
	{
		if ($request->has('survey')) {
			DB::beginTransaction();
			try {
				$survey = Encuesta::find($request->survey);
				if(!$survey instanceof Encuesta){
					abort(403);
				}

				// Success callback
				$survey->callback();

				// Commit Transaction
				DB::commit();

				// Evaluate redirect
				if($request->has('redirect')){
					return redirect($request->redirect);
				}

			}catch(\Exception $e) {
				DB::rollback();
				Log::error($e->getMessage());
			}

			return redirect()->route('home');
		}
		abort(403);
	}
}
