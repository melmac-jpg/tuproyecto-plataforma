<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductoEntidad extends Model
{
    /**
	* The database table used by the model.
	*
	* @var string
	*/
	protected $table = 'core.producto_entidad';

	public $incrementing = false;

	public $timestamps = false;

}
