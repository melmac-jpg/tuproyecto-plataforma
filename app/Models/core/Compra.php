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
            'unidades' => 'required|integer',
       	);

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

    public static function getBuyProducts()
   	{
   		$buys = [];
		$query = Compra::query();
		$query->select('compra.codigo_compra', 'compra.valor_total_compra', 'compra.valor_total_iva', 'compra.fecha_compra', 'compra.hora_compra','compra.codigo_estado',

			// Seller data
			DB::raw("vendedor.codigo_usuario as vendedor"),
			DB::raw("COALESCE(vendedor.imagen_usuario, '".Config::get('tuproyecto.avatar_image')."') as imagen_usuario_vendedor"),
			DB::raw("vendedor.nombre_usuario as nombre_usuario_vendedor"),
			DB::raw("vendedor.primer_apellido_usuario as primer_apellido_vendedor"),
			DB::raw("vendedor.segundo_apellido_usuario as segundo_apellido_vendedor"),
			DB::raw("vendedor.nickname_usuario as nickname_usuario_vendedor"),
			DB::raw("vendedor.profesion_usuario as profesion_usuario_vendedor"),
			DB::raw("vendedor_institucion.rol_usuario_institucion as rol_vendedor"),
			DB::raw("ciudad_vendedor.nombre_ciudad as nombre_ciudad_vendedor"),
			DB::raw("pais_vendedor.nombre_pais as nombre_pais_vendedor")

			);

		$query->join('core.estado', 'compra.codigo_estado', '=', 'estado.codigo_estado');

		// User Seller
		$query->join('seguridad.usuario as vendedor', 'compra.seg_codigo_usuario', '=', 'vendedor.codigo_usuario');

		$query->leftjoin('core.ciudad as ciudad_vendedor', 'vendedor.codigo_ciudad', '=', 'ciudad_vendedor.codigo_ciudad');
		$query->leftjoin('core.pais as pais_vendedor', 'ciudad_vendedor.codigo_pais', '=', 'pais_vendedor.codigo_pais');

		// User institution

		$query->join('core.usuario_institucion as vendedor_institucion', function($join) {
			$join->on('vendedor_institucion.codigo_usuario', '=', 'vendedor.codigo_usuario')
				->where('vendedor_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('vendedor_institucion.codigo_estado', '=', Estado::getState('active'));
        });

		$query->where(function ($query) {
			$query->where('compra.codigo_usuario', Auth::user()->codigo_usuario);
		 });

   		$query->orderBy('compra.fecha_compra','asc');
   		$query->orderBy('compra.hora_compra','asc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $buy) {
				$buys[] = Compra::buildBuyUser($buy);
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
   	public static function buildBuyUser($post)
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
