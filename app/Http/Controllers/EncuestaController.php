<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Auth, Cache, DB, Log, Lang, URL;

use TuProyecto, Custom\Terpel, Custom\Ecopetrol;

use App\Encuesta, App\PasoIngresoInstitucion, App\PasoUsuario, App\RegistroSesion, App\Estado, App\Modulo, App\RequisitoFase, App\OrientacionConvocatoria, App\Proyecto, App\UsuarioEncuesta, App\PreguntaEncuesta, App\RespuestaEncuesta, App\Usuario, App\Adjunto, App\TipoAdjunto, App\AdjuntoRespuestaEncuesta, App\Convocatoria, App\Fase, App\RegistroFaseUsuario;

class EncuestaController extends Controller
{
	/**
	 * Instantiate a new EncuestaController instance.
	 */
	public function __construct()
	{
		$this->middleware('auth', ['except' => ['index', 'register', 'update', 'revision', 'show']]);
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

			$visibilidad = false;

			// Decrypt src-params
			if($request->has('codigo_usuario')) {
				list($codigo_usuario) = TuProyecto::decryptSrcParams($request->codigo_usuario);
				if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
					abort(403);
				}
				$user = Usuario::findOrfail($codigo_usuario);

			}else{
				// Response fundacionterpel
				if(in_array($survey->codigo_encuesta, [Terpel::$siente, Terpel::$imagina, Terpel::$haz, Terpel::$comparte])) {
					// Terpel siente, imagina, haz, comparte
					$user = Terpel::entity();
				}

				// Response ecopetrol
				if(in_array($survey->codigo_encuesta, [Ecopetrol::$formulario_32, Ecopetrol::$formulario_33, Ecopetrol::$formulario_34, Ecopetrol::$formulario_37, Ecopetrol::$formulario_38, Ecopetrol::$formulario_39, Ecopetrol::$formulario_40, Ecopetrol::$formulario_41, Ecopetrol::$formulario_42, Ecopetrol::$formulario_43, Ecopetrol::$formulario_44, Ecopetrol::$formulario_45])) {
					// Ecopetrol nacional, regional, innovacion
					$user = Ecopetrol::entity($survey);
				}
			}

