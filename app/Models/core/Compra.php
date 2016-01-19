<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator, TuProyecto, DB, Input, Auth, Config;

class Compra extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.compra';

	protected $primaryKey = 'codigo_compra';

	public $timestamps = false;

	/**
	* Valid create purchase.
	*/
   	public function isValid($data)
    {
        $rules = array(
        	'codigo_producto' => 'required',
            'unidades' => 'integer',
       	);

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

    public static function getTypeUser($type) {
        switch ($type):
            case 'seller': return 1;
            case 'Buyer': return 2;
            default: return 'Not type identified';
        endswitch;
    }

    /**
	 * SQL used to validate the state of purchase.
	 *
	 * @var string
	 */
	public static $raw_purchase = '(CASE 
			WHEN (COALESCE(compra.codigo_estado, 0) = 14)  THEN \'pending\'
			WHEN (COALESCE(compra.codigo_estado, 0) = 3)  THEN \'cancelled\'
			WHEN (COALESCE(compra.codigo_estado, 0) = 7) THEN \'confirmed\'	 
		END)';

    public static function getProductsUser($typeuser)
   	{
   		$buys = [];
		$query = Compra::query();
		$query->select('compra.codigo_compra', 'compra.valor_total_compra', 'compra.valor_total_iva', 'compra.fecha_compra', 'compra.hora_compra','compra.codigo_estado','imagen_usuario','nombre_usuario','primer_apellido_usuario','segundo_apellido_usuario','telefono_usuario','movil_usuario','correo_electronico','nombre_ciudad','nombre_pais','nombre_proyecto','imagen_proyecto','imagen_producto','nombre_producto','valor_total_puntos','compra.codigo_tipo_pago','compra.codigo_tipo_envio','unidad_producto',
			(Auth::check() ? DB::raw(sprintf('%s %s', Compra::$raw_purchase, 'as state_purchase')) : DB::raw('\'\' as state_purchase')));

		$query->join('core.estado', 'compra.codigo_estado', '=', 'estado.codigo_estado');
		$query->join('core.producto', 'compra.codigo_producto', '=', 'producto.codigo_producto');
		$query->join('core.producto_emprendimiento', 'compra.codigo_producto', '=', 'producto_emprendimiento.codigo_producto');
		$query->join('core.proyecto', 'producto_emprendimiento.codigo_proyecto', '=', 'proyecto.codigo_proyecto');

		$query->leftjoin('core.tipo_pago', 'compra.codigo_tipo_pago', '=', 'tipo_pago.codigo_tipo_pago');
		$query->leftjoin('core.tipo_envio', 'compra.codigo_tipo_envio', '=', 'tipo_envio.codigo_tipo_envio');

		switch ($typeuser) {
		    case Compra::getTypeUser('seller'):
     			$query->join('seguridad.usuario', 'compra.codigo_usuario', '=', 'usuario.codigo_usuario');
				$query->where('compra.seg_codigo_usuario', Auth::user()->codigo_usuario);
		    	break;
		    case Compra::getTypeUser('buyer'):
     			$query->join('seguridad.usuario', 'compra.seg_codigo_usuario', '=', 'usuario.codigo_usuario');
			    $query->where('compra.codigo_usuario', Auth::user()->codigo_usuario);
		    	break;
		    default:
					// 
			break;			
		}

		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		// User institution

   		$query->orderBy('compra.fecha_compra','asc');
   		$query->orderBy('compra.hora_compra','asc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $buy) {
				$buys[] = Compra::buildProductUser($buy);
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $buys;
   		return $response;
   	}


   	/**
	* Build  Buys User.
	*/
   	public static function buildProductUser($post)
   	{
		$object = new \stdClass();
		$object->codigo_compra = TuProyecto::encryptSrcParams([$post->codigo_compra]);
		$object->id = $post->codigo_compra;
		$object->valor_total_compra = $post->valor_total_compra;
		$object->valor_total_iva = $post->valor_total_iva;
		$object->valor_total_puntos = $post->valor_total_puntos;
		$object->fecha_compra = $post->fecha_compra;
		$object->hora_compra = $post->hora_compra;
		$object->codigo_tipo_pago = $post->codigo_tipo_pago;
		$object->codigo_tipo_envio = $post->codigo_tipo_envio;
		$object->unidad_producto = $post->unidad_producto;

		$object->nombre_usuario = $post->nombre_usuario;
		$object->primer_apellido = $post->primer_apellido_usuario;
		$object->segundo_apellido = $post->segundo_apellido_usuario;
		$object->imagen_usuario = $post->imagen_usuario;
		$object->telefono_usuario = $post->telefono_usuario;
		$object->movil_usuario = $post->movil_usuario;
		$object->correo_electronico = $post->correo_electronico;
		$object->nombre_ciudad = $post->nombre_ciudad;
		$object->nombre_pais= $post->nombre_pais;
		$object->state_purchase = $post->state_purchase;
		$object->nombre_proyecto = $post->nombre_proyecto;
		$object->imagen_proyecto = $post->imagen_proyecto;
		$object->imagen_producto = $post->imagen_producto;
		$object->nombre_producto = $post->nombre_producto;

		return $object;
   	}
}
