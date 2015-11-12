<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Validator, Input;

use TuProyecto;

use App\Estado, App\ClaseProducto;

class Producto extends BaseModel {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.producto';

   	protected $primaryKey = 'codigo_producto';

   	public $timestamps = false;

   	protected $fillable = ['nombre_producto','descripcion_producto','codigo_clase_producto','privacidad_producto','codigo_categoria_producto','imagen_producto','precio_producto', 'codigo_iva_producto'];

	protected $nullable = ['codigo_iva_producto'];

   	/**
	* Valid create Product.
	*/
   	public function isValid($data)
    {
        $rules = array(
            'nombre_producto' => 'required|max:80',
            'descripcion_producto' => 'required|string|words:1,200',
            'codigo_proyecto' => 'required'        
       	);

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

    public static function getPrivacies()
    {
    	return [1 => 'Publico', 2  => 'Mi red', 3 => 'Mi Institucion', 4 => 'Privado'];
   	}

   	public static function getProducts()
   	{
   		$products = [];
		$query = Producto::query();
		$query->select('producto.codigo_producto','nombre_producto','descripcion_producto','imagen_producto','url_producto','url_categoria_producto','precio_producto','producto.codigo_clase_producto', 'producto.codigo_categoria_producto', 'nombre_categoria_producto','privacidad_producto','producto.codigo_iva_producto','valor_iva_producto');

    	$query->join('core.clase_producto', 'producto.codigo_clase_producto', '=', 'clase_producto.codigo_clase_producto');
    	$query->join('core.categoria_producto', 'producto.codigo_categoria_producto', '=', 'categoria_producto.codigo_categoria_producto');

		$query->leftJoin('core.iva_producto', 'producto.codigo_iva_producto', '=', 'iva_producto.codigo_iva_producto');
		$query->where('producto.codigo_estado', '=', Estado::getState('active'));

		if(Input::has('category') && Input::get('category')!="") {
				$category = Input::get('category');
	 			$query->whereRaw("trim(lower(url_categoria_producto)) = trim(lower('$category'))");
 		}
 		// Filters
		$type = Input::has('type') ? Input::get('type') : 'productos';
		if ($type) {
			switch ($type) {
			    case 'productos':
         			$query->where('producto.codigo_clase_producto', '=',ClaseProducto::getClassProduct('product'));
			        break;
			    case 'recompensas';
	    		  	$query->where('producto.codigo_clase_producto', '=',ClaseProducto::getClassProduct('reward'));
			    	break;
			    case 'proyectos':
			    	$query->join('core.producto_emprendimiento', function($join) {
			       		$join->on('producto.codigo_producto', '=', 'producto_emprendimiento.codigo_producto')
							->where('producto_emprendimiento.codigo_proyecto', '=', Input::get('project'))
							->where('producto_emprendimiento.codigo_estado', '=', Estado::getState('active'));
			      	});
			    	break;
			}
		}

		switch (Input::get('typeData')) {
		    case 'trending':
     			$query->where(function($query)
		        {
		            $query->where('producto.contador_like', '>', 0);
    		   		$query->orderBy('producto.contador_like','desc');
		        });
		    	break;
		}
		$total_entries = $query->get()->count();

    	$query->skip(Input::get('offset'))->take(Input::get('limit'));

		$query->orderBy('producto.codigo_producto','desc');

        // Get posts
		$data = $query->get();

		if(count($data) > 0) {
			foreach ($data as $product) {
				$producto = new \stdClass();
				$producto->codigo_producto = $product->codigo_producto;
				$producto->imagen_producto = $product->imagen_producto;
				$producto->url_producto = $product->url_producto;
				$producto->url_categoria_producto = $product->url_categoria_producto;
				$producto->contador_like = $product->contador_like;
				$producto->nombre_producto = $product->nombre_producto;
				$producto->descripcion_producto = $product->descripcion_producto;
				$producto->precio_producto = $product->precio_producto;
				$producto->currency = $product->codigo_clase_producto == ClaseProducto::getClassProduct('reward') ? 'pts' : '$';
				$producto->nombre_corto_producto = TuProyecto::cutFormatString($product->nombre_producto, 60);
				$producto->nombre_categoria_producto = $product->nombre_categoria_producto;
				$producto->valor_iva_producto = $product->valor_iva_producto;
				$producto->nombre_privacidad_producto = Producto::getPrivacies()[$product->privacidad_producto];
				$producto->privacidad_producto = $product->privacidad_producto;
				$producto->codigo_categoria_producto = $product->codigo_categoria_producto;
				$producto->codigo_iva_producto = $product->codigo_iva_producto;
				$products[] = $producto;
			}
		}

	  	$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $products;
   		return $response;

   	}

   	/**
	* Producto data detail from url.
	*/
	public static function getProductUrl($product, $category=null)
	{
		$query = Producto::query();
		$query->select('producto.codigo_producto', 'nombre_producto', 'imagen_producto', 'descripcion_producto', 'url_producto', 'url_categoria_producto','nombre_categoria_producto', 'contador_like','precio_producto','producto.codigo_clase_producto','nombre_categoria_producto','privacidad_producto','producto.codigo_iva_producto','valor_iva_producto');
		$query->join('core.clase_producto', 'producto.codigo_clase_producto', '=', 'clase_producto.codigo_clase_producto');
    	$query->join('core.categoria_producto', 'producto.codigo_categoria_producto', '=', 'categoria_producto.codigo_categoria_producto');
    	$query->leftJoin('core.iva_producto', 'producto.codigo_iva_producto', '=', 'iva_producto.codigo_iva_producto');
    	
		if($category){
			$query->where('url_categoria_producto', '=', strtolower(trim($category)));
		}

		$query->where('url_producto', '=', strtolower(trim($product)));

		return $query->first();
	}

	/**
	 * Build Producto.
	*/
   	public static function buildProduct($product)
   	{
		$object = new \stdClass();
		$object->codigo_producto = $product->codigo_producto;
		$object->imagen_producto = $product->imagen_producto;

		$object->nombre_producto = ucfirst(strtolower($product->nombre_producto));
		$object->nombre_corto_producto =  ucfirst(TuProyecto::cutStrictFormatString($product->nombre_producto, 70));
		$object->descripcion_producto =  $product->descripcion_producto;
		$object->contador_like =  $product->contador_like;
		$object->url_producto = $product->url_producto;
		$object->precio_producto = $product->precio_producto;
		$object->currency = $product->codigo_clase_producto == ClaseProducto::getClassProduct('reward') ? 'pts' : '$';
		$object->url_categoria_producto = $product->url_categoria_producto;

		$object->nombre_categoria_producto= ucfirst(strtolower($product->nombre_categoria_producto));
		$object->valor_iva_producto= $product->valor_iva_producto;
		$object->nombre_privacidad_producto = Producto::getPrivacies()[$product->privacidad_producto];
		$object->privacidad_producto = $product->privacidad_producto;
		$object->codigo_categoria_producto = $product->codigo_categoria_producto;
		$object->codigo_iva_producto = $product->codigo_iva_producto;

		return $object;
   	}

   	/**
	 * Defining Relations
	*/

	public function categoria()
    {
        return $this->hasOne('CategoriaProducto','codigo_categoria_producto','codigo_categoria_producto');
    }

}