			$answers = [];
			if(Auth::check() || (isset($user) && $user instanceof Usuario)) {
				$query = RespuestaEncuesta::query();
				$query->select('pregunta_encuesta.codigo_pregunta_encuesta', 'respuesta_encuesta.texto_respuesta_encuesta', 'respuesta_encuesta.codigo_opcion_encuesta');
				$query->join('core.pregunta_encuesta', 'respuesta_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
				$query->where('pregunta_encuesta.codigo_encuesta', $survey->codigo_encuesta);
				$query->where('respuesta_encuesta.codigo_usuario', (isset($user) && $user instanceof Usuario) ? $user->codigo_usuario : Auth::user()->codigo_usuario);
				$query->where('respuesta_encuesta.codigo_estado', Estado::getState('active'));
				$answers = $query->get();
			}
			
			
			if( !Auth::check() ) {
				$visibilidad = true;
			}

			return response()->json(Encuesta::buildSurvey($survey, $answers, $visibilidad));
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

			$response = new \stdClass();
			$response->message = $survey->respuesta_encuesta;

			$answers = [];
			$questions = $survey->questions()->where('pregunta_encuesta.codigo_estado', Estado::getState('active'))->get();
			if($questions->count()) {

				// custom actions before insert survey
				try {
					$result = $survey->before($request->all());
					if(!$result->success){
						return response()->json(['success' => false, 'errors' => $result->data]);
					}

					// Overwrite redirect_to custom
					if(isset($result->redirect_to)) {
						$response->redirect_to = $result->redirect_to;
					}

					// Overwrite message custom
					if(isset($result->message)) {
						$response->message = $result->message;
					}

					// Define user response survey
					$user = Auth::check() ? ((isset($result->data) && $result->data instanceof Usuario) ? $result->data : Auth::user()) : $result->data;
					if(!$user instanceof Usuario) {
						throw new \Exception('Error recuperando usuario');
					}
				}catch(\Exception $e){
					Log::error($e->getMessage());
					return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}

				// Init save survey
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
									$answer->texto_respuesta_encuesta = trim($request->input("pregunta_$question->codigo_pregunta_encuesta"));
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

									if(in_array($question->tipo_campo_pregunta, [Encuesta::getFieldType('file')])) {

										$attachedAnswer = AdjuntoRespuestaEncuesta::where('codigo_respuesta_encuesta', $answer->codigo_respuesta_encuesta)->first();
										if(!$attachedAnswer instanceof AdjuntoRespuestaEncuesta) {
											// Adjunto
								   			$attached = new Adjunto();
											$attached->codigo_tipo_adjunto = TipoAdjunto::getTypeAttached('document');
								   			$attached->direccion_adjunto = $request->input("pregunta_$question->codigo_pregunta_encuesta");
								   			$attached->save();

											// Adjunto Usuario
											$attachedAnswer = new AdjuntoRespuestaEncuesta;
											$attachedAnswer->codigo_adjunto = $attached->codigo_adjunto;
											$attachedAnswer->codigo_respuesta_encuesta = $answer->codigo_respuesta_encuesta;
											$attachedAnswer->codigo_estado = Estado::getState('active');
								   			$attachedAnswer->save();
								   		}else{

								   			$attached = Adjunto::find($attachedAnswer->codigo_adjunto);
								   			if($attached instanceof Adjunto){
								   				$attached->direccion_adjunto = $request->input("pregunta_$question->codigo_pregunta_encuesta");
								   				$attached->save();	
								   			}	
								   		}
									}
								}
							break;
						}
					}

					// custom actions after insert survey
					if ($request->has('ended')) {
						$survey->callback($user);
					}

					// Custom actions standby insert survey
					if ($request->has('continue_after')) {
						$result = $survey->standby($user, $request);
						// Overwrite redirect_to custom on standby
						if(isset($result->redirect_to)) {
							$response->redirect_to = $result->redirect_to;
						}

						// Overwrite message custom on standby
						if(isset($result->message)) {
							$response->message = $result->message;
						}
					}

					$response->success = true;
					$response->respuestas = $answers;

					// Commit Transaction
					DB::commit();
					return response()->json($response);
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
	 * Display the specified resource version review.
	 *
	 * @param  string  $url
	 * @return \Illuminate\Http\Response
	 */
	public function revision(Request $request, $url, $user)
	{
		$survey = Encuesta::getSurveyUrl($url);
		if(!$survey instanceof Encuesta) {
			abort(404);
		}

		// Decrypt src-params
		list($codigo_usuario) = TuProyecto::decryptSrcParams($user);
		if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
			abort(403);
		}

		$user = Usuario::find($codigo_usuario);
		if(!$user instanceof Usuario) {
			abort(404);
		}

		return view('core.survey.main');
	}

	/**
	 * Display the specified resource version review.
	 *
	 * @param  string  $url
	 * @return \Illuminate\Http\Response
	 */
	public function cancelar(Request $request, $id)
	{
		// Decrypt src-params
		list($codigo_encuesta) = TuProyecto::decryptSrcParams($id);
		if(!$codigo_encuesta || !is_numeric($codigo_encuesta)) {
			abort(403);
		}

		$survey = Encuesta::find($codigo_encuesta);
		if(!$survey instanceof Encuesta) {
			abort(404);
		}
		
		// Inactive user survey
		UsuarioEncuesta::where('codigo_usuario', Auth::user()->codigo_usuario)->where('codigo_encuesta', $survey->codigo_encuesta)->update(['codigo_estado' => Estado::getState('pending')]);

		// Response ecopetrol
		if(in_array($survey->codigo_encuesta, [Ecopetrol::$formulario_32, Ecopetrol::$formulario_33, Ecopetrol::$formulario_34, Ecopetrol::$formulario_37, Ecopetrol::$formulario_38, Ecopetrol::$formulario_39, Ecopetrol::$formulario_40, Ecopetrol::$formulario_41, Ecopetrol::$formulario_42, Ecopetrol::$formulario_43, Ecopetrol::$formulario_44, Ecopetrol::$formulario_45])) {
			// Ecopetrol nacional, regional, innovacion
			$user = Ecopetrol::entity($survey);
			if($user instanceof Usuario) {
				UsuarioEncuesta::where('codigo_usuario', $user->codigo_usuario)->where('codigo_encuesta', $survey->codigo_encuesta)->update(['codigo_estado' => Estado::getState('pending')]);
			}
		}

		// If survey is required for program 
		if($request->has('program')) {

			$call = Convocatoria::getCall($request->program);
			if($call instanceof Convocatoria) {
				// Phase register
				$fase = Fase::where('codigo_convocatoria', $call->codigo_convocatoria)
					->where('codigo_estado', Estado::getState('active'))->where('fase_registro', true)
					->whereRaw('CURRENT_DATE between fecha_inicio_fase and fecha_fin_fase')
					->first();
				if($fase instanceof Fase) {
					RegistroFaseUsuario::where('codigo_usuario', Auth::user()->codigo_usuario)->where('codigo_fase', $fase->codigo_fase)->update(['codigo_estado' => Estado::getState('pending')]);
				}
				return redirect()->route('convocatoria.convocatoria', ['convocatoria' => $call->url_convocatoria]);
			}
		}		
		return redirect()->route('muro.index');
	}
}
