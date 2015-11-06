<?php

class Rol extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'seguridad.rol';

   	protected $primaryKey = 'codigo_rol';

	public static function getRole($role) {
    	switch ($role) :
		    case 'superadmin': return 1;
		    case 'admininstitution': return 2;
		    case 'user': return 3;
			default: return 'Not role identified';
		endswitch;
    }
}
