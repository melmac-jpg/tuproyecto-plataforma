<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache;

class NivelEducacion extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.nivel_educacion';

   	protected $primaryKey = 'codigo_nivel_educacion';

    public static function getLevels()
    {
        if (Cache::has('_levels_education')) {
            return Cache::get('_levels_education');
        }

        return Cache::rememberForever('_levels_education', function() {
            $query = NivelEducacion::query();
            $query->select('codigo_nivel_educacion', 'nombre_nivel_educacion');
            $query->orderby('nombre_nivel_educacion', 'asc');
            return $query->get();
        });
    }
}
