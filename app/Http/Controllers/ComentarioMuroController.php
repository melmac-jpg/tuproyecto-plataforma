<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Request, Response, Input, DB, Auth, Queue, Log, Lang;

use App\Muro, App\Comentario, App\ComentarioMuro, App\Estado;

class ComentarioMuroController extends Controller {

    /**
     * Instantiate a new ComentarioMuroController instance.
     */
    public function __construct()
    {
        // $this->beforeFilter('csrf', array('on' => 'post'));
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if (Request::ajax()) {
			if(Input::has('codigo_muro')) {
				$muro = Muro::find(Input::get('codigo_muro'));
				if(!$muro instanceof Muro) {
		            App::abort(404);
				}
				return Response::json($muro->getComments());
			}
		}
		App::abort(404);
	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		//
	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */

	public function store()
	{
		if (Request::ajax()) {
			$data = Input::all();
			$comentarioMuro = new ComentarioMuro;
			if ($comentarioMuro->isValid($data)) {
				DB::beginTransaction();
	        	try {
	        		// Comment
        			$comentario = new Comentario;
	        		$comentario->codigo_usuario = Auth::user()->codigo_usuario;
	        		$comentario->fecha_comentario = date('Y-m-d');
		   			$comentario->hora_comentario = date('H:i:s');
					$comentario->texto_comentario = Input::get('texto_comentario');
					if(Input::has('cor_codigo_comentario')) {
			   			$comentario->cor_codigo_comentario = Input::get('cor_codigo_comentario');
					}
	        		$comentario->save();

					// Comment wall
					$comentarioMuro->fill($data);
					$comentarioMuro->codigo_comentario = $comentario->codigo_comentario;
					$comentarioMuro->codigo_estado = Estado::getState('active');
		   			$comentarioMuro->save();

	   				// Gamification (Replace for gamification Likes)
	   				// PuntoUsuario::gamification('muro.comentario.participar', Estado::getState('active'), Auth::user()->codigo_usuario, $comentarioMuro->codigo_muro, $comentarioMuro->codigo_comentario);

		   			// Mail notification
					Queue::push('App\ComentarioMuro@notification',['codigo_muro' => $comentarioMuro->codigo_muro, 'codigo_comentario' => $comentarioMuro->codigo_comentario]);

		   			// Prepare response
					$response = ComentarioMuro::buildComment(ComentarioMuro::getComment($comentarioMuro->codigo_muro, $comentarioMuro->codigo_comentario));
					$response->success = true;

					// Commit Transaction
					DB::commit();
					return Response::json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
				}
			}
			return Response::json(array('success' => false, 'errors' => $comentarioMuro->errors));
		}
    	App::abort(404);
	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		//
	}


	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		//
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		//
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		//
	}


}
