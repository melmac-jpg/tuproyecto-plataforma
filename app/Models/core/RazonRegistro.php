<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache;

class RazonRegistro extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.razon_registro';

   	protected $primaryKey = 'codigo_razon_registro';

    public static function getReasons()
    {
        if (Cache::has('_get_reasons_register')) {
            return Cache::get('_get_reasons_register');    
        }

        return Cache::rememberForever('_get_reasons_register', function() {
            $query = RazonRegistro::query();
            $query->select('codigo_razon_registro', 'nombre_razon_registro');
            $query->orderby('nombre_razon_registro', 'asc');
            return $query->lists('nombre_razon_registro', 'codigo_razon_registro')->toArray();  
        });
    }
}
