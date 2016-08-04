<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, App, Auth, Input;

use App\Convocatoria, App\Fase, App\OrientacionConvocatoria, App\Entidad, App\Usuario;

class ConvocatoriaController extends Controller {

    /**
     * Instantiate a new ConvocatoriaController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index', 'showUrl']]);
        $this->middleware('intended', ['only' => ['index', 'showUrl']]);
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()){
			return Response::json(Convocatoria::getCalls());
		}
		return View::make('core/call/main');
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
		//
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
	 * @param  string $url_proyecto
	 * @param  string encrypted  $codigo_convocatoria
	 * @param  string $nickname_usuario
	 * @param  string encrypted  $codigo_fase
	 * @return Response
	 */
	public function apply($call, $step)
	{
		$call = Convocatoria::getCall($call);
		if(!$call instanceof Convocatoria) {
            App::abort(404);
		}

		return view('core.call.main');
	}


	/**
	 * Display the resource from url.
	 *
	 * @param  String  $call
	 * @return Response
	 */
	public function showUrl($call)
	{
		$call = Convocatoria::getCall($call);
		if(!$call instanceof Convocatoria) {
            App::abort(404);
		}

		if (Request::ajax()) {
			return Response::json(Convocatoria::buildCall($call));
		}
		return View::make('core/call/main', ['call' => $call]);
	}

    /**
     * Display a valid apply program.
     *
     * @return \Illuminate\Http\Response
     */
    public function validApply()
    {
    	// if(Request::ajax()) {

    		if(Input::has('codigo_usuario') && Input::has('codigo_convocatoria')) {
    			// Decrypt src-params
				list($codigo_convocatoria) = TuProyecto::decryptSrcParams(Input::get('codigo_convocatoria'));
				if(!$codigo_convocatoria || !is_numeric($codigo_convocatoria)) {
					App::abort(403);
				}
				$call = Convocatoria::find($codigo_convocatoria);
				if(!$call instanceof Convocatoria) {
					App::abort(404);
				}

				$usuario = Usuario::find(Input::get('codigo_usuario'));

				return response()->json(['success' => true, 'url_proyecto' => $usuario->nickname_usuario]);
    		}
			return response()->json(['success' => false, 'errors' => 'Hola mundo valid']);
    	// }
    	abort(404);
    }
}
