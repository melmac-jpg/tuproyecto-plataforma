<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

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

}
