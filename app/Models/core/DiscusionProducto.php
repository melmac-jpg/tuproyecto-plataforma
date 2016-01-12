<?php

namespace App\Models\core;

use Illuminate\Database\Eloquent\Model;

class DiscusionProducto extends Model
{
	/**
	* The database table used by the model.
	*
	* @var string
	*/
	protected $table = 'core.discucion_producto';

	public $incrementing = false;

	public $timestamps = false;
}
