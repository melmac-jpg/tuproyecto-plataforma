<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, App, Lang, Log, DB, Input, Auth;

use App\RegistroFase, App\Convocatoria, App\Estado, App\Fase, App\Modulo, App\Encuesta, App\ProyectoEncuesta, App\Proyecto, App\RequisitoFase, App\OrientacionConvocatoria;

class FaseProyectoController extends Controller {

    /**
     * Instantiate a new FaseGrupoController instance.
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
			$valid = RegistroFase::isValid(Input::all());
			if($valid->success) {
				$project = Proyecto::find(Input::get('codigo_proyecto'));
				if(!$project instanceof Proyecto) {
					App::abort(404);
				}

				// Decrypt src-params
				list($codigo_convocatoria) = TuProyecto::decryptSrcParams(Input::get('codigo_convocatoria'));
				if(!$codigo_convocatoria || !is_numeric($codigo_convocatoria)) {
					App::abort(403);
				}

				$call = Convocatoria::find($codigo_convocatoria);
				if(!$call instanceof Convocatoria) {
					App::abort(404);
				}

				// Fase register
				$fase = Fase::where('codigo_convocatoria', $call->codigo_convocatoria)
					->where('codigo_estado', Estado::getState('active'))->where('fase_registro', true)
					->whereRaw('CURRENT_DATE between fecha_inicio_fase and fecha_fin_fase')            
					->first();
				if(!$fase instanceof Fase) {
					App::abort(403);
				}
				
				if(Auth::user()->codigo_usuario === $project->codigo_usuario) {
					DB::beginTransaction();
		        	try {
					 	// Register
						$registro_fase = RegistroFase::where('codigo_proyecto', '=', Input::get('codigo_proyecto'))->where('codigo_fase','=',$fase->codigo_fase)->first();
						if($registro_fase instanceof RegistroFase) {
			      			if($registro_fase->codigo_estado == Estado::getState('inactive')) {
			      				DB::rollback();
								return Response::json(['success' => false, 'errors' => Lang::get('call.error.locked')]);	
			      			}
		      			    RegistroFase::where('codigo_proyecto', $registro_fase->codigo_proyecto)->where('codigo_fase', $registro_fase->codigo_fase)->update(['codigo_estado' => Estado::getState('active'), 'fecha_registro_fase' => date('Y-m-d'), 'hora_registro_fase' => date('H:i:s')]);
			      		}else{
			      			$registro_fase = new RegistroFase;
				            $registro_fase->codigo_fase = $fase->codigo_fase;
				            $registro_fase->codigo_proyecto = Input::get('codigo_proyecto');
				           	$registro_fase->codigo_usuario = Auth::user()->codigo_usuario;
			      			$registro_fase->fecha_registro_fase = date('Y-m-d');
				            $registro_fase->hora_registro_fase = date('H:i:s');
				  			$registro_fase->codigo_estado = Estado::getState('active');
				  			$registro_fase->save();
			      		}

			      		// Register requirements
						$requirements = RequisitoFase::where('codigo_fase', $fase->codigo_fase)->get();
						foreach ($requirements as $requirement) {
		                    switch ($requirement->codigo_modulo) { 
		                    	// Survey
                        		case Modulo::getModule('surveys'):
		                            $survey = Encuesta::find($requirement->codigo_registro_modulo);
		                            if($survey instanceof Encuesta) {
										$surveyproject = ProyectoEncuesta::where('codigo_proyecto', $project->codigo_proyecto)->where('codigo_encuesta', $survey->codigo_encuesta)->first();
										if($surveyproject instanceof ProyectoEncuesta){
											if( !in_array($surveyproject->codigo_estado, [Estado::getState('complete')]) ) {
						      			    	ProyectoEncuesta::where('codigo_encuesta', $survey->codigo_encuesta)->where('codigo_proyecto', $project->codigo_proyecto)->update(['codigo_estado' => Estado::getState('active'), 'fecha_proyecto_encuesta' => date('Y-m-d'), 'hora_proyecto_encuesta' => date('H:i:s')]);
								  			}
								  		}else{
							      			$surveyproject = new ProyectoEncuesta;
							      			$surveyproject->codigo_encuesta = $survey->codigo_encuesta;
						                    $surveyproject->codigo_proyecto = $project->codigo_proyecto;
								  			$surveyproject->fecha_proyecto_encuesta = date('Y-m-d');
								            $surveyproject->hora_proyecto_encuesta = date('H:i:s');
								  			$surveyproject->codigo_estado = Estado::getState('active');
								  			$surveyproject->save();
							      		}
							      	}
								break;
							}

						}
						
		      			// Prepare response
		  		    	$response = new \stdClass();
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
				App::abort(403);
			}
			return Response::json(array('success' => false, 'errors' => $valid->errors));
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

	/**
	 * Show the form for apply the specified phase program.
	 *
	 * @param  string encrypted  $codigo_proyecto
	 * @param  string encrypted  $codigo_convocatoria
	 * @param  string encrypted  $codigo_fase
	 * @return Response
	 */
	public function apply($codigo_convocatoria, $codigo_fase, $codigo_proyecto = null)
	{
		list($codigo_convocatoria) = TuProyecto::decryptSrcParams($codigo_convocatoria);
        if(!$codigo_convocatoria || !is_numeric($codigo_convocatoria)) {
            abort(403);
        }
		$program = Convocatoria::find($codigo_convocatoria);
		if(!$program instanceof Convocatoria) {
			abort(404);
		}

		if($program->codigo_orientacion_convocatoria == OrientacionConvocatoria::getOrientation('project')) {
			// Decrypt codigo_proyecto
	        list($codigo_proyecto) = TuProyecto::decryptSrcParams($codigo_proyecto);
	        if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
	            abort(403);
	        }
			$project = Proyecto::find($codigo_proyecto);
			if(!$project instanceof Proyecto) {
				abort(404);
			}
		}

		return view('core.middleware.programs', ['program' => $program]);
	}

	/**
	 * Display a groups.
	 *
	 * @return Response
	 */
	public function getProjects()
	{
		if (Request::ajax()) {
			return Response::json(RegistroFase::getProjects(Input::get('codigo_convocatoria')));
		}
		App::abort(404);
	}
}
