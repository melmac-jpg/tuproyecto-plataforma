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

	public static function getSpecialty($specialty){
		switch ($specialty) {
			case 'other': return 16;
			default: return 'Not type user identified';
		}
	}

	public static function getSpecialties( $other = null )
    {
		$specialties = [];
		$cache = sprintf('_%s_%s', '_get_user_specialties_institution', RegistroSesion::getInstitution());
        if (Cache::has($cache)) {
            $specialties = Cache::get($cache);
        }else{
	        $specialties = Cache::rememberForever($cache, function() {
	            $query = Especialidad::query();
	            $query->select('especialidad.codigo_especialidad', 'nombre_especialidad');
				$query->join('core.especialidad_institucion', function($join){
					$join->on('especialidad.codigo_especialidad', '=', 'especialidad_institucion.codigo_especialidad')
						->where('especialidad_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
				});
	            $query->orderby('nombre_especialidad', 'asc');
	            return $query->get();
	        });
		}

		if( $other == Especialidad::getSpecialty('other') ){
			return $specialties->filter(function ($item) use($other)
	        {
	            return $item->codigo_especialidad != $other;
	        })->pluck('nombre_especialidad', 'codigo_especialidad')->toArray();
		}
		return $specialties->pluck('nombre_especialidad', 'codigo_especialidad')->toArray();
    }
}
