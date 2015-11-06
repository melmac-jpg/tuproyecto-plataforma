<?php

class CategoriaProducto extends Eloquent {

    protected $table = 'core.categoria_producto';

    protected $primaryKey = 'codigo_categoria_producto';

	public $timestamps = false;

	public static function getCategories()
    {
        $cache = sprintf('_%s', 'categories_product');
        if (Cache::has($cache)) {
            return Cache::get($cache);    
        }

        return Cache::rememberForever($cache, function() {
            $query = CategoriaProducto::query();
            $query->select('codigo_categoria_producto as key', DB::raw('upper(nombre_categoria_producto) as value'));  
            $query->orderby('nombre_categoria_producto','asc');
            return $query->get(); 
        });
    }	

	public static function getCategoryProduct($category)
   	{
		return CategoriaProducto::where('url_categoria_producto', '=', strtolower(trim($category)))->first();
   	}

}
