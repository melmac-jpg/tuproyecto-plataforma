<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache;

class SectorInteres extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.sector_interes';

   	protected $primaryKey = 'codigo_sector_interes';

    public static function getClass($class) {
        switch ($class) :
            case 'sections': return 1;
            case 'children': return 2;
            default: return 'Not class identified';
		endswitch;
    } 

    public static function getInterests()
    {
        if (Cache::has('_reasons_interests_ciiu')) {
            return Cache::get('_reasons_interests_ciiu');
        }

        return Cache::rememberForever('_reasons_interests_ciiu', function() {
            $query = SectorInteres::query();
            $query->select('codigo_sector_interes', 'nombre_sector_interes');
            $query->where('clase_sector_interes', self::getClass('children'));
            $query->orderby('codigo_sector_interes', 'asc');
            $query->orderby('nombre_sector_interes', 'asc');
            return $query->get();
        });
    }

	public static function getSectorByActivity($activity_code)
	{
        return SectorInteres::select('sector_economico.nombre_sector_economico')
            ->join('core.sector_economico','sector_interes.codigo_sector_economico','=','sector_economico.codigo_sector_economico')
            ->where('sector_interes.codigo_sector_interes', '=', $activity_code)
            ->first();
    }
}
