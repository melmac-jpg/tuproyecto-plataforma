<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto;

use Auth, URL, Input;

use App\Models;

class Encuesta extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.encuesta';

	protected $primaryKey = 'codigo_encuesta';

	public $timestamps = false;

	public static function getSurvey($survey) {
    	switch ($survey) :
		    case 'angels': return 2;
			default: return 'Not survey identified';
		endswitch;
    }


    public static function getSurveyEntity($user)
   	{
   		$surveys = [];
		$query = Encuesta::query();
		$query->select('encuesta.codigo_encuesta','encuesta.nombre_encuesta', 'usuario.nombre_usuario','imagen_encuesta');
		$query->join('core.usuario_encuesta', 'encuesta.codigo_encuesta', '=', 'usuario_encuesta.codigo_encuesta');

		// User survey
		$query->join('seguridad.usuario', 'usuario_encuesta.codigo_usuario', '=', 'usuario.codigo_usuario');
		// $query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');
		$query->leftJoin('core.entidad', 'usuario.codigo_usuario', '=', 'entidad.codigo_usuario');

		$query->join('core.encuesta_institucion', function($join) {
       		$join->on('encuesta.codigo_encuesta', '=', 'encuesta_institucion.codigo_encuesta')
				->where('encuesta_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('encuesta_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query-> where('usuario_encuesta.codigo_usuario', $user);
	
   		$query->orderBy('encuesta.codigo_encuesta','desc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $survey) {

				$datasurvey = new \stdClass();
				$datasurvey->codigo_encuesta = $survey->codigo_encuesta;
				$datasurvey->nombre_encuesta = $survey->nombre_encuesta;
				$datasurvey->nombre_usuario = $survey->nombre_usuario;
				$datasurvey->imagen_encuesta = $survey->imagen_encuesta;
				$surveys[] = $datasurvey;
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $surveys;
   		return $response;
   	}

	public static function getClass($class) {
    	switch ($class) :
		    case 'internal': return 1;
		    case 'surveygizmo': return 2;
			default: return 'Not class identified';
		endswitch;
    }

	public static function getSurveyUrl($url) {
		return Encuesta::whereRaw("trim(lower(url_encuesta)) = trim(lower('$url'))")
			->whereRaw("trim(lower(url_encuesta)) != ''")
			->whereNotNull('url_encuesta')
			->join('core.encuesta_institucion', function($join) {
				$join->on('encuesta_institucion.codigo_encuesta', '=', 'encuesta.codigo_encuesta')
					->where('encuesta_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
					->where('encuesta_institucion.codigo_estado', '=', Estado::getState('active'));
	        })
			->first();
   	}

	/**
	 * Get register survey session institution.
	 *
	 * @return Encuesta
	 */ 	
   	public static function getSurveyRegister()
   	{
   		return Encuesta::join('core.encuesta_institucion', function($join) {
				$join->on('encuesta_institucion.codigo_encuesta', '=', 'encuesta.codigo_encuesta')
					->where('encuesta_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
					->where('encuesta_institucion.codigo_estado', '=', Estado::getState('active'));
	        })
			->join('core.lugar_aplicacion', 'encuesta_institucion.codigo_lugar_aplicacion', '=', 'lugar_aplicacion.codigo_lugar_aplicacion')
   			->where('codigo_modulo', Modulo::getModule('register'))
			->where('lugar_aplicacion.codigo_estado', Estado::getState('active'))
			->first();
   	}

   	public static function buildSurvey(Encuesta $survey)
   	{  
   		$object = new \stdClass();
		$object->codigo_encuesta = TuProyecto::encryptSrcParams([$survey->codigo_encuesta]);
		$object->url_encuesta = $survey->url_encuesta;
		$object->nombre_encuesta = $survey->nombre_encuesta;
		$object->descripcion_encuesta = $survey->descripcion_encuesta;
		$object->clase_encuesta = $survey->clase_encuesta;
		
		switch ($survey->clase_encuesta) {
			case Encuesta::getClass('surveygizmo'):
				// Surveygizmo
				$object->url_surveygizmo = sprintf('www.surveygizmo.com/s3/%s/%s?%s=%s', $survey->codigo_surveygizmo, $survey->name_surveygizmo, $survey->keyname_surveygizmo, Auth::user()->codigo_usuario);
			break;

			case Encuesta::getClass('internal'):
				// Internal
				$object->label_finalizar = $survey->label_boton_finalizar_encuesta;
				$object->color_fondo_encuesta = $survey->color_fondo_encuesta;
				$object->color_encuesta = $survey->color_encuesta;
				$object->paginacion_encuesta = $survey->paginacion_encuesta;
				$object->redirect_to = $survey->redirect_encuesta ?: URL::route('home');

				$query = $survey->questions();
				$query->select('pregunta_encuesta.*', 'pregunta.cor_codigo_pregunta_encuesta as pregunta_padre', 'pregunta.codigo_opcion_encuesta');
				$query->leftJoin('core.subpregunta_encuesta as pregunta', 'pregunta_encuesta.codigo_pregunta_encuesta', '=', 'pregunta.codigo_pregunta_encuesta');
				$query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'))->orderBy('pregunta_encuesta.numero_pregunta_encuesta', 'asc')->orderBy('pregunta_encuesta.codigo_pregunta_encuesta', 'asc');
				$arQuestions = $query->get();

				if($arQuestions->count() > 0) {

					// Get answers
					$arAnswers = [];
					if(Auth::check()) {
						$query = RespuestaEncuesta::query();
						$query->select('pregunta_encuesta.codigo_pregunta_encuesta', 'respuesta_encuesta.texto_respuesta_encuesta', 'respuesta_encuesta.codigo_opcion_encuesta');
						$query->join('core.pregunta_encuesta', 'respuesta_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
						$query->where('pregunta_encuesta.codigo_encuesta', $survey->codigo_encuesta);
						$query->where('respuesta_encuesta.codigo_usuario', Auth::user()->codigo_usuario);
						$query->where('respuesta_encuesta.codigo_estado', Estado::getState('active'));
						$arAnswers = $query->get();
					}

					$questions = [];
					foreach ($arQuestions as $question) {
						$item = new \stdClass();
						$item->codigo_pregunta_encuesta = $question->codigo_pregunta_encuesta;
						$item->texto_pregunta_encuesta = $question->texto_pregunta_encuesta;
						$item->tipo_pregunta_encuesta = $question->tipo_pregunta_encuesta;
						$item->tipo_campo_pregunta = $question->tipo_campo_pregunta;
						$item->opcional_pregunta_encuesta = $question->opcional_pregunta_encuesta;
						$item->clase_pregunta_encuesta = $question->clase_pregunta_encuesta;
						$item->codigo_grupo_pregunta_encuesta = $question->codigo_grupo_pregunta_encuesta;
						$item->numero_pregunta_encuesta = $question->numero_pregunta_encuesta;

						$item->subpregunta_pregunta = $question->subpregunta_pregunta;
						$item->pregunta_padre = $question->pregunta_padre;
						$item->codigo_opcion_encuesta = $question->codigo_opcion_encuesta;

						// Options questions closed, unique or mulplique answer
						$options = [];
						if(in_array($question->tipo_pregunta_encuesta, [PreguntaEncuesta::getType('single'), PreguntaEncuesta::getType('multiple')])) {
							// Choices closed questions
							$arChoices = $question->choices()->where('codigo_estado', Estado::getState('active'))->orderBy('codigo_opcion_encuesta', 'asc')->get();
							if($arChoices->count() > 0) {
								foreach ($arChoices as $choice) {
									$choiceItem = new \stdClass();
									$choiceItem->codigo_opcion_encuesta = $choice->codigo_opcion_encuesta;
									$choiceItem->texto_opcion_encuesta = $choice->texto_opcion_encuesta;

									$options[] = $choiceItem;
								}
							}
						}
						$item->opciones = $options;

						// Answers
						$item->respuesta = [];
						if(Auth::check()) {
							switch ($question->tipo_pregunta_encuesta) {
								case PreguntaEncuesta::getType('open'):
									$filter = $arAnswers->where('codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->first();
									$item->respuesta = $filter['texto_respuesta_encuesta'];
								break;

								case PreguntaEncuesta::getType('single'):
									$filter = $arAnswers->where('codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)->first();
									$item->respuesta = $filter['codigo_opcion_encuesta'];
								break;

								case PreguntaEncuesta::getType('multiple'):
									$answers = [];
									$filter = $arAnswers->where('codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta);
									foreach ($filter as $answer) {
										$answers[] = $answer->codigo_opcion_encuesta;
									}
									$item->respuesta = $answers;
								break;
							}
						}

						// Add item
						$questions[] = $item;
					}
					// Add questions
					$object->preguntas = $questions;

					// Options questions closed unique or mulplique answer
					$object->agrupaciones = $survey->groups()->select('codigo_grupo_pregunta_encuesta', 'nombre_grupo_pregunta_encuesta', 'desc_grupo_pregunta_encuesta')->get();
				}
			break;
		}

		return $object;
   	}

	/**
	 * Callback response resource.
	 */
   	public function callback(Usuario $user)
   	{
		// Check middleware requirements
		$step = PasoIngresoInstitucion::query()
			->where('codigo_institucion', RegistroSesion::getInstitution())
			->where('codigo_estado', Estado::getState('active'))
			->where('codigo_modulo', Modulo::getModule('surveys'))
			->where('codigo_recurso_modulo', $this->codigo_encuesta)
			->first();

		// Check middleware requirements
		if($step instanceof PasoIngresoInstitucion)
		{
			$response = PasoUsuario::query()
				->where('codigo_institucion', $step->codigo_institucion)
				->where('codigo_paso_ingreso', $step->codigo_paso_ingreso)
				->where('codigo_usuario', $user->codigo_usuario)->first();
			if(!$response instanceof PasoUsuario) {

				$response = new PasoUsuario();
				$response->codigo_institucion = $step->codigo_institucion;
				$response->codigo_paso_ingreso = $step->codigo_paso_ingreso;
				$response->codigo_usuario = $user->codigo_usuario;
				$response->fecha_paso_usuario = date('Y-m-d H:i:s');
				$response->hora_paso_usuario = date('H:i:s');
				$response->save();
			}
		}

		// Set complete user survey
		$userSurvey = UsuarioEncuesta::where('usuario_encuesta.codigo_encuesta', '=', $this->codigo_encuesta)
			->where('usuario_encuesta.codigo_usuario', '=', $user->codigo_usuario)->first();
		if($userSurvey instanceof UsuarioEncuesta) {
			UsuarioEncuesta::where('codigo_encuesta', $this->codigo_encuesta)->where('codigo_usuario', $user->codigo_usuario)->update(['codigo_estado' => Estado::getState('complete')]);
		}else{
			$userSurvey = new UsuarioEncuesta;
			$userSurvey->codigo_encuesta = $this->codigo_encuesta;
			$userSurvey->codigo_usuario = $user->codigo_usuario;
			$userSurvey->codigo_estado = Estado::getState('complete');
			$userSurvey->fecha_usuario_encuesta = date('Y-m-d');
			$userSurvey->hora_usuario_encuesta = date('H:i:s');
			$userSurvey->save();
		}

		if($this->codigo_encuesta == '31') {
			Auth::loginUsingId($user->codigo_usuario);
		}
   	}

   	/**
	 * Custom actions before insert.
	 */
   	public function before($request)
	{	
		$response = new \stdClass();
		$response->success = false;

		if($this->codigo_encuesta == '31') {
			// valid survey 

			// prepare data user
			$data = [];
			$data['correo_electronico'] =  isset($request['pregunta_576']) ? $request['pregunta_576'] :'';
			$data['nombre_usuario'] =  isset($request['pregunta_578']) ? $request['pregunta_578'] :'';
			$data['primer_apellido_persona'] =  isset($request['pregunta_580']) ? $request['pregunta_580'] :'';
			$data['segundo_apellido_persona'] =  isset($request['pregunta_581']) ? $request['pregunta_581'] :'';
			$data['password'] =  isset($request['pregunta_577']) ? $request['pregunta_577'] :'';
			
			$user = Usuario::getUserMail($data['correo_electronico']);
			if($user instanceof Usuario) {

				$userSurvey = UsuarioEncuesta::where('codigo_encuesta', '=', $this->codigo_encuesta)->where('codigo_usuario', '=', $user->codigo_usuario)->first();
				if($userSurvey instanceof UsuarioEncuesta) {
					$response->data = "Ya se encuentra registrado un docente líder con este correo electrónico.";
					return $response;
				}
			}else{

				$user = Usuario::store($data);
				if(RegistroSesion::getConfirmEmail()) {
					Usuario::sendConfirmacionEmail($user);
				}	
				UsuarioInstitucion::getUserInstitution($user->codigo_usuario);
			}
					
			$response->data = $user;
		}

		$response->success = true;
		return $response;
   	}

   	/**
	 * Defining Relations
	*/
    public function questions()
    {
        return $this->hasMany('App\PreguntaEncuesta','codigo_encuesta','codigo_encuesta');
    }

    public function groups()
    {
        return $this->hasMany('App\GrupoPreguntaEncuesta','codigo_encuesta','codigo_encuesta');
    }
}
