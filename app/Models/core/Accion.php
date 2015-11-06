<?php

class Accion extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.accion';

   	protected $primaryKey = 'codigo_accion';

   	public static function getAction($action)
   	{
		return Accion::where('key_accion', '=', $action)->first();
   	}
}
