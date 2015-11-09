<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Cache;

class CategoriaClaseEspacio extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.categoria_clase_espacio';

   	protected $primaryKey = 'codigo_categoria_clase_espacio';

   	public $timestamps = false;

   	public static function getCategoryClassSpace()
    {
        if (Cache::has('_get_category_class_space')) {
            return Cache::get('_get_category_class_space');    
        }

        return Cache::rememberForever('_get_category_class_space', function() {
            $query = CategoriaClaseEspacio::query();
            $query->select('codigo_categoria_clase_espacio', 'nombre_categoria_clase_espacio');
            $query->orderby('nombre_categoria_clase_espacio', 'asc');
            return $query->lists('nombre_categoria_clase_espacio', 'codigo_categoria_clase_espacio')->toArray();  
        });
    }

}
