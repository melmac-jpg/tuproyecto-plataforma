<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache, Input;

use App\Estado, App\RegistroSesion, App\TipoConcepto, App\Concepto;

class Concepto extends Model
{
     protected $table = 'core.concepto';

    protected $primaryKey = 'codigo_concepto';

	public $timestamps = false;

    public static function getConceptList()
    {
        $query = Concepto::query();
        $query->select('codigo_concepto_institucion as key', 'nombre_concepto as value');
        $query->join('param.concepto_institucion', 'concepto.codigo_concepto', '=', 'concepto_institucion.codigo_concepto');
        $query->where('codigo_tipo_concepto', TipoConcepto::getTypeConcept(Input::get('type')));
        $query->where('concepto_institucion.codigo_estado', Estado::getState('active'));
        $query->where('concepto_institucion.codigo_institucion', RegistroSesion::getInstitution());
        
        $query->whereRaw("trim(lower(nombre_concepto)) ilike trim(lower('%".Input::get('q')."%'))");
        // $query->whereRaw("trim(lower(nombre_concepto)) ilike trim(lower('%".Input::get('q')."%'))");

        // $query->where(function ($query) {
        //     $query->whereRaw("trim(lower(nombre_concepto)) ilike trim(lower('%".Input::get('q')."%'))")
        //         ->orwhereRaw("trim(lower(nombre_concepto)) ilike trim(lower('".Input::get('q')."%'))")
        //         ->orwhereRaw("trim(lower(nombre_concepto)) ilike trim(lower('%".Input::get('q')."'))");
        // });

        $query->orderby('nombre_concepto','asc');
        $query->take(200);
        return $query->get();      
    }
}
