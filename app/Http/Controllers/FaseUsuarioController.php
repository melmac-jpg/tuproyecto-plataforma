<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, App, Lang, Log, DB, Input, Auth, Validator;

use App\RegistroFaseUsuario, App\Estado, App\Fase, App\Convocatoria, App\Usuario, App\OrientacionConvocatoria;


class FaseUsuarioController extends Controller {

    /**
     * Instantiate a new FaseUsuarioController instance.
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
            if(Input::has('program')) {
                $program = Convocatoria::getCall(Input::get('program'));
                if(!$program instanceof Convocatoria) {
                    abort(404);
                }
                return Response::json(RegistroFaseUsuario::getParticipants($program));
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
			list($codigo_convocatoria) = TuProyecto::decryptSrcParams(Input::get('codigo_convocatoria'));
			if(!$codigo_convocatoria || !is_numeric($codigo_convocatoria)) {
				App::abort(403);
			}
			$call = Convocatoria::find($codigo_convocatoria);
			if(!$call instanceof Convocatoria) {
				App::abort(404);
			}

			switch ($call->codigo_orientacion_convocatoria) {
			    case OrientacionConvocatoria::getOrientation('entity'):
			    	
			    	if(Auth::user()->tipo_usuario == Usuario::typeUser('person')){
				    	$registrationPhase = new RegistroFaseUsuario;
						if (!$registrationPhase->isValid($data)) {
							return Response::json(['success' => false, 'errors' => $registrationPhase->errors]);
						}
						// Decrypt src-params
						list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('entity'));
						if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
							App::abort(403);
						}
						$userCall = Usuario::find($codigo_usuario);
						if(!$userCall instanceof Usuario) {
							App::abort(404);
						}
					}else{
						$userCall = Usuario::find(Auth::user()->codigo_usuario);
						if(!$userCall instanceof Usuario) {
							App::abort(404);
						}
					}	

		        break;

			    case OrientacionConvocatoria::getOrientation('user'):
		            
		            $userCall = Usuario::find(Auth::user()->codigo_usuario);
					if(!$userCall instanceof Usuario) {
						App::abort(404);
					}

		        break;
			}

			DB::beginTransaction();
        	try {

				// Phase register
				$fase = Fase::where('codigo_convocatoria', $call->codigo_convocatoria)
					->where('codigo_estado', Estado::getState('active'))->where('fase_registro', true)
					->whereRaw('CURRENT_DATE between fecha_inicio_fase and fecha_fin_fase')
					->first();
				if(!$fase instanceof Fase) {
					return Response::json(['success' => false, 'errors' => Lang::get('call.closed')]);
				}

				// Register
				$registro_fase = RegistroFaseUsuario::where('codigo_usuario', $userCall->codigo_usuario)->where('codigo_fase', $fase->codigo_fase)->first();
	      		if(!$registro_fase instanceof RegistroFaseUsuario) {  
	      			$registro_fase = new RegistroFaseUsuario;
		            $registro_fase->codigo_fase = $fase->codigo_fase;
		            $registro_fase->codigo_usuario = $userCall->codigo_usuario;
	      			$registro_fase->fecha_registro_fase_usuario = date('Y-m-d');
		            $registro_fase->hora_registro_fase_usuario = date('H:i:s');
		  			$registro_fase->codigo_estado = Estado::getState('active');
		  			$registro_fase->save();
	      		}else{
      			    RegistroFaseUsuario::where('codigo_usuario', $userCall->codigo_usuario)->where('codigo_fase', $registro_fase->codigo_fase)
      			   		->update(['codigo_estado' => Estado::getState('active'), 'fecha_registro_fase_usuario' => date('Y-m-d'), 'hora_registro_fase_usuario' => date('H:i:s')]);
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
