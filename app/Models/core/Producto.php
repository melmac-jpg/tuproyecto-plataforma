<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Validator, Input, Auth, DB, Lang, App;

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

   	protected $fillable = ['nombre_producto','descripcion_producto','codigo_categoria_producto','precio_producto', 'codigo_iva_producto', 'codigo_clase_producto', 'resumen_producto','cantidad_producto','imagen_producto'];

	protected $nullable = ['codigo_iva_producto','precio_producto','cantidad_producto'];

   	/**
	* Valid create Product.
	*/
   	public function isValid($data)
    {
        $rules = array(
            'nombre_producto' => 'required|max:60',
            'resumen_producto' => 'required|string|words:1,200',
            'codigo_proyecto' => 'required'
       	);

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

   	/**
	* Valid publication product.
	*/
   	public function isValidPublication($data)
    {
        $rules = [
            'precio_producto' => 'required|numeric|min:1',
          	'nombre_producto' => 'required|max:80',
          	'resumen_producto' => 'required|max:200',
          	'imagen_producto' => 'required'
       	];

        $messages = [
        	'precio_producto.required' => Lang::get('marketplace.publication.required', ['attribute' => 'precio']),
        	'precio_producto.min' => Lang::get('marketplace.publication.required', ['attribute' => 'precio'])
        ];

     	$validator = Validator::make($data, $rules, $messages);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

   	/**
	 * SQL used to validate the state of product.
	 *
	 * @var string
	 */
	public static $raw_product = '(CASE
			WHEN (COALESCE(producto.codigo_estado, 0) = 8)  THEN \'published\'
			WHEN (COALESCE(producto.codigo_estado, 0) = 14) THEN \'pending\'
			WHEN (COALESCE(producto.codigo_estado, 0) = 2)  THEN \'review\'
		END)';

   	public static function getProducts()
   	{
   		$products = [];
		$query = Producto::query();
		$query->select('proyecto.codigo_proyecto','producto.codigo_categoria_producto','producto.codigo_producto', 'nombre_producto', DB::raw("COALESCE(imagen_producto, '".config('tuproyecto.no_image')."') as imagen_producto"), 'descripcion_producto', 'url_producto','nombre_categoria_producto', 'producto.contador_like','precio_producto','producto.codigo_clase_producto','nombre_categoria_producto','producto.codigo_iva_producto','valor_iva_producto','nombre_ciudad','nombre_pais','rol_usuario_institucion','profesion_usuario','nickname_usuario','imagen_usuario', 'resumen_producto','nombre_clase_producto','puntos_producto','nombre_proyecto','resumen_proyecto', 'clase_producto.manejo_unidades','producto.codigo_usuario',
			(Auth::check() ? DB::raw(sprintf('%s %s', Producto::$raw_product, 'as state_product')) : DB::raw('\'\' as state_product')), DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario"));

    	$query->join('core.clase_producto', 'producto.codigo_clase_producto', '=', 'clase_producto.codigo_clase_producto');
    	$query->join('core.categoria_producto', 'producto.codigo_categoria_producto', '=', 'categoria_producto.codigo_categoria_producto');

		$query->leftJoin('core.iva_producto', 'producto.codigo_iva_producto', '=', 'iva_producto.codigo_iva_producto');

		// User Product
		$query->join('seguridad.usuario', 'producto.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');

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

		switch (Input::get('type')) {
		    case 'trending':
     			$query->where('producto.codigo_estado', '=', Estado::getState('active'));
	            $query->where('producto.contador_like', '>', 0);
		   		$query->orderBy('producto.contador_like','desc');
	        break;

		    case 'owner':
     			$query->where('producto.codigo_usuario', Auth::user()->codigo_usuario);
	        break;

		    case 'project':
		    	// Decrypt src-params
		        list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('srcparams-user'));
		        if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
		            App::abort(403);
		        }
	            $query->where('producto.codigo_usuario',$codigo_usuario);
	            $query->where('producto_emprendimiento.codigo_proyecto', Input::get('project'));
		    
    		break;
		    default:
	    		$query->where(function($query)
	        	{
					$query->where('producto.codigo_estado', '=', Estado::getState('active'));
					if(Auth::check()) {
     					$query->orWhere('producto.codigo_usuario', Auth::user()->codigo_usuario);
					}
				});
				$query->where('producto_emprendimiento.codigo_estado', '=', Estado::getState('active'));
			break;
		}

		if(Input::has('category')){
			$query->where('producto.codigo_categoria_producto', Input::get('category'));
		}
		if(Input::has('class_product')){
			$query->where('producto.codigo_clase_producto', Input::get('class_product'));
		}

		$total_entries = $query->get()->count();

    	$query->skip(Input::get('offset'))->take(Input::get('limit'));

		$query->orderBy('producto.codigo_producto','desc');

        // Get posts
		$data = $query->get();

		if(count($data) > 0) {
			foreach ($data as $product) {
				$products[] = Producto::buildProduct($product);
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
		$query->select('proyecto.codigo_proyecto','producto.codigo_categoria_producto','producto.codigo_producto', 'nombre_producto', DB::raw("COALESCE(imagen_producto, '".config('tuproyecto.no_image')."') as imagen_producto"), 'descripcion_producto', 'url_producto','nombre_categoria_producto', 'producto.contador_like','precio_producto', 'cantidad_producto', 'producto.codigo_clase_producto','nombre_categoria_producto', 'producto.codigo_iva_producto','valor_iva_producto', DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario"),'nombre_ciudad','nombre_pais','rol_usuario_institucion','profesion_usuario','nickname_usuario','imagen_usuario','resumen_producto','nombre_clase_producto','puntos_producto','nombre_proyecto','resumen_proyecto', 'clase_producto.manejo_unidades','producto.codigo_usuario','producto.codigo_estado',
			(Auth::check() ? DB::raw(sprintf('%s %s', Producto::$raw_product, 'as state_product')) : DB::raw('\'\' as state_product')));

		$query->join('core.clase_producto', 'producto.codigo_clase_producto', '=', 'clase_producto.codigo_clase_producto');
    	$query->join('core.categoria_producto', 'producto.codigo_categoria_producto', '=', 'categoria_producto.codigo_categoria_producto');
    	$query->leftJoin('core.iva_producto', 'producto.codigo_iva_producto', '=', 'iva_producto.codigo_iva_producto');

    	// Proyect Product
		$query->join('core.producto_emprendimiento', 'producto.codigo_producto', '=', 'producto_emprendimiento.codigo_producto');
		$query->join('core.proyecto', 'producto_emprendimiento.codigo_proyecto', '=', 'proyecto.codigo_proyecto');

    	// User Product
		$query->join('seguridad.usuario', 'producto.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');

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
		$object->id_producto = $product->codigo_producto;

		$object->nombre_producto = $product->nombre_producto;
		$object->descripcion_producto =  $product->descripcion_producto;
		$object->contador_like =  $product->contador_like;
		$object->url_producto = $product->url_producto;
		$object->precio_producto = $product->precio_producto;
		$object->puntos_producto = $product->puntos_producto;
		$object->cantidad_producto = $product->cantidad_producto?:0;
		$object->manejo_unidades = $product->manejo_unidades;

		$object->nombre_categoria_producto= $product->nombre_categoria_producto;
		$object->valor_iva_producto= $product->valor_iva_producto;

		$object->codigo_categoria_producto = $product->codigo_categoria_producto;
		$object->codigo_iva_producto = $product->codigo_iva_producto;
		$object->state_product = $product->state_product;
		$object->resumen_producto = $product->resumen_producto;
		$object->nombre_clase_producto = $product->nombre_clase_producto;
		$object->codigo_clase_producto = $product->codigo_clase_producto;
		$object->nombre_proyecto = $product->nombre_proyecto;
		$object->resumen_proyecto = $product->resumen_proyecto;
		$object->codigo_estado = $product->codigo_estado;
		$object->codigo_proyecto = $product->codigo_proyecto;

		// Data user seller
		$object->nombre_usuario = $product->nombre_usuario;
		$object->imagen_usuario = $product->imagen_usuario;
		$object->nickname_usuario = $product->nickname_usuario;
		$object->profesion_usuario = $product->profesion_usuario;
		$object->nombre_ciudad = $product->nombre_ciudad;
		$object->nombre_pais = $product->nombre_pais;
		$object->rol_usuario_institucion = $product->rol_usuario_institucion;

		$object->owner = (Auth::check() && Auth::user()->codigo_usuario == $product->codigo_usuario) ? true : false;
		// Secure srcparams
		$object->srcparams = TuProyecto::encryptSrcParams([$product->codigo_producto, Recurso::getResource('producto.gestion')]);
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

	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

}
