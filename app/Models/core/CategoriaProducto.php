<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache, DB;

use App\Models;

class CategoriaProducto extends Model {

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
            $query->select('codigo_categoria_producto', 'nombre_categoria_producto');  
            $query->orderby('nombre_categoria_producto','asc');
            return $query->lists('nombre_categoria_producto', 'codigo_categoria_producto')->toArray(); 
        });
    }

    public static function getCategoriesList()
    {
        // if (Cache::has('_cities')) {
        //     return Cache::get('_cities');    
        // }

        // return Cache::rememberForever('_cities', function() {
            $query = CategoriaProducto::query();
            $query->select('codigo_categoria_producto as key', DB::raw('upper(nombre_categoria_producto) as value'));
            $query->orderby('nombre_categoria_producto','asc');
            return $query->get();      
        // });
    }	

	public static function getCategoryProduct($category)
   	{
		return CategoriaProducto::where('url_categoria_producto', '=', strtolower(trim($category)))->first();
   	}

}
