<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Cache;

class Documento extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'param.documento';

   	protected $primaryKey = 'codigo_documento';

    public static function getDocuments()
    {
        $cache = sprintf('_%s_%s', 'documents', RegistroSesion::getInstitution());
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() {
            $query = Documento::query();
            $query->select('documento.codigo_documento', 'nombre_documento');
            $query->join('param.institucion_documento', 'documento.codigo_documento', '=', 'institucion_documento.codigo_documento');
            $query->where('codigo_institucion', RegistroSesion::getInstitution());
            $query->where('codigo_estado', Estado::getState('active'));
            $query->orderby('nombre_documento','asc');
            return $query->lists('nombre_documento', 'codigo_documento')->toArray();  
        });
    }
}
