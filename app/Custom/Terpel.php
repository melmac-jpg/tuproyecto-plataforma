<?php

namespace Custom;

use TuProyecto;

use Auth, Log, DB, URL;

use App\Usuario, App\Encuesta, App\UsuarioInstitucion, App\RegistroSesion, App\UsuarioEncuesta, App\RespuestaEncuesta, App\Entidad, App\Estado, App\Rol, App\ClaseEmprendimiento, App\DatoEntidad, App\PrivacidadContenido, App\OpcionPreguntaEncuesta, App\Tag, App\PreguntaEncuesta;

class Terpel
{
	public static $register = 31;

	public static $challenge = 63;

    public static function getClassEntrepreneurship($class) {
        switch ($class) :
            case 'entrepreneurship': return 3;
            default: return 'Not class identified';
        endswitch;
    }

   	/**
	 * Custom valid create survey register.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function validRegister(Encuesta $survey, $request)
	{
		$response = new \stdClass();
		$response->success = true;

		// Valid survey
		if(isset($request['pregunta_561'])) {
			$answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', 561)->where('respuesta_encuesta.texto_respuesta_encuesta', $request['pregunta_561'])->first();
			if($answer instanceof RespuestaEncuesta) {
				$response->success = false;
				$response->data = "Ya se encuentra registrada una institución con este código DANE.";
				return $response;
			}
		}

		return $response;
	}

   	/**
	 * Custom valid create survey apply.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function validApplyChallenge(Encuesta $survey, $request)
	{
		$response = new \stdClass();
		$response->success = true;

		if(isset($request['current_page']) && $request['current_page'] == 1) {
			// Validar maximo 1 tematicas por proyecto
			$query = OpcionPreguntaEncuesta::query();
			$query->select('opcion_encuesta.codigo_pregunta_encuesta', 'codigo_opcion_encuesta', 'texto_opcion_encuesta');
			$query->join('core.pregunta_encuesta', 'opcion_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
			$query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
			$query->where('pregunta_encuesta.codigo_encuesta', $survey->codigo_encuesta);
			$query->where('pregunta_encuesta.codigo_grupo_pregunta_encuesta', 127);
			$thematics = $query->get();

			$ctrThematics = 0;
			foreach ($thematics as $thematic) {
				if(isset($request["pregunta_{$thematic->codigo_pregunta_encuesta}_opcion_{$thematic->codigo_opcion_encuesta}"])) {
					$ctrThematics ++;
				}
			}
			if($ctrThematics == 0) {
				$response->success = false;
				$response->data = "Seleccione una temática y/o subtemática abordar por el proyecto.";
				return $response;
			}
			if($ctrThematics > 1) {
				$response->success = false;
				$response->data = "No puede seleccionar más de una temática y/o subtemática abordar por el proyecto, por favor seleccione únicamente la principal.";
				return $response;
			}
		}

		return $response;
	}

	/**
	 * Get project user terpel.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function entity()
	{
		$query = Usuario::query();
		$query->join('core.entidad', 'usuario.codigo_usuario', '=', 'entidad.codigo_usuario');

		$query->join('core.usuario_institucion', function($join) {
       		$join->on('entidad.codigo_usuario', '=', 'usuario_institucion.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query->where('entidad.seg_codigo_usuario', Auth::user()->codigo_usuario);
		return $query->first();
	}

   	/**
	 * Custom actions create survey haz terpel.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function haz(Encuesta $survey, $request)
	{
		$response = new \stdClass();
		$response->success = true;

		$query = PreguntaEncuesta::query();
		$query->select('pregunta_encuesta.codigo_pregunta_encuesta');
		$query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
		$query->where('pregunta_encuesta.codigo_encuesta', $survey->codigo_encuesta);
		$query->where('pregunta_encuesta.codigo_grupo_pregunta_encuesta', 11);
		$questions = $query->get();

		$sumanswers = 0;
		foreach ($questions as $question) {
			if(isset($request["pregunta_{$question->codigo_pregunta_encuesta}"])) {
				$sumanswers += $request["pregunta_{$question->codigo_pregunta_encuesta}"];
			}
		}
		if($sumanswers == 0) {
			$response->success = false;
			$response->data = 'El número de docentes por asignatura que participan o apoyan el proyecto debe ser mayor a cero en al menos una asignatura.';
		}

		return $response;
	}
}
