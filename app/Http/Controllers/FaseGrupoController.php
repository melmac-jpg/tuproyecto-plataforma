<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use Request, View, Response, App, Lang, Log, DB, Input, Auth;

class FaseGrupoController extends Controller { 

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
			$valid = RegistroFaseGrupo::isValid(Input::all());
			if($valid->success) {
				
				$grupo = Grupo::find(Input::get('codigo_grupo'));
				if(!$grupo instanceof Grupo) {
					App::abort(404);
				}
				if(Auth::user()->codigo_usuario === $grupo->codigo_usuario) {
					DB::beginTransaction();
		        	try {
						$fase = Fase::where('codigo_fase',4)->first();
						// Register
						$registro_fase = RegistroFaseGrupo::where('codigo_grupo', '=', Input::get('codigo_grupo'))->where('codigo_fase','=',$fase->codigo_fase)
							->where('codigo_estado', Estado::getState('active'))->first();

			      		if(!$registro_fase instanceof RegistroFaseGrupo){
			      			$registro_fase = new RegistroFaseGrupo;
				            $registro_fase->codigo_fase = $fase->codigo_fase;
				            $registro_fase->codigo_grupo = Input::get('codigo_grupo');
			      			$registro_fase->fecha_registro_fase_grupo = date('Y-m-d');
				            $registro_fase->hora_registro_fase_grupo = date('H:i:s');
				  			$registro_fase->codigo_estado = Estado::getState('active');
				  			$registro_fase->save();
			      		}else{
		      			    RegistroFaseGrupo::where('codigo_grupo', $registro_fase->codigo_grupo)->where('codigo_fase', $registro_fase->codigo_fase)
		      			   		->update(['codigo_estado' => Estado::getState('active'), 'fecha_registro_fase_grupo' => date('Y-m-d'), 'hora_registro_fase_grupo' => date('H:i:s')]);
			      		}

			  			// Survey
		                $survey = GrupoEncuesta::where('codigo_grupo', '=', Input::get('codigo_grupo'))
		                	->where('codigo_encuesta','=', 11)->where('codigo_estado', Estado::getState('active'))
							->first();

						if(!$survey instanceof GrupoEncuesta){
			      			$survey = new GrupoEncuesta;
			      			$survey->codigo_encuesta = 11;
		                    $survey->codigo_grupo = Input::get('codigo_grupo');
				  			$survey->fecha_grupo_encuesta = date('Y-m-d');
				            $survey->hora_grupo_encuesta = date('H:i:s');
				  			$survey->codigo_estado = Estado::getState('active');
				  			$survey->save();
				  		}else{
		      			    GrupoEncuesta::where('codigo_encuesta', $survey->codigo_encuesta)->where('codigo_grupo', $survey->codigo_grupo)
		      			   		->update(['codigo_estado' => Estado::getState('active'), 'fecha_grupo_encuesta' => date('Y-m-d'), 'hora_grupo_encuesta' => date('H:i:s')]);
			      		}

				  		// Prepare response
		  		    	$response = new stdClass();
				        $response->success = true;
				        $response->redirect = 'http://red.'.Institucion::getDomainIntegrateHost().'/redirectintegrate?codigo_usuario='.Auth::user()->codigo_usuario.'&action_integrate=11/'.Auth::user()->codigo_usuario.'/0/'.$registro_fase->codigo_grupo.'/showSurvey';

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
	 * Display a groups.
	 *
	 * @return Response
	 */
	public function getTeams()
	{
		if (Request::ajax()) {
			return Response::json(RegistroFaseGrupo::getTeams(Input::get('codigo_convocatoria')));
		}
		App::abort(404);
	}
}
