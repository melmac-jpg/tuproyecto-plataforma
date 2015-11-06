<?php

class SectorInteres extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.sector_interes';

   	protected $primaryKey = 'codigo_sector_interes';

    public static function getInterests()
    {
        if (Cache::has('_get_reasons_interests')) {
            return Cache::get('_get_reasons_interests');    
        }

        return Cache::rememberForever('_get_reasons_interests', function() {
            $query = SectorInteres::query();
            $query->select('codigo_sector_interes', 'nombre_sector_interes');
            $query->orderby('nombre_sector_interes', 'asc');
            return $query->lists('nombre_sector_interes', 'codigo_sector_interes');  
        });
    }
}
