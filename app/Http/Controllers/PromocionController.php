<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use TuProyecto, Auth, Log, DB;

use App\Promocion, App\DetallePromocion, App\Producto, App\Estado, App\RegistroSesion, App\UsuarioInstitucion;

class PromocionController extends Controller
{
	/**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
			return response()->json( Promocion::promotions( $request->all() ) );
		}
		return view('public/marketplace/main');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
		// only create promotions when user contains seller role
		if( Auth::user()->hasRole(['seller']) === false) {
        	return redirect()->route( 'marketplace.ventas.promocion.create' );
		}

		return view('public/marketplace/main');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->ajax()){
			$data = $request->all();

			$userInstitution = UsuarioInstitucion::where('codigo_usuario', Auth::user()->codigo_usuario)
				->where('codigo_institucion', RegistroSesion::getInstitution())->first();

			$promotion = new Promocion;
			if ($promotion->isValid($data)) {

				DB::beginTransaction();
	        	try {
					// Promotion
					$promotion->fill($data);
					$promotion->codigo_estado = Estado::getState('pending');
					$promotion->codigo_usuario_institucion = $userInstitution->codigo_usuario_institucion;
					$promotion->fecha_creacion_promocion = date("Y-m-d H:i:s");
		   			$promotion->save();

					$message = 'El anuncio se ha creado correctamente.';

					if($request->has('codigo_producto') && !empty($request->codigo_producto)){
						$product = Producto::find($request->codigo_producto);
						if(!$product instanceof Producto){
							abort(404);
						}

						$promotionDetail = new DetallePromocion;
						$promotionDetail->codigo_producto = $request->codigo_producto;
						$promotionDetail->codigo_promocion = $promotion->codigo_promocion;
						$promotionDetail->codigo_estado = Estado::getState('pending');
						$promotionDetail->valor_detalle_promocion = ($request->porcentaje_descuento_promocion / 100) * $product->precio_producto;
						$promotionDetail->porcentaje_descuento_promocion = $request->porcentaje_descuento_promocion;
						$promotionDetail->save();

						$message = 'La promoción se ha creado correctamente.';
					}

		   			// Prepare response
					$response = $promotion;
					$response->codigo_promocion = TuProyecto::encryptSrcParams([$promotion->codigo_promocion]);
					$response->message = $message;
					$response->success = true;

					// Commit Transaction
					DB::commit();
					return response()->json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return response()->json(['success' => false, 'errors' => trans('app.exception')]);
				}
			}
			return response()->json(array('success' => false, 'errors' => $promotion->errors));
		}
		abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
		// Decrypt src-params
		list($codigo_promocion) = TuProyecto::decryptSrcParams($id);
		if(!$codigo_promocion || !is_numeric($codigo_promocion)) {
			abort(403);
		}

		$promotion = Promocion::promotion( $codigo_promocion );
		if(!$promotion instanceof Promocion){
			throw new \Exception("No se encontró el id: $codigo_promocion");
		}

		if($request->ajax()){
			return response()->json( Promocion::buildPromotion($promotion) );
		}
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
		// Decrypt src-params
		list($codigo_promocion) = TuProyecto::decryptSrcParams($id);
		if(!$codigo_promocion || !is_numeric($codigo_promocion)) {
			abort(403);
		}

		$promotion = Promocion::promotion( $codigo_promocion );
		if(!$promotion instanceof Promocion){
			throw new \Exception("No se encontró el id: $codigo_promocion");
		}

		if($request->ajax()){
			return response()->json( Promocion::buildPromotion($promotion) );
		}

		return view('public/marketplace/main');
		// return redirect()->route( 'marketplace.ventas.promocion.edit', $id );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
		if($request->ajax()){
			$data = $request->all();

			// Decrypt src-params
			list($codigo_promocion) = TuProyecto::decryptSrcParams($id);
			if(!$codigo_promocion || !is_numeric($codigo_promocion)) {
				abort(403);
			}

			$promotion = Promocion::find($codigo_promocion);
			if(!$promotion instanceof Promocion){
				abort(404);
			}

			$userInstitution = UsuarioInstitucion::where('codigo_usuario', Auth::user()->codigo_usuario)
				->where('codigo_institucion', RegistroSesion::getInstitution())->first();

			if ($promotion->isValid($data)) {

				DB::beginTransaction();
	        	try {
					// Promotion
					$promotion->fill($data);
		   			$promotion->save();

					$message = 'El anuncio se ha editado correctamente.';

					if($request->has('codigo_producto') && !empty($request->codigo_producto)){
						$product = Producto::find($request->codigo_producto);
						if(!$product instanceof Producto){
							throw new \Exception("No se ha encontrado el código: $request->codigo_producto");
						}

						$promotionDetail = DetallePromocion::where('codigo_promocion', $promotion->codigo_promocion)->first();
						$promotionDetail->codigo_producto = $request->codigo_producto;
						$promotionDetail->valor_detalle_promocion = ($request->porcentaje_descuento_promocion / 100) * $product->precio_producto;
						$promotionDetail->porcentaje_descuento_promocion = $request->porcentaje_descuento_promocion;
						$promotionDetail->save();

						$message = 'La promoción se ha editado correctamente.';
					}

		   			// Prepare response
					$response = $promotion;
					$response->codigo_promocion = TuProyecto::encryptSrcParams([$promotion->codigo_promocion]);
					$response->message = $message;
					$response->success = true;

					// Commit Transaction
					DB::commit();
					return response()->json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return response()->json(['success' => false, 'errors' => trans('app.exception')]);
				}
			}
			return response()->json(array('success' => false, 'errors' => $promotion->errors));
		}
		abort(404);
    }
}
