<?php

namespace App\Models\mongodb;

use Illuminate\Database\Eloquent\Model;

class Notificaciones extends Model
{
   	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'seguridad.usuario';

	protected $primaryKey = 'codigo_usuario';
}