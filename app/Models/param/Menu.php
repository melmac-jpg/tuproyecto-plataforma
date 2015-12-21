<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Cache, DB;

class Menu extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'param.menu';

   	protected $primaryKey = 'codigo_menu';

	public static function getOptionsMenu($type) {
        $cache = sprintf('_%s_%s_%s', 'options_menu', RegistroSesion::getInstitution(), $type);
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() use($type) {
            $query = MenuInstitucion::query();
            $query->select('menu_institucion.codigo_modulo', DB::raw('COALESCE(menu_institucion.nombre_item_menu, modulo.nombre_modulo) as nombre_item_menu'));
            $query->join('param.menu', 'menu_institucion.codigo_menu', '=', 'menu.codigo_menu');
			$query->join('seguridad.modulo', 'menu_institucion.codigo_modulo', '=', 'modulo.codigo_modulo');
    		$query->where('menu_institucion.codigo_estado', Estado::getState('active'));
    		$query->where('menu_institucion.codigo_institucion', RegistroSesion::getInstitution());
    		$query->where('menu.codigo_tipo_menu', $type);
            $query->orderby('codigo_modulo','asc');
            return $query->get();      
        });
	}

    public static function has($module, $type) {
        $options = Menu::getOptionsMenu($type);

        if($options->contains('codigo_modulo', $module)){
            return $options->where('codigo_modulo', $module)->first();
        } 
        return false;   
    }
}
