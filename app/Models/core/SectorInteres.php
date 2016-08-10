<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Cache;

class SectorInteres extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.sector_interes';

   	protected $primaryKey = 'codigo_sector_interes';

    public static function getInterests()
    {
        if (Cache::has('_reasons_interests_ciiu')) {
            return Cache::get('_reasons_interests_ciiu');
        }

        return Cache::rememberForever('_reasons_interests_ciiu', function() {
            $query = SectorInteres::query();
            $query->select('codigo_sector_interes', 'nombre_sector_interes');
            $query->orderby('codigo_sector_interes', 'asc');
            $query->orderby('nombre_sector_interes', 'asc');
            return $query->get();
        });
    }
}
