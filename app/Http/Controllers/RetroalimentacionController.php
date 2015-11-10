<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, Response, Auth, Input, DB, Log, Lang, Queue;

use App\Asesoria, App\Estado, App\Proyecto, App\Retroalimentacion, App\PuntoUsuario;

class RetroalimentacionController extends Controller {

    /**
     * Instantiate a new ForoController instance.
     */
    public function __construct()
    {
        $this->beforeFilter('csrf', ['except' => 'index']);
        $this->beforeFilter('auth');
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if (Request::ajax()) {
			if(Input::has('codigo_asesoria')) {
				// Decrypt src-params
				list($codigo_asesoria) = TuProyecto::decryptSrcParams(Input::get('codigo_asesoria'));
				if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
					App::abort(403);
				}

				list($codigo_proyecto) = TuProyecto::decryptSrcParams(Input::get('codigo_proyecto'));
				if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
					App::abort(403);
				}
				
				$asesoria = Asesoria::find($codigo_asesoria);
				if(!$asesoria instanceof Asesoria) {
		            App::abort(403);
				}

				$project = Proyecto::find($codigo_proyecto);
				if(!$project instanceof Proyecto) {
		            App::abort(403);
				}
				return Response::json($asesoria->getComments($project));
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
			$retroalimentacion = new Retroalimentacion;
			if ($retroalimentacion->isValid($data)) {
				// Decrypt src-params
				list($codigo_asesoria) = TuProyecto::decryptSrcParams(Input::get('codigo_asesoria'));
				if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
					App::abort(403);
				}

				$asesoria = Asesoria::find($codigo_asesoria);
				if(!$asesoria instanceof Asesoria) {
		            App::abort(403);
				}

				DB::beginTransaction();
	        	try {
					// Retroalimentacion
					$retroalimentacion->fill($data);
					$retroalimentacion->codigo_asesoria = $asesoria->codigo_asesoria;
					$retroalimentacion->codigo_estado = Estado::getState('active');
		   			$retroalimentacion->codigo_usuario = Auth::user()->codigo_usuario;
		   			$retroalimentacion->fecha_retroalimentacion = date('Y-m-d');
		   			$retroalimentacion->hora_retroalimentacion = date('H:i:s');
		   			$retroalimentacion->save();

		   			// Gamification
		   			PuntoUsuario::gamification('mentoria.comentario.participar', Estado::getState('active'), Auth::user()->codigo_usuario, $retroalimentacion->codigo_asesoria, $retroalimentacion->codigo_retroalimentacion);

		   			// Prepare response
		   			$response = Retroalimentacion::buildComment($retroalimentacion);
					$response->success = true;

					// Mail notification
					Queue::push('Retroalimentacion@notification', ['codigo_retroalimentacion' => $retroalimentacion->codigo_retroalimentacion]);

					// Commit Transaction
					DB::commit();
					return Response::json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
				}
			}
			return Response::json(array('success' => false, 'errors' => $retroalimentacion->errors));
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
