<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Canal extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.canal';

   	protected $primaryKey = 'codigo_canal';

   	public static function getChannels() {
   		$query = self::query();
   		$query->select('codigo_canal', 'nombre_canal', 'descripcion_canal', 'canal_abierto', 'codigo_categoria_canal', 'contador_inscritos', 'url_canal');
   		$query->where('codigo_institucion', RegistroSesion::getInstitution());
   		$query->where('codigo_estado', Estado::getState('active'));
   		return $query->get();
   	}
}
