<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Cache;

class EtapaProyecto extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.etapa_proyecto';

   	protected $primaryKey = 'codigo_etapa_proyecto';

	public static function getStages()
    {
        $cache = sprintf('_%s_%s', 'stages_project', RegistroSesion::getInstitution());
        if (Cache::has($cache)) {
            return Cache::get($cache);
        }

        return Cache::rememberForever($cache, function() {
            $query = EtapaProyecto::query();
            $query->where('codigo_estado', Estado::getState('active'));
            $query->where('codigo_institucion', RegistroSesion::getInstitution());
            $query->orderby('codigo_etapa_proyecto','asc');
        	return $query->get();
        });
    }

    /**
    * Stages List.
    */
    public static function getStagesList()
    {
        
        $cache = sprintf('_%s_%s', 'stages_list', RegistroSesion::getInstitution());
        if (Cache::has($cache)) {
            return Cache::get($cache);
        }

        return Cache::rememberForever($cache, function() {
            $query = EtapaProyecto::query();
            $query->where('codigo_estado', Estado::getState('active'));
            $query->where('codigo_institucion', RegistroSesion::getInstitution());
            $query->orderby('codigo_etapa_proyecto','asc');
            return $query->pluck('nombre_etapa_proyecto','codigo_etapa_proyecto')->toArray();
        });
    }
}
