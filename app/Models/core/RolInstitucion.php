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

    public static function getRoles()
    {
        // $cache = sprintf('_%s_%s', 'roles_community', RegistroSesion::getInstitution());
        // if (Cache::has($cache)) {
        //     return Cache::get($cache);    
        // }
     
        // return Cache::rememberForever($cache, function() {
            $query = RolInstitucion::query();
            $query->leftjoin('seguridad.rol', 'rol_institucion.codigo_rol', '=', 'rol.codigo_rol');
            $query->where('rol_institucion.codigo_estado', Estado::getState('active'));
            $query->where('rol_institucion.codigo_institucion', RegistroSesion::getInstitution());
            $query->where('rol_institucion.visibilidad_usuario_rol', true);
            $query->where('rol.tipo_rol', Rol::getType('community'));
            $query->orderby('name', 'asc');        
            return $query->get();
        // });
    }

    /**
    * Rols List.
    */
    public static function getRoleList()
    {
        return [];
        // if (Cache::has('_role_list')) {
        //   return Cache::get('_role_list');    
        // }

        // return Cache::rememberForever('_role_list', function() {
        //     $query = RolInstitucion::query();
        //     $query->select('codigo_rol_comunidad', DB::raw('upper(nombre_rol_comunidad) as nombre_rol_comunidad'));
        //     $query->orderby('nombre_rol_comunidad', 'asc');
        //     $query->whereIn('rol_institucion.codigo_rol_comunidad', [RolInstitucion::getRole('entrepreneur'),RolInstitucion::getRole('investor'),RolInstitucion::getRole('mentor')]);
        //     return $query->lists('nombre_rol_comunidad','codigo_rol_comunidad')->toArray();    
        // });
    }
}
