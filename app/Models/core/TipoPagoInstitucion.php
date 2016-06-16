<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TipoPagoInstitucion extends Model
{
 
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.tipo_pago_institucion';

   	protected $primaryKey = 'codigo_tipo_pago_insti';

   	public $timestamps = false;
}
