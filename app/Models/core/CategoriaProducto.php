<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Cache, DB, Auth;

use App\Models;

use TuProyecto;

class CategoriaProducto extends Model {

	protected $table = 'core.categoria_producto';

	protected $primaryKey = 'codigo_categoria_producto';

	public $timestamps = false;

	public static function getCategories($validacion_categorias_marketplace = false)
	{
		$cache = sprintf('_%s_%s', 'categories_product_list', RegistroSesion::getInstitution());
		if (Cache::has($cache)) {
			return Cache::get($cache);
		}

		$categories = Cache::rememberForever($cache, function() {
			$query = CategoriaProducto::query();
			$query->join('core.categoria_producto_insti', function($join) {
				$join->on('categoria_producto.codigo_categoria_producto', '=', 'categoria_producto_insti.codigo_categoria_producto')
					->where('categoria_producto_insti.codigo_institucion', '=', RegistroSesion::getInstitution())
					->where('categoria_producto_insti.codigo_estado', '=', Estado::getState('active'));
			});
			$query->orderby('nombre_categoria_producto','asc');
			return $query->get();
		});

		if(Auth::check() && RegistroSesion::institution()->validacion_categorias_marketplace && $validacion_categorias_marketplace) {
			$categories_marketplace = TipoPago::getCategoriasMarketplace();
			$categories = $categories->filter(function ($value) use ($categories_marketplace) {
				return in_array($value->codigo_cat_padre_producto, $categories_marketplace);
			});
		}		
		
		return $categories->lists('nombre_categoria_producto', 'codigo_categoria_prod_insti')->toArray();
	}

	public static function getCategoryProduct($category)
	{
		return CategoriaProducto::where('url_categoria_producto', '=', strtolower(trim($category)))->first();
	}

	public static function getCategoriesList($register = null)
	{
		$categories = [];
		$query = CategoriaProducto::query();
		$query->select('categoria_producto.codigo_categoria_producto','categoria_producto_insti.codigo_categoria_prod_insti', 'nombre_categoria_producto','recom_producto_eval.codigo_categoria_producto as cod_categoria'
			);
		$query->join('core.categoria_producto_insti', function($join) {
			$join->on('categoria_producto.codigo_categoria_producto', '=', 'categoria_producto_insti.codigo_categoria_producto')
				->where('categoria_producto_insti.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('categoria_producto_insti.codigo_estado', '=', Estado::getState('active'));
		});

		$query->join('core.recom_producto_eval', function($join) use($register){
			$join->on('recom_producto_eval.codigo_categoria_producto', '=', 'categoria_producto_insti.codigo_categoria_producto')
				->where('recom_producto_eval.codigo_registro_fase_usuario', '=', $register);
		});

		// Get total posts
		$query->orderby('codigo_categoria_prod_insti','asc');
		// Get posts
		return $query->get();

	}

}
