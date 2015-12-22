<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

class Rol extends Model {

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

    public static function getType($type) {
    	switch ($type) :
		    case 'community': return 1;
		    case 'platform': return 2;
		endswitch;
    }
}
