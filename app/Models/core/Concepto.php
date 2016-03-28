<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache;

use App\Estado, App\RegistroSesion, App\TipoConcepto, App\Concepto;

class Concepto extends Model
{
     protected $table = 'core.concepto';

    protected $primaryKey = 'codigo_concepto';

	public $timestamps = false;

    public static function getConceptList($typeConcept)
    {
        // $cache = sprintf('_%s_%s_%s', 'concept_list', $typeConcept, RegistroSesion::getInstitution());
        // if (Cache::has($cache)) {
        //     return Cache::get($cache);    
        // }

        // return Cache::rememberForever($cache, function() use ($typeConcept) {
            $query = Concepto::query();
            $query->select('codigo_concepto_institucion', 'nombre_concepto');
            $query->join('param.concepto_institucion', 'concepto.codigo_concepto', '=', 'concepto_institucion.codigo_concepto');
            $query->where('codigo_tipo_concepto', $typeConcept);
            $query->where('concepto_institucion.codigo_estado', Estado::getState('active'));
            $query->where('concepto_institucion.codigo_institucion', RegistroSesion::getInstitution());
            $query->orderby('nombre_concepto','asc');
            $query->take(30);
            return $query->get();      
        // });
    }
}
