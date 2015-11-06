<?php

class ProductoEmprendimiento extends Eloquent {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.producto_emprendimiento';

	public $timestamps = false;

	public $incrementing = false;

   	public static function getProject($product)
	{
		return ProductoEmprendimiento::where('core.producto_emprendimiento.codigo_producto', $product)->first();
	}
}
