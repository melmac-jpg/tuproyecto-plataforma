<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Cache;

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
            $query->select('menu_institucion.codigo_modulo');
			$query->join('param.menu', 'menu_institucion.codigo_menu', '=', 'menu.codigo_menu');
    		$query->where('menu_institucion.codigo_estado', Estado::getState('active'));
    		$query->where('menu_institucion.codigo_institucion', RegistroSesion::getInstitution());
    		$query->where('menu.codigo_tipo_menu', $type);
            $query->orderby('codigo_modulo','asc');
            return $query->lists('codigo_modulo')->toArray();      
        });
	}

    public static function has($module, $type) {
        $options = Menu::getOptionsMenu($type);
        if(is_array($options) && count($options) > 0 && in_array($module, $options)){
            return true;    
        }
        return false;   
    }
}
