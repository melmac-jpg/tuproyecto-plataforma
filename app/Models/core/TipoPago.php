<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache;

class TipoPago extends Model
{
    protected $table = 'core.tipo_pago';

    protected $primaryKey = 'codigo_tipo_pago';

    public $timestamps = false;

    public static function getTypes()
    {
        if (Cache::has('_payment_types')) {
            return Cache::get('_payment_types');    
        }

        return Cache::rememberForever('_payment_types', function() {
            $query = TipoPago::query();
            $query->orderby('nombre_tipo_pago','asc');
            return $query->get();      
        });
    }
}
