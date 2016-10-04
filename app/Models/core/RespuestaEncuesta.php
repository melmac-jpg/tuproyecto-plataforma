<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class RespuestaEncuesta extends Model
{
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'core.respuesta_encuesta';

   	protected $primaryKey = 'codigo_respuesta_encuesta';
    
    public $timestamps = false;


    public static function buildAnswer(Collection $arAnswers, $tipo_pregunta, $codigo_pregunta)
    {    	
    	$respuesta = null;
       	switch ($tipo_pregunta) {
			case PreguntaEncuesta::getType('open'):
				$filter = $arAnswers->where('codigo_pregunta_encuesta', $codigo_pregunta)->first();
				$respuesta = $filter['texto_respuesta_encuesta'];
			break;

			case PreguntaEncuesta::getType('single'):
				$filter = $arAnswers->where('codigo_pregunta_encuesta', $codigo_pregunta)->first();
				$respuesta = $filter['codigo_opcion_encuesta'];
			break;

			case PreguntaEncuesta::getType('multiple'):
				$answers = [];
				$filter = $arAnswers->where('codigo_pregunta_encuesta', $codigo_pregunta);
				foreach ($filter as $answer) {
					$answers[] = $answer->codigo_opcion_encuesta;
				}
				$respuesta = $answers;
			break;

			case PreguntaEncuesta::getType('upload'):
				$filter = $arAnswers->where('codigo_pregunta_encuesta', $codigo_pregunta)->first();
				$respuesta = $filter['texto_respuesta_encuesta'];
			break;

			case PreguntaEncuesta::getType('matriz'):
				$answers = [];
				$filter = $arAnswers->where('codigo_pregunta_encuesta', $codigo_pregunta);
				foreach ($filter as $answer) {
					$answers["{$answer->codigo_opcion_encuesta}_{$answer->cor_codigo_opcion_encuesta}"] = $answer->texto_respuesta_encuesta;
				}
				$respuesta = $answers;
			break;
		}
		return $respuesta;
    }
}
