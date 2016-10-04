<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator;

class ResultadoEvaluacionEmprendimiento extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.resultado_evaluacion_emprendimiento';

   	protected $primaryKey = 'codigo_resultado_evaluacion';

   	public $timestamps = false;

   	public function isValid($data)
    {
        $rules = array(
            'comentario_resultado_evaluacion' => 'required|string'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

}
