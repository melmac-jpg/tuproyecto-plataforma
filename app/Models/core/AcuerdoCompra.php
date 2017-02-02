<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AcuerdoCompra extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.acuerdo_compra';

	protected $primaryKey = 'codigo_acuerdo_compra';

	public $timestamps = false;

}
