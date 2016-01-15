<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.detalle_compra';

	protected $primaryKey = 'codigo_detalle_compra';

	public $timestamps = false;

	public static function getDetailProducts($buy)
   	{
   		$buys = [];
		$query = DetalleCompra::query();
		$query->select('detalle_compra.codigo_detalle_compra', 'detalle_compra.codigo_compra', 'detalle_compra.codigo_producto', 'detalle_compra.puntos_compra_producto', 'detalle_compra.precio_compra_producto', 'detalle_compra.iva_detalle_compra','detalle_compra.unidades_detalle_compra'
			);

		$query->join('core.estado', 'detalle_compra.codigo_estado', '=', 'estado.codigo_estado');
		$query->join('core.compra', 'detalle_compra.codigo_compra', '=', 'compra.codigo_compra');
		$query->join('core.producto', 'detalle_compra.codigo_producto', '=', 'producto.codigo_producto');

		$query->where('compra.codigo_compra',$buy);

   		$query->orderBy('compra.fecha_compra','asc');
   		$query->orderBy('compra.hora_compra','asc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $buy) {
				$buys[] = DetalleCompra::buildBuyProduct($buy);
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
   	public static function buildBuyProduct($post)
   	{
		$object = new \stdClass();
		$object->codigo_compra = TuProyecto::encryptSrcParams([$post->codigo_compra]);
		$object->valor_total_compra = $post->valor_total_compra;
		$object->valor_total_iva = $post->valor_total_iva;
		$object->fecha_compra = $post->fecha_compra;
		$object->hora_compra = $post->hora_compra;
		$object->codigo_estado = $post->codigo_estado;

		$object->nombre_usuario_vendedor = $post->nombre_usuario_vendedor;
		$object->primer_apellido_vendedor = $post->primer_apellido_vendedor;
		$object->segundo_apellido_vendedor = $post->segundo_apellido_vendedor;
		$object->imagen_usuario_vendedor = $post->imagen_usuario_vendedor;
		$object->nickname_usuario_vendedor = $post->nickname_usuario_vendedor;
		$object->profesion_usuario_vendedor = $post->profesion_usuario_vendedor;
		$object->nombre_ciudad_vendedor = $post->nombre_ciudad_vendedor;
		$object->nombre_pais_vendedor= $post->nombre_pais_vendedor;
		$object->rol_vendedor = $post->rol_vendedor;

		$object->owner = Auth::user()->codigo_usuario == $post->codigo_usuario ? true : false;
		return $object;
   	}
}
