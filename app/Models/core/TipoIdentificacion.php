<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache;

class TipoIdentificacion extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.tipo_identificacion';

	protected $primaryKey = 'codigo_tipo_identificacion';

	public $timestamps = false;

	public static function getIdentificationType()
	{
		$identification = [];
		$cache = sprintf('_%s_%s', '_get_identification_type_institution', RegistroSesion::getInstitution());
        if (Cache::has($cache)) {
            $identification = Cache::get($cache);
        }else{
	        $identification = Cache::rememberForever($cache, function() {
	            $query = TipoIdentificacion::query();
	            $query->select('tipo_id_institucion.codigo_tipo_identificacion', 'nombre_tipo_identificacion');
				$query->join('core.tipo_id_institucion', function($join){
					$join->on('tipo_identificacion.codigo_tipo_identificacion', '=', 'tipo_id_institucion.codigo_tipo_identificacion')
						->where('tipo_id_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
				});
	            $query->orderby('nombre_tipo_identificacion', 'asc');
	            return $query->get();
	        });
		}

		return $identification->lists('nombre_tipo_identificacion', 'codigo_tipo_identificacion')->toArray();
	}
}
