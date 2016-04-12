<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache;

use TuProyecto;

use Request, View, Response, App, Lang, Log, DB, Input, Auth;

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
        $cache = sprintf('_%s_%s', 'requirement_program', $program);
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() use ($program)  {
            $query = Fase::query();
            $query->select('requisito_convocatoria.codigo_requisito_convocatoria', 'nombre_requisito_convocatoria');
        	$query->join('core.requisito_fase','fase.codigo_fase', '=', 'requisito_fase.codigo_fase');
            $query->join('core.requisito_convocatoria','requisito_fase.codigo_requisito_convocatoria', '=', 'requisito_convocatoria.codigo_requisito_convocatoria');

            $query->where('fase.codigo_convocatoria', $program);
            $query->orderby('nombre_requisito_convocatoria','asc');
        	return $query->get();
        });
    }

    /**
     * Defining Relations
    */
    public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }
}
