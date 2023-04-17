<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EdicionEvaluacion extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.edicion_evaluacion';

	protected $primaryKey = 'codigo_edicion_evaluacion';


	/**
	 * Defining Relations
	*/
	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

	public function mentor()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','seg_codigo_usuario');
	}

	public function registroconvocatoria()
    {
        return $this->hasOne('App\RegistroConvocatoria','codigo_registro_convocatoria','codigo_registro_convocatoria');
	}

}
