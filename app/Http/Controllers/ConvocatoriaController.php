<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, App, Auth;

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
	public function apply($nickname_usuario, $codigo_convocatoria, $codigo_fase, $url_entidad = null)
	{
		$user = Usuario::getUser($nickname_usuario);
		if(!$user instanceof Usuario) {
			abort(404);
		}

		// $dataPerson = Persona::where('codigo_usuario', $user->codigo_usuario)->first;
		
		// $person = Persona::find($dataPerson->codigo_persona);

		// if(!$person instanceof Persona) {
		// 	abort(404);
		// }


		// if(Auth::user()->codigo_usuario != $user->codigo_usuario) {
		// 	abort(403);
		// }

		list($codigo_convocatoria) = TuProyecto::decryptSrcParams($codigo_convocatoria);
        if(!$codigo_convocatoria || !is_numeric($codigo_convocatoria)) {
            abort(403);
        }
		$program = Convocatoria::find($codigo_convocatoria);
		if(!$program instanceof Convocatoria) {
			abort(404);
		}

		if($program->codigo_orientacion_convocatoria == OrientacionConvocatoria::getOrientation('entity')) {
			$entity = Entidad::getEntityUrl($url_entidad);
			if(!$entity instanceof Entidad) {
				abort(404);
			}
		}

		return view('core.middleware.programs', ['program' => $program]);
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
}
