<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DatoEntidad extends Model
{
   	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.dato_entidad';

	protected $primaryKey = 'codigo_dato_entidad';

	public $timestamps = false;
}
