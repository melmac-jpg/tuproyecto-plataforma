<?php

namespace Custom;

use TuProyecto;

use Auth, Log, DB, URL;

use App\Usuario, App\Encuesta, App\UsuarioInstitucion, App\RegistroSesion, App\UsuarioEncuesta, App\RespuestaEncuesta, App\Entidad, App\Estado, App\Rol, App\ClaseEmprendimiento, App\DatoEntidad, App\PrivacidadContenido, App\OpcionPreguntaEncuesta, App\Tag, App\PreguntaEncuesta;

class Terpel
{
	public static $register = 31;

	public static $challenge = 99;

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
		// if(isset($request['pregunta_2152'])) {
		// 	$answer = RespuestaEncuesta::where('codigo_pregunta_encuesta', 2152)
		// 		->where('texto_respuesta_encuesta', $request['pregunta_2152'])
		// 		->where('codigo_usuario_encuesta', '!=', $userSurvey->codigo_usuario_encuesta)
		// 		->first();
		// 	if($answer instanceof RespuestaEncuesta) {
		// 		$response->success = false;
		// 		$response->data = "Ya se encuentra registrada una institución con este código DANE.";
		// 		return $response;
		// 	}
		// }

		if(isset($request['current_page']) && $request['current_page'] == 2) {
			// Validar maximo 1 tematicas por proyecto
			$query = OpcionPreguntaEncuesta::query();
			$query->select('opcion_encuesta.codigo_pregunta_encuesta', 'codigo_opcion_encuesta', 'texto_opcion_encuesta');
			$query->join('core.pregunta_encuesta', 'opcion_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
			$query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
			$query->where('pregunta_encuesta.codigo_encuesta', $userSurvey->codigo_encuesta);
			$query->where('pregunta_encuesta.codigo_grupo_pregunta_encuesta', 236);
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

			RespuestaEncuesta::where('codigo_usuario_encuesta', $userSurvey->codigo_usuario_encuesta)->whereIn('codigo_pregunta_encuesta', [3293,3295,3297,3299,3300,3302,3304,3306,3307])->delete();
		}


		if(isset($request['current_page']) && $request['current_page'] == 5) {
			// Validar maximo 9 y minimo 1 ambito de cambio

			$query_spheres = OpcionPreguntaEncuesta::query();
			$query_spheres->select('opcion_encuesta.codigo_pregunta_encuesta', 'codigo_opcion_encuesta', 'texto_opcion_encuesta');
			$query_spheres->join('core.pregunta_encuesta', 'opcion_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
			$query_spheres->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
			$query_spheres->where('pregunta_encuesta.codigo_encuesta', $userSurvey->codigo_encuesta);
			$query_spheres->where('pregunta_encuesta.codigo_grupo_pregunta_encuesta', 240);
			$spheres = $query_spheres->get();

			$ctrSpheres = 0;

			foreach ($spheres as $sphere) {
				if(isset($request["pregunta_{$sphere->codigo_pregunta_encuesta}_opcion_{$sphere->codigo_opcion_encuesta}"])) {
					$ctrSpheres ++;
				}
			}			

			if($ctrSpheres != 9) {
				$response->success = false;
				$response->data = "Debe seleccionar 3 opciones en cada ámbito.";
				return $response;
			}

			RespuestaEncuesta::where('codigo_usuario_encuesta', $userSurvey->codigo_usuario_encuesta)->whereIn('codigo_pregunta_encuesta', [3327,3337,3348])->delete();
		}
		return $response;
	}

	public static function challenge(Usuario $user, UsuarioEncuesta $userSurvey)
	{
		$query = RespuestaEncuesta::query();
		$query->join('core.pregunta_encuesta', 'pregunta_encuesta.codigo_pregunta_encuesta', '=', 'respuesta_encuesta.codigo_pregunta_encuesta');
		$query->where('respuesta_encuesta.codigo_usuario_encuesta', $userSurvey->codigo_usuario_encuesta);
		$query->whereIn('respuesta_encuesta.codigo_pregunta_encuesta', [3269, 3310,3311,3312,3314,3318, 3361]);
		$query->orderBy('respuesta_encuesta.codigo_respuesta_encuesta', 'asc');
		$answers = $query->get();

		// Institucion
		$institution = $answers->where('codigo_pregunta_encuesta', 3269)->first();
		if(!is_null($institution) && $institution instanceof RespuestaEncuesta) {
			$user->cargo_entidad = $institution->texto_respuesta_encuesta;
		}

		// Info
		$html = '<dl>';
		foreach ($answers as $answer)
		{
			if(!in_array($answer->codigo_pregunta_encuesta, [3269])) {
				$html.= "<dt>{$answer->texto_pregunta_encuesta}</dt>";
				$html.= "<dd>{$answer->texto_respuesta_encuesta}</dd>";
			}
		}
		$html.= '</dl>';

		// Set aditional information
		$user->descripcion_adicional_usuario = $html;
		$user->save();
	}
}