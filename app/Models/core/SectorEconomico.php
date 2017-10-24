<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache, DB;

class SectorEconomico extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.sector_economico';

   	protected $primaryKey = 'codigo_sector_economico';

    public static function getSectors()
    {
        if (Cache::has('_economic_sectors')) {
            return Cache::get('_economic_sectors');
        }

        return Cache::rememberForever('_economic_sectors', function() {
            $query = SectorEconomico::query();
            $query->orderby('nombre_sector_economico', 'asc');
            return $query->get();
        });
    }

    public static function getEconomicSectorsList()
    {
        if (Cache::has('_get_economic_sectors')) {
            return Cache::get('_get_economic_sectors');    
        }

        return Cache::rememberForever('_get_economic_sectors', function() {
            $query = SectorEconomico::query();
            $query->select('codigo_sector_economico', 'nombre_sector_economico');
            // $query->where('codigo_institucion', RegistroSesion::getInstitution());
            $query->orderby('nombre_sector_economico', 'asc');            
            return $query->lists('nombre_sector_economico', 'codigo_sector_economico')->toArray();  
        });
    }
}
