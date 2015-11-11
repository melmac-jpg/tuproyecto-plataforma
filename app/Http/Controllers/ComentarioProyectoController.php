<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Request, Response, Input, Auth, DB, App, Log, Queue, Lang;

use App\Proyecto, App\Comentario, App\ComentarioProyecto, App\Estado;

class ComentarioProyectoController extends Controller {


	/**
     * Instantiate a new ProyectoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if (Request::ajax()) {
			if(Input::has('codigo_proyecto')) {

				$project = Proyecto::find(Input::get('codigo_proyecto'));
				if(!$project instanceof Proyecto) {
		            App::abort(404);
				}
				return Response::json($project->getComments());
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
			$comentarioProyecto = new ComentarioProyecto;
			if ($comentarioProyecto->isValid($data)) {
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
					$comentarioProyecto->fill($data);
					$comentarioProyecto->codigo_comentario = $comentario->codigo_comentario;
					$comentarioProyecto->codigo_estado = Estado::getState('active');
		   			$comentarioProyecto->save();

		   			// Mail notification
					$mail = Queue::push('App\ComentarioProyecto@notification', ['codigo_proyecto' => $comentarioProyecto->codigo_proyecto, 'codigo_comentario' => $comentarioProyecto->codigo_comentario]);
					
		   			// Prepare response
					$response = ComentarioProyecto::buildComment(ComentarioProyecto::getComment($comentarioProyecto->codigo_proyecto, $comentarioProyecto->codigo_comentario));
					$response->success = true;

					// Commit Transaction
					DB::commit();
					return Response::json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}
			}
			return Response::json(array('success' => false, 'errors' => $comentarioProyecto->errors));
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
