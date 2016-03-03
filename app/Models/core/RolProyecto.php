<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache;

class RolProyecto extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.rol_proyecto';

   	protected $primaryKey = 'codigo_rol_proyecto';

	public $timestamps = false;

    public static function getProjectRol()
    {
       $cache = sprintf('_%s', 'rol_project');
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

		return Cache::rememberForever($cache, function() {
			$query = RolProyecto::query();
			$query->select('codigo_rol_proyecto as key', 'nombre_rol_proyecto as value');
			$query->orderby('nombre_rol_proyecto','asc');
			return $query->get();
        });

    }
}
