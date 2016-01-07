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
        $cache = sprintf('_%s_%s', 'roles_community', RegistroSesion::getInstitution());
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }
     
        return Cache::rememberForever($cache, function() {
            $query = Rol::query();
            $query->leftjoin('core.rol_institucion', 'rol.id', '=', 'rol_institucion.codigo_rol');
            $query->where('rol_institucion.codigo_estado', Estado::getState('active'));
            $query->where('rol_institucion.codigo_institucion', RegistroSesion::getInstitution());
            $query->where('rol_institucion.visibilidad_usuario_rol', true);
            $query->where('rol.tipo_rol', Rol::getType('community'));
            $query->orderby('name', 'asc');        
            return $query->get();
        });
    }
}
