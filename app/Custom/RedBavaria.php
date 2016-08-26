<?php

namespace Custom;

use Auth, Log, DB, URL;

use App\Encuesta, App\RespuestaEncuesta;

class RedBavaria
{
	public static $abierta = 48;
	public static $climatica = 50;
	public static $transicion = 51;
	public static $mujer = 52;
	public static $reto = 53;

   	/**
	 * Custom actions insert apply.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function apply(Encuesta $survey, $request)
	{
		$response = new \stdClass();
		$response->success = true;

		// Valid survey
		$query = RespuestaEncuesta::query();
		$query->whereIn('respuesta_encuesta.codigo_pregunta_encuesta', [1417,1416, 1415]);
		switch ($survey->codigo_encuesta) {
			case RedBavaria::$abierta:
				$query->where('respuesta_encuesta.texto_respuesta_encuesta', $request['pregunta_1417']);
			break;
			case RedBavaria::$climatica:
				$query->where('respuesta_encuesta.texto_respuesta_encuesta', $request['pregunta_1416']);
			break;
			case RedBavaria::$transicion:
				$query->where('respuesta_encuesta.texto_respuesta_encuesta', $request['pregunta_1415']);
			break;
			case RedBavaria::$mujer:
				$query->where('respuesta_encuesta.texto_respuesta_encuesta', $request['pregunta_1414']);
			break;
			case RedBavaria::$reto:
				$query->where('respuesta_encuesta.texto_respuesta_encuesta', $request['pregunta_1408']);
			break;
		}
		$answer = $query->first();

		if($answer instanceof RespuestaEncuesta) {
			$response->success = false;
			$response->data = 'Ya se encuentra registrado un emprendimiento asociado a este numero de identificación. Recuerda que solo se puede aplicar a una categoría por persona o por emprendimiento.';
		}
		return $response;
	}
}
