<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Model;

class DiscusionAcuerdoCompra extends Model
{
 	/**
	* The database table used by the model.
	*
	* @var string
	*/
	protected $table = 'core.discucion_acuerdo_compra';

	public $incrementing = false;

	public $timestamps = false;
}
