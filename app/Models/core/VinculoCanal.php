<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use DB;

class VinculoCanal extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.vinculo_canal';

   	protected $primaryKey = 'codigo_vinculo_canal';

	public $timestamps = false;

	public static function getSuggestions($codigo_profesion_persona = null)
	{
		$suggestions = [];
		if( $codigo_profesion_persona ) {
			$query = self::query();
			$query->select(DB::raw('DISTINCT(codigo_canal)'));
			$query->where(function ($query) use($codigo_profesion_persona) {
				$query->where('tabla_vinculo_canal', 'profesion_persona');
				$query->where('codigo_recurso', '=', $codigo_profesion_persona);
			});
			$suggestions = $query->lists('codigo_canal')->toArray();
		}
		return $suggestions;
	}
}
