<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Request, View, Response, Auth, Input, DB, Queue, Log, Lang;

use TuProyecto;

use App\Contenido, App\Comentario, App\Estado, App\ComentarioContenido;

class ComentarioContenidoController extends Controller {

	/**
     * Instantiate a new ComentarioContenidoController instance.
     */
    public function __construct()
    {
        $this->beforeFilter('csrf', ['on' => 'post']);
        $this->beforeFilter('auth', ['except' => ['index']]);
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if (Request::ajax()) {
			if(Input::has('codigo_contenido')) {
				// Decrypt src-params
				list($codigo_contenido) = TuProyecto::decryptSrcParams(Input::get('codigo_contenido'));
				if(!$codigo_contenido || !is_numeric($codigo_contenido)) {
					App::abort(403);
				}
				$article = Contenido::find($codigo_contenido);
				if(!$article instanceof Contenido) {
		            App::abort(404);
				}
				return Response::json($article->getComments());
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
			// Decrypt src-params
			list($codigo_contenido) = TuProyecto::decryptSrcParams(Input::get('codigo_contenido'));
			if(!$codigo_contenido || !is_numeric($codigo_contenido)) {
				App::abort(403);
			}
			$article = Contenido::find($codigo_contenido);
			if(!$article instanceof Contenido) {
	            return;
			}

			$comentarioContenido = new ComentarioContenido;
			if ($comentarioContenido->isValid($data)) {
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

					// Comment project
					$comentarioContenido->codigo_contenido = $article->codigo_contenido;
					$comentarioContenido->codigo_comentario = $comentario->codigo_comentario;
					$comentarioContenido->codigo_estado = Estado::getState('active');
		   			$comentarioContenido->save();

		   			// Mail notification
					Queue::push('App\ComentarioContenido@notification', ['codigo_contenido' => $comentarioContenido->codigo_contenido, 'codigo_comentario' => $comentarioContenido->codigo_comentario]);
					
		   			// Prepare response
					$response = ComentarioContenido::buildComment(ComentarioContenido::getComment($comentarioContenido->codigo_contenido, $comentarioContenido->codigo_comentario));
					$response->success = true;
					$response->requestPost = true;

					// Commit Transaction
					DB::commit();
					return Response::json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}
			}
			return Response::json(array('success' => false, 'errors' => $comentarioContenido->errors));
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
