<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto;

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

	public static function getSurveyUrl($url) {
		return Encuesta::whereRaw("trim(lower(url_encuesta)) = trim(lower('$url'))")
			->whereRaw("trim(lower(url_encuesta)) != ''")
			->whereNotNull('url_encuesta')->first();
   	}

   	public static function buildSurvey(Encuesta $survey)
   	{
   		$object = new \stdClass();
		$object->codigo_encuesta = TuProyecto::encryptSrcParams([$survey->codigo_encuesta]);
		$object->url_encuesta = $survey->url_encuesta;
		$object->nombre_encuesta = $survey->nombre_encuesta;
		$object->descripcion_encuesta = $survey->descripcion_encuesta;

		$datas = $survey->questions()->get();
		$questions = [];
		if(count($datas) > 0) {
			foreach ($datas as $data) {
				$question = new \stdClass();
				$question->codigo_pregunta_encuesta = TuProyecto::encryptSrcParams([$data->codigo_pregunta_encuesta]);
				$question->texto_pregunta_encuesta = $data->texto_pregunta_encuesta;
				$question->tipo_pregunta_encuesta = $data->tipo_pregunta_encuesta;
				$question->obligatoria_pregunta = $data->obligatoria_pregunta;
				$questions[] = $question;
			}
		}
		$object->preguntas = $questions;

		return $object;
   	}

   	/**
	 * Defining Relations
	*/

    public function questions()
    {
        return $this->hasMany('App\PreguntaEncuesta','codigo_encuesta','codigo_encuesta');
    }
}
