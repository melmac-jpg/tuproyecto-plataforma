<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator, TuProyecto, DB, Input, Auth, Config;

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

	public static function getDetailProducts($purchase)
   	{
   		$buys = [];
		$query = DetalleCompra::query();
		$query->select('detalle_compra.codigo_detalle_compra', 'detalle_compra.codigo_compra', 'detalle_compra.codigo_producto', 'detalle_compra.puntos_compra_producto', 'detalle_compra.precio_compra_producto', 'detalle_compra.iva_detalle_compra','detalle_compra.unidades_detalle_compra','nombre_producto','resumen_producto','nombre_clase_producto','imagen_producto','url_producto'
			);

		$query->join('core.estado', 'detalle_compra.codigo_estado', '=', 'estado.codigo_estado');
		$query->join('core.compra', 'detalle_compra.codigo_compra', '=', 'compra.codigo_compra');
		$query->join('core.producto', 'detalle_compra.codigo_producto', '=', 'producto.codigo_producto');
		$query->join('core.clase_producto', 'producto.codigo_clase_producto', '=', 'clase_producto.codigo_clase_producto');

		$query->where('detalle_compra.codigo_compra',$purchase);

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
		$object->codigo_compra_detalle = TuProyecto::encryptSrcParams([$post->codigo_compra_detalle]);
		$object->codigo_compra = TuProyecto::encryptSrcParams([$post->codigo_compra]);
		$object->codigo_producto = $post->codigo_producto;
		$object->puntos_compra_producto 
		= $post->puntos_compra_producto;
		$object->precio_compra_producto = $post->precio_compra_producto;
		$object->iva_detalle_compra = $post->iva_detalle_compra;
		$object->unidades_detalle_compra = $post->unidades_detalle_compra;
		$object->nombre_producto = $post->nombre_producto;
		$object->resumen_producto = $post->resumen_producto;
		$object->nombre_clase_producto = $post->nombre_clase_producto;
		$object->imagen_producto = $post->imagen_producto;
		$object->url_producto = $post->url_producto;

        $valor_total = $post->precio_compra_producto * $post->unidades_detalle_compra;
        $object->valor_total = $valor_total;

		return $object;
   	}
}
