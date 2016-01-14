<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.detalle_compra';

	protected $primaryKey = 'codigo_detalle_compra';

	public $timestamps = false;
}
