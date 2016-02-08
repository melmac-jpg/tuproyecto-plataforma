<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

class Fase extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.fase';

   	protected $primaryKey = 'codigo_fase';


   	public static function getRequirementProgram($program)
    {
        // $cache = sprintf('_%s_%s', 'requirement_program', $program);
        // if (Cache::has($cache)) {
        //     return Cache::get($cache);    
        // }

        // return Cache::rememberForever($cache, function() {
        //     $query = Fase::query();
        //     $query->select('codigo_requisito_convocatoria', 'nombre_requisito_convocatoria');
        //     $query->where('codigo_convocatoria', $program);
        //     $query->orderby('nombre_categoria_proyecto','asc');
        // 	return $query->lists('nombre_categoria_proyecto', 'codigo_categoria_proyecto')->toArray();
        // });
    }
}
