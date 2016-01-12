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

   	protected $fillable = ['nombre_producto','descripcion_producto','codigo_categoria_producto','imagen_producto','precio_producto', 'codigo_iva_producto', 'codigo_clase_producto', 'codigo_privacidad_contenido', 'resumen_producto'];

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
		$query->select('producto.codigo_producto', 'nombre_producto', 'imagen_producto', 'descripcion_producto', 'url_producto','nombre_categoria_producto', 'producto.contador_like','precio_producto','producto.codigo_clase_producto','nombre_categoria_producto','producto.codigo_privacidad_contenido','producto.codigo_iva_producto','valor_iva_producto', 'nombre_usuario','primer_apellido_usuario','segundo_apellido_usuario','nombre_ciudad','nombre_pais','rol_usuario_institucion','profesion_usuario','nickname_usuario','imagen_usuario','producto.codigo_estado','resumen_producto','nombre_clase_producto','puntos_producto','nombre_proyecto','resumen_proyecto');

    	$query->join('core.clase_producto', 'producto.codigo_clase_producto', '=', 'clase_producto.codigo_clase_producto');
    	$query->join('core.categoria_producto', 'producto.codigo_categoria_producto', '=', 'categoria_producto.codigo_categoria_producto');

		$query->leftJoin('core.iva_producto', 'producto.codigo_iva_producto', '=', 'iva_producto.codigo_iva_producto');

		// User Product
		$query->join('seguridad.usuario', 'producto.codigo_usuario', '=', 'usuario.codigo_usuario');
		// Proyect Product
		$query->join('core.producto_emprendimiento', 'producto.codigo_producto', '=', 'producto_emprendimiento.codigo_producto');
		$query->join('core.proyecto', 'producto_emprendimiento.codigo_proyecto', '=', 'proyecto.codigo_proyecto');

		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		$query->join('core.producto_institucion', function($join) {
       		$join->on('producto.codigo_producto', '=', 'producto_institucion.codigo_producto')
				->where('producto_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('producto_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query->join('core.usuario_institucion as usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
        });


		$query->where('producto.codigo_estado', '=', Estado::getState('active'));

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
				$producto->codigo_producto =TuProyecto::encryptSrcParams([$product->codigo_producto]);
				$producto->imagen_producto = $product->imagen_producto;
				$producto->url_producto = $product->url_producto;
				$producto->puntos_producto = $product->puntos_producto;
				$producto->nombre_proyecto = $product->nombre_proyecto;
				$producto->resumen_proyecto = $product->resumen_proyecto;
				$producto->contador_like = $product->contador_like;
				$producto->nombre_producto = $product->nombre_producto;
				$producto->descripcion_producto = $product->descripcion_producto;
				$producto->precio_producto = $product->precio_producto;
				$producto->currency = $product->codigo_clase_producto == ClaseProducto::getClassProduct('reward') ? 'pts' : '$';
				$producto->nombre_corto_producto = $product->nombre_producto;
				$producto->nombre_categoria_producto = $product->nombre_categoria_producto;
				$producto->valor_iva_producto = $product->valor_iva_producto;
				$producto->codigo_privacidad_contenido = $product->codigo_privacidad_contenido;
				$producto->codigo_categoria_producto = $product->codigo_categoria_producto;
				$producto->codigo_iva_producto = $product->codigo_iva_producto;
				$producto->codigo_estado = $product->codigo_estado;
				$producto->resumen_producto = $product->resumen_producto;
				$producto->nombre_clase_producto = $product->nombre_clase_producto;

				$producto->nombre_usuario = $product->nombre_usuario;
				$producto->primer_apellido_usuario = $product->primer_apellido_usuario;
				$producto->segundo_apellido_usuario = $product->segundo_apellido_usuario;
				$producto->imagen_usuario = $product->imagen_usuario;
				$producto->nickname_usuario = $product->nickname_usuario;
				$producto->profesion_usuario = $product->profesion_usuario;
				$producto->nombre_ciudad = $product->nombre_ciudad;
				$producto->nombre_pais = $product->nombre_pais;
				$producto->rol_usuario_institucion = $product->rol_usuario_institucion;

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
	public static function getProductUrl($product)
	{
		$query = Producto::query();
		$query->select('producto.codigo_producto', 'nombre_producto', 'imagen_producto', 'descripcion_producto', 'url_producto','nombre_categoria_producto', 'producto.contador_like','precio_producto','producto.codigo_clase_producto','nombre_categoria_producto','producto.codigo_privacidad_contenido','producto.codigo_iva_producto','valor_iva_producto', 'nombre_usuario','primer_apellido_usuario','segundo_apellido_usuario','nombre_ciudad','nombre_pais','rol_usuario_institucion','profesion_usuario','nickname_usuario','imagen_usuario','producto.codigo_estado','resumen_producto','nombre_clase_producto','puntos_producto','nombre_proyecto','resumen_proyecto');

		$query->join('core.clase_producto', 'producto.codigo_clase_producto', '=', 'clase_producto.codigo_clase_producto');
    	$query->join('core.categoria_producto', 'producto.codigo_categoria_producto', '=', 'categoria_producto.codigo_categoria_producto');
    	$query->leftJoin('core.iva_producto', 'producto.codigo_iva_producto', '=', 'iva_producto.codigo_iva_producto');

    	// Proyect Product
		$query->join('core.producto_emprendimiento', 'producto.codigo_producto', '=', 'producto_emprendimiento.codigo_producto');
		$query->join('core.proyecto', 'producto_emprendimiento.codigo_proyecto', '=', 'proyecto.codigo_proyecto');

    	// User Product
		$query->join('seguridad.usuario', 'producto.codigo_usuario', '=', 'usuario.codigo_usuario');

		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		$query->join('core.producto_institucion', function($join) {
       		$join->on('producto.codigo_producto', '=', 'producto_institucion.codigo_producto')
				->where('producto_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('producto_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query->join('core.usuario_institucion as usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
        });

		$query->whereRaw("trim(lower(url_producto)) = trim(lower('$product'))");
		return $query->first();
	}

	/**
	 * Build Producto.
	*/
   	public static function buildProduct($product)
   	{
		$object = new \stdClass();
		$object->codigo_producto = TuProyecto::encryptSrcParams([$product->codigo_producto]);
		$object->imagen_producto = $product->imagen_producto;

		$object->nombre_producto = ucfirst(strtolower($product->nombre_producto));
		$object->nombre_corto_producto =  ucfirst(TuProyecto::cutStrictFormatString($product->nombre_producto, 70));
		$object->descripcion_producto =  $product->descripcion_producto;
		$object->contador_like =  $product->contador_like;
		$object->url_producto = $product->url_producto;
		$object->precio_producto = $product->precio_producto;
		$object->puntos_producto = $product->puntos_producto;

		$object->nombre_categoria_producto= ucfirst(strtolower($product->nombre_categoria_producto));
		$object->valor_iva_producto= $product->valor_iva_producto;
		$object->codigo_privacidad_contenido = $product->codigo_privacidad_contenido;

		$object->codigo_categoria_producto = $product->codigo_categoria_producto;
		$object->codigo_iva_producto = $product->codigo_iva_producto;
		$object->codigo_estado = $product->codigo_estado;
		$object->resumen_producto = $product->resumen_producto;
		$object->nombre_clase_producto = $product->nombre_clase_producto;
		$object->nombre_proyecto = $product->nombre_proyecto;
		$object->resumen_proyecto = $product->resumen_proyecto;

		// Data user seller
		$object->nombre_usuario = $product->nombre_usuario;
		$object->primer_apellido_usuario = $product->primer_apellido_usuario;
		$object->segundo_apellido_usuario = $product->segundo_apellido_usuario;
		$object->imagen_usuario = $product->imagen_usuario;
		$object->nickname_usuario = $product->nickname_usuario;
		$object->profesion_usuario = $product->profesion_usuario;
		$object->nombre_ciudad = $product->nombre_ciudad;
		$object->nombre_pais = $product->nombre_pais;
		$object->rol_usuario_institucion = $product->rol_usuario_institucion;

		return $object;
   	}

   	/**
	 * Defining Relations
	*/

	public function categoria()
    {
        return $this->hasOne('CategoriaProducto','codigo_categoria_producto','codigo_categoria_producto');
    }

    public function productoInstitucion()
    {
        return $this->hasOne('App\ProductoInstitucion','codigo_producto','codigo_producto');
    }

}
