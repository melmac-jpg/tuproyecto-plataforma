<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache;

class TipoPago extends Model
{
    protected $table = 'core.tipo_pago';

    protected $primaryKey = 'codigo_tipo_pago';

    public $timestamps = false;

    public static function getTypePayment($payment) {
        switch ($payment) :
            case 'voucher': return 2;
            default: return 'Not payment identified';
        endswitch;
    }

    public static function getTypes()
    {
        $cache = sprintf('_%s_%s', '_payment_types', RegistroSesion::getInstitution());
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() {

            $query = TipoPago::query();
            $query->join('core.tipo_pago_institucion', function($join) {
                $join->on('tipo_pago.codigo_tipo_pago', '=', 'tipo_pago_institucion.codigo_tipo_pago')
                    ->where('tipo_pago_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
                    ->where('tipo_pago_institucion.codigo_estado', '=', Estado::getState('active'));
            });
            $query->orderby('nombre_tipo_pago','asc');
            return $query->get();      
        });
    }
}
