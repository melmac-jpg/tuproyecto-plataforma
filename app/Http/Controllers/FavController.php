<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;

use DB, Auth;

use App\WishlistProducto;

class FavController extends Controller
{
	/**
     * Instantiate a new LikeController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index', 'update']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
   		abort(404);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    	//
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        if ($request->ajax()) {
			DB::beginTransaction();
        	try {
				// Decrypt src-params
				list($codigo_recurso_modulo, $id_recurso) = TuProyecto::decryptSrcParams($request->srcparams);
				if(!$codigo_recurso_modulo || !is_numeric($codigo_recurso_modulo)) {
					throw new \Exception(trans('app.exception.srcparams',['field' => 'codigo_recurso_modulo']));
				}
				if(!$id_recurso || !is_numeric($id_recurso)) {
					throw new \Exception(trans('app.exception.srcparams', ['field' => 'id_recurso']));
				}

				$query = WishlistProducto::query();
				$query->where('codigo_producto', $codigo_recurso_modulo);
				$query->where('codigo_usuario', Auth::user()->codigo_usuario);
		   		$fav = $query->first();

		   		if(!$fav instanceof WishlistProducto) {
		   			$fav = new WishlistProducto;
		   			$fav->codigo_producto = $codigo_recurso_modulo;
		   			$fav->codigo_usuario = Auth::user()->codigo_usuario;
		   		}

				$fav->codigo_estado = $request->favorito_auth ? Estado::getState('active') : Estado::getState('removed');
				$fav->save();

				// Commit Transaction
				DB::commit();
	        	return response()->json(['success' => true, 'favorito_auth' => $fav->codigo_estado ? true : false]);
			}catch(\Exception $e){
			    DB::rollback();
				// Log::error($e->getMessage());
            	return response()->json(['success' => false, 'errors' => $e->getMessage()]);
			}

			// $data = Input::all();
			// DB::beginTransaction();
   //      	try {
			// 	// Decrypt src-params
			// 	list($codigo_recurso_modulo, $id_recurso) = TuProyecto::decryptSrcParams(Input::get('srcparams'));
			// 	if(!$codigo_recurso_modulo || !is_numeric($codigo_recurso_modulo)) {
			// 		throw new \Exception(Lang::get('app.exception.srcparams',['field' => 'codigo_recurso_modulo']));
			// 	}
			// 	if(!$id_recurso || !is_numeric($id_recurso)) {
			// 		throw new \Exception(Lang::get('app.exception.srcparams', ['field' => 'id_recurso']));
			// 	}

			// 	$query = Like::query();
			// 	$query->where('like.codigo_recurso_modulo', $codigo_recurso_modulo);
			// 	$query->where('like.id_recurso', $id_recurso);
			// 	$query->where('like.codigo_usuario', Auth::user()->codigo_usuario);
			// 	$query->where('like.codigo_estado', Estado::getState('active'));
		 //   		$like = $query->first();

		 //   		if(!$like instanceof Like) {
		 // 			// Like
			// 		$like = new Like;
			// 		$like->codigo_recurso_modulo = $codigo_recurso_modulo;
			// 		$like->id_recurso = $id_recurso;
			// 		$like->codigo_estado = Estado::getState('active');
		 //   			$like->codigo_usuario = Auth::user()->codigo_usuario;
		 //   			$like->fecha_like = date('Y-m-d');
		 //   			$like->hora_like = date('H:i:s');
		 //   			$like->save();

		 //   			// Gamification (Depending of resource)
		 //   			$object = Like::getResourceLike($like->id_recurso, $like->codigo_recurso_modulo);
		 //   			if(!is_null($object) && !is_null($object->gamification_class) && !is_null($object->resource)){
			//    			PuntoUsuario::gamification($object->gamification_class, Estado::getState('active'), $object->resource->codigo_usuario, $like->codigo_like);
		 //   			}
		 //   		}
	  //  			// Prepare response
			// 	$response = Like::buildLike($like);
			// 	$response->success = true;

			// 	// Commit Transaction
			// 	DB::commit();

			// 	// Get count likes
			// 	$response->contador_like = Like::contador($like->id_recurso, $like->codigo_recurso_modulo);
			// 	return Response::json($response);
			// }catch(\Exception $e){
			//     DB::rollback();
			// 	Log::error($e->getMessage());
			// 	return Response::json(['success' => false, 'errors' => $e->getMessage()]);
			// }
		}
   		abort(404);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
