<?php

class CanalRegistro extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'param.canal_registro';

   	protected $primaryKey = 'codigo_canal_registro';

 	public static function getChanels()
    {
		$query = CanalRegistro::query();
		$query->where('codigo_institucion', '=', RegistroSesion::getInstitution());
		$query->orderBy('nombre_canal_registro', 'asc');
		return $query->lists('nombre_canal_registro', 'codigo_canal_registro');
    }
}
