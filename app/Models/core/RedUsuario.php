<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use TuProyecto;

class RedUsuario extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.red_usuario';

	public $incrementing = false;

	public $timestamps = false;

	 /**
	 * Build UserNetwork.
	 */
   	public static function buildUserNetwork($userNetwork)
   	{
		$object = new \stdClass();
		$object->seg_codigo_usuario = TuProyecto::encryptSrcParams([$userNetwork->seg_codigo_usuario]);
		$object->codigo_estado = $userNetwork->codigo_estado;
		$object->codigo_institucion = $userNetwork->codigo_institucion;

		return $object;
   	}

}
