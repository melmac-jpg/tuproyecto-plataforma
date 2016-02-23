<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, App, Lang, Log, DB, Input, Auth;

use App\RegistroFaseUsuario, App\Estado, App\Fase, App\Convocatoria;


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
			DB::beginTransaction();
        	try {
				$fase = Fase::where('codigo_fase',30)->first();
				// Register
				$registro_fase = RegistroFaseUsuario::where('codigo_usuario', Auth::user()->codigo_usuario)->where('codigo_fase', $fase->codigo_fase)->first();
	      		if(!$registro_fase instanceof RegistroFaseUsuario){
	      			$registro_fase = new RegistroFaseUsuario;
		            $registro_fase->codigo_fase = $fase->codigo_fase;
		            $registro_fase->codigo_usuario = Auth::user()->codigo_usuario;
	      			$registro_fase->fecha_registro_fase_usuario = date('Y-m-d');
		            $registro_fase->hora_registro_fase_usuario = date('H:i:s');
		  			$registro_fase->codigo_estado = Estado::getState('active');
		  			$registro_fase->save();
	      		}else{
      			    RegistroFaseUsuario::where('codigo_usuario', Auth::user()->codigo_usuario)->where('codigo_fase', $registro_fase->codigo_fase)
      			   		->update(['codigo_estado' => Estado::getState('active'), 'fecha_registro_fase_usuario' => date('Y-m-d'), 'hora_registro_fase_usuario' => date('H:i:s')]);
	      		}

	  			// Survey
                // $survey = UsuarioEncuesta::where('codigo_usuario', Auth::user()->codigo_usuario)
                	// ->where('codigo_encuesta', 10)->where('codigo_estado', Estado::getState('active'))
					// ->first();

				// if(!$survey instanceof UsuarioEncuesta){
	      			// $survey = new UsuarioEncuesta;
	      			// $survey->codigo_encuesta = 10;
		            // $survey->codigo_usuario = Auth::user()->codigo_usuario;
		  			// $survey->fecha_usuario_encuesta = date('Y-m-d');
		            // $survey->hora_usuario_encuesta = date('H:i:s');
		  			// $survey->codigo_estado = Estado::getState('active');
		  			// $survey->save();
		  		// }else{
      			    // UsuarioEncuesta::where('codigo_encuesta', $survey->codigo_encuesta)->where('codigo_usuario', Auth::user()->codigo_usuario)
      			   		// ->update(['codigo_estado' => Estado::getState('active'), 'fecha_usuario_encuesta' => date('Y-m-d'), 'hora_usuario_encuesta' => date('H:i:s')]);
	      		// }

		  		// Prepare response
  		    	$response = new stdClass();
		        $response->success = true;
		        $response->usuario_redirect = Auth::user()->codigo_usuario_mysql;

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
