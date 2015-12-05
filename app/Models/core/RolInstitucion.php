<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache, DB;

class RolInstitucion extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.rol_institucion';

   	protected $primaryKey = 'codigo_rol_comunidad';

	public $timestamps = false;

	public static function getRole($role) {
    	switch ($role) :
		    case 'entrepreneur': return 1;
		    case 'investor': return 2;
		    case 'mentor': return 3;
			default: return 'Not role identified';
		endswitch;
    }

    /**
    * Rols List.
    */
    public static function getRoleList()
    {
        if (Cache::has('_role_list')) {
          return Cache::get('_role_list');    
        }

        return Cache::rememberForever('_role_list', function() {
            $query = RolInstitucion::query();
            $query->select('codigo_rol_comunidad', DB::raw('upper(nombre_rol_comunidad) as nombre_rol_comunidad'));
            $query->orderby('nombre_rol_comunidad', 'asc');
            $query->whereIn('rol_institucion.codigo_rol_comunidad', [RolInstitucion::getRole('entrepreneur'),RolInstitucion::getRole('investor'),RolInstitucion::getRole('mentor')]);
            return $query->lists('nombre_rol_comunidad','codigo_rol_comunidad')->toArray();    
        });
    }
}
