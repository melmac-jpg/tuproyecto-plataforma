<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Request, Response, Auth, Input, App, DB, Log, Lang;

use TuProyecto;

use App\Adjunto, App\AdjuntoProyecto, App\TipoAdjunto, App\Proyecto, App\Estado, App\RegistroSesion;

class AdjuntoProyectoController extends Controller {

	/**
     * Instantiate a new AdjuntoProyectoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index']]);
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if (Request::ajax()) {
			return Response::json(AdjuntoProyecto::getAttachedProject());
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
			list($codigo_proyecto) = TuProyecto::decryptSrcParams(Input::get('codigo_proyecto'));
			if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
				App::abort(403);
			}
			$project = Proyecto::find($codigo_proyecto);
			if(!$project instanceof Proyecto) {
	            App::abort(404);
			}

			$attachedProject = new AdjuntoProyecto;
			if ($attachedProject->isValid($data)) {
				DB::beginTransaction();
	        	try {
	        		if (Request::hasFile('file'))
					{
						$file = Input::file('file');
						$result = Adjunto::upload($file->getRealPath(), $file->getClientOriginalName(), 'document');
						if(is_object($result) && $result->success === true) {
				   			// Adjunto
				   			$attached = new Adjunto();
							$attached->codigo_tipo_adjunto = TipoAdjunto::getTypeAttached('document');
				   			$attached->direccion_adjunto = $result->file_path;
							$attached->nombre_adjunto = $file->getClientOriginalName();
				   			$attached->save();

							// Adjunto Proyecto
							$attachedProject->fill($data);
							$attachedProject->codigo_adjunto = $attached->codigo_adjunto;
							$attachedProject->codigo_proyecto = $project->codigo_proyecto;
							$attachedProject->codigo_institucion = RegistroSesion::getInstitution();
							$attachedProject->codigo_estado = Estado::getState('active');
							$attachedProject->codigo_privacidad_contenido = Input::get('codigo_privacidad_contenido');
				   			$attachedProject->save();

				   			// Prepare response
							$response = AdjuntoProyecto::buildAttached(AdjuntoProyecto::getDataAttached($attachedProject->codigo_adjunto, $attachedProject->codigo_proyecto));
							$response->success = true;
		
							// Commit Transaction
							DB::commit();
							return Response::json($response);
						}
					}
				    DB::rollback();
					return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}
			}
			return Response::json(array('success' => false, 'errors' => $attachedProject->errors));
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
		if (Request::ajax()) {
			DB::beginTransaction();
			try {
				// Decrypt src-params
				list($codigo_proyecto) = TuProyecto::decryptSrcParams(Input::get('codigo_proyecto'));
				if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
					App::abort(403);
				}

				$project = Proyecto::find($codigo_proyecto);
				if(!$project instanceof Proyecto) {
		            App::abort(404);
				}
				
				// Validate users update proyect
				if(in_array(Auth::user()->codigo_usuario, $project->getAllowedUsers())) {
					// Decrypt src-params
					list($codigo_adjunto) = TuProyecto::decryptSrcParams($id);
					if(!$codigo_adjunto || !is_numeric($codigo_adjunto)) {
						App::abort(403);
					}

					$attachedProject = AdjuntoProyecto::getDataAttached($codigo_adjunto, $project->codigo_proyecto);
					if(!$attachedProject instanceof AdjuntoProyecto) {
						App::abort(404);
					}

					// Set removed state
					AdjuntoProyecto::where('codigo_adjunto', '=', $attachedProject->codigo_adjunto)->where('codigo_proyecto', '=', $attachedProject->codigo_proyecto)
						->update(['codigo_estado' => Estado::getState('removed')]);

					DB::commit();
					return Response::json(array('success' => true));
				}
				DB::rollback();
				App::abort(403);
			}catch(\Exception $e){
				DB::rollback();
				Log::error($e->getMessage());
				return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
			}
		}
    	App::abort(404);
	}


}
