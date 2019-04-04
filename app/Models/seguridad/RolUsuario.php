<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RolUsuario extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'seguridad.rol_usuario';

	public $incrementing = false;

	public $timestamps = false;
}
