<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

class TipoContenido extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.tipo_contenido';

   	protected $primaryKey = 'codigo_tipo_contenido';

	public $timestamps = false;

	protected $fillable = ['codigo_tipo_contenido'];

    public static function getType($attached) {
        switch ($attached) :
            case 'platform': return 3;
            default: return 'Not type identified';
        endswitch;
    }

	public static function getTypeContent($category)
   	{
		return TipoContenido::where('url_tipo_contenido', '=', strtolower(trim($category)))->first();
   	}

    public static function getTypes()
    {
        // if (Cache::has('_cities')) {
        //     return Cache::get('_cities');    
        // }

        // return Cache::rememberForever('_cities', function() {
            $query = TipoContenido::query();
            $query->orderby('nombre_tipo_contenido', 'asc');
            return $query->get();      
        // });
    }
}
