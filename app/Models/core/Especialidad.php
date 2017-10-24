<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache;

class Especialidad extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.especialidad';

   	protected $primaryKey = 'codigo_especialidad';

	public static function getSpecialties()
    {
        if (Cache::has('_get_user_specialties')) {
            return Cache::get('_get_user_specialties');    
        }

        return Cache::rememberForever('_get_user_specialties', function() {
            $query = Especialidad::query();
            $query->select('codigo_especialidad', 'nombre_especialidad');
            $query->where('codigo_institucion', RegistroSesion::getInstitution());            
            $query->orderby('nombre_especialidad', 'asc');
            return $query->lists('nombre_especialidad', 'codigo_especialidad')->toArray();  
        });
    }
}
