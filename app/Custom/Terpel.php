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
	 * Custom valid create survey apply.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function validApplyChallenge(UsuarioEncuesta $userSurvey, $request)
	{
		$response = new \stdClass();
		$response->success = true;

		// Valid user
		$user = Usuario::find($userSurvey->codigo_usuario);
		if(!$user instanceof Usuario) {
			$response->success = false;
			$response->data = trans('app.exception');
			return $response;
		}

		// Valid survey
		if(isset($request['pregunta_1888'])) {
			$answer = RespuestaEncuesta::where('codigo_pregunta_encuesta', 1888)
				->where('texto_respuesta_encuesta', $request['pregunta_1888'])
				->where('codigo_usuario_encuesta', '!=', $userSurvey->codigo_usuario_encuesta)
				->first();
			if($answer instanceof RespuestaEncuesta) {
				$response->success = false;
				$response->data = "Ya se encuentra registrada una institución con este código DANE.";
				return $response;
			}
		}

		if(isset($request['current_page']) && $request['current_page'] == 2) {
			// Validar maximo 1 tematicas por proyecto
			$query = OpcionPreguntaEncuesta::query();
			$query->select('opcion_encuesta.codigo_pregunta_encuesta', 'codigo_opcion_encuesta', 'texto_opcion_encuesta');
			$query->join('core.pregunta_encuesta', 'opcion_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
			$query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
			$query->where('pregunta_encuesta.codigo_encuesta', $userSurvey->codigo_encuesta);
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

			RespuestaEncuesta::where('codigo_usuario_encuesta', $userSurvey->codigo_usuario_encuesta)->whereIn('codigo_pregunta_encuesta', [1800,1801,1802,1803,1804,1805,1806,1807,1808])->delete();
		}
		return $response;
	}

	public static function challenge(Usuario $user, UsuarioEncuesta $userSurvey)
	{
		$query = RespuestaEncuesta::query();
		$query->join('core.pregunta_encuesta', 'pregunta_encuesta.codigo_pregunta_encuesta', '=', 'respuesta_encuesta.codigo_pregunta_encuesta');
		$query->where('respuesta_encuesta.codigo_usuario_encuesta', $userSurvey->codigo_usuario_encuesta);
		$query->whereIn('respuesta_encuesta.codigo_pregunta_encuesta', [1887,1816,1817,1818,1819,1822,1874,1860]);
		$query->orderBy('respuesta_encuesta.codigo_respuesta_encuesta', 'asc');
		$answers = $query->get();

		// Institucion
		$institution = $answers->where('codigo_pregunta_encuesta', 1887)->first();
		if(!is_null($institution) && $institution instanceof RespuestaEncuesta) {
			$user->cargo_entidad = $institution->texto_respuesta_encuesta;
		}

		// Info
		$html = '<dl>';
		foreach ($answers as $answer)
		{
			if(!in_array($answer->codigo_pregunta_encuesta, [1887])) {
				$html.= "<dt>{$answer->texto_pregunta_encuesta}</dt>";
				$html.= "<dd>{$answer->texto_respuesta_encuesta}</dd>";
			}
		}
		$html.= '</dl>';

		// Set aditional information
		$user->descripcion_adicional_usuario = $html;
		$user->save();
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
}
