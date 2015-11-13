<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Validator;

use App\Estado, App\PreguntaModeloNegocio;

class RespuestaModeloNegocio extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.respuesta_modelo_negocio';

   	protected $primaryKey = 'codigo_respuesta_modelo_negocio';

   	public $timestamps = false;


   	protected $fillable = array('codigo_respuesta_modelo_negocio','codigo_proyecto','codigo_pregunta_modelo_negocio','texto_respuesta_modelo_negocio');

   	public function isValid($data)
    {
        $rules = array(
            'codigo_pregunta_modelo_negocio' => 'required',
            'texto_respuesta_modelo_negocio' => 'required|max:300',
            'codigo_proyecto' => 'required'
        );

     	  $validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

    /**
  	* Answer BUsiness Model.
  	*/
   	public static function getAnswersBusinessModel($project, $businessModel)
   	{
        $query = PreguntaModeloNegocio::query();
        $query->select('codigo_respuesta_modelo_negocio', 'pregunta_modelo_negocio.codigo_pregunta_modelo_negocio', 'pregunta_modelo_negocio.pregunta_modelo_negocio',
        'respuesta_modelo_negocio.texto_respuesta_modelo_negocio', 'pregunta_modelo_negocio.ejemplo_pregunta_modelo_negocio', 'pregunta_modelo_negocio.descripcion_pregunta_modelo_negocio');
        $query->leftJoin('core.respuesta_modelo_negocio', function($join) use ($project) {
              $join->on('respuesta_modelo_negocio.codigo_pregunta_modelo_negocio', '=', 'pregunta_modelo_negocio.codigo_pregunta_modelo_negocio');
              $join->where('respuesta_modelo_negocio.codigo_proyecto', '=', $project);
        });
        $query->where('pregunta_modelo_negocio.codigo_estado', '=', Estado::getState('active'));
        $query->where('pregunta_modelo_negocio.codigo_modelo_negocio', '=', $businessModel);
        $query->orderBy('pregunta_modelo_negocio.codigo_pregunta_modelo_negocio', 'asc'); 
        return $query->get();
	}

}