<?php


namespace App\Custom;


use App\RespuestaEncuesta;
use App\Usuario;
use App\UsuarioEncuesta;

class Compensar
{
	public static $evaluation = 17;
	public static $city = 2257;
	public static $challenge = 109;


	public static function validApplyChallenge(UsuarioEncuesta $userSurvey, $request) {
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
		 if(isset($request['pregunta_3670'])) {
		 	$answer = RespuestaEncuesta::where('codigo_pregunta_encuesta', 3670)
		 		->where('texto_respuesta_encuesta', $request['pregunta_3670'])
		 		->where('codigo_usuario_encuesta', '!=', $userSurvey->codigo_usuario_encuesta)
		 		->first();
		 	if($answer instanceof RespuestaEncuesta) {
		 		$response->success = false;
		 		$response->data = "Ya se encuentra registrado una proyecto con este numero de identificación";
		 		return $response;
		 	}
		 }

		 return $response;
	}
}
