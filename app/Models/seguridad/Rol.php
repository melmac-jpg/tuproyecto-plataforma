<?php

namespace App;

use Zizaco\Entrust\EntrustRole;

class Rol extends EntrustRole {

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
