<?php

class IvaProducto extends Eloquent {

    protected $table = 'core.iva_producto';

    protected $primaryKey = 'codigo_iva_producto';

	public $timestamps = false;

	public static function getIva()
    {
        $cache = sprintf('_%s', 'iva_product');
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() {
            $query = IvaProducto::query();
            $query->select('codigo_iva_producto as key', DB::raw('valor_iva_producto as value'));  
            $query->orderby('valor_iva_producto','asc');
            return $query->get(); 
        });
    }
}
