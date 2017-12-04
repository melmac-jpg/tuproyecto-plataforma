<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache;

class OcupacionPersona extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.ocupacion_persona';

   	protected $primaryKey = 'codigo_ocupacion_persona';

   	public $timestamps = false;

    public static function getActivities()
    {
        if (Cache::has('_ocupations_person')) {
            return Cache::get('_ocupations_person');
        }

        return Cache::rememberForever('_ocupations_person', function() {
            $query = self::query();
            $query->select('codigo_ocupacion_persona', 'nombre_ocupacion_persona');
            $query->orderby('codigo_ocupacion_persona', 'asc');
            return $query->get();
        });
    }
}
