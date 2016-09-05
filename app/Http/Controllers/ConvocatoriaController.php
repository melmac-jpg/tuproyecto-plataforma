<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, App, Auth, Input;

use App\Convocatoria, App\OrientacionConvocatoria, App\Usuario, App\RegistroFaseUsuario, App\Estado;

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
	 * @param  string $program
	 * @param  string $step
	 * @return Response
	 */
	public function apply($program, $step)
	{
		$program = Convocatoria::getCall($program);
		if(!$program instanceof Convocatoria) {
        	abort(404);
		}

		switch ($step) {
			case 'formulario':
            	return redirect()->route( 'convocatoria.aplicar', ['convocatoria' => $program->url_convocatoria, 'step' => 'entidad'] );
			break;
		}

		return view('core.call.main');
	}


	/**
	 * Display the resource from url.
	 *
	 * @param  String  $call
	 * @return Response
	 */
	public function showUrl($program)
	{
		$program = Convocatoria::getCall($program);
		if(!$program instanceof Convocatoria) {
        	abort(404);
		}

		if (Request::ajax()) {
			return Response::json(Convocatoria::buildCall($program));
		}
		return View::make('core/call/main', ['call' => $program]);
	}

    /**
     * Display a valid apply program.
     *
     * @return \Illuminate\Http\Response
     */
    public function validApply()
    {
    	if(Request::ajax()) {
			// Decrypt src-params
			list($codigo_convocatoria) = TuProyecto::decryptSrcParams(Input::get('codigo_convocatoria'));
			if(!$codigo_convocatoria || !is_numeric($codigo_convocatoria)) {
				return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}
			// Valid program
			$program = Convocatoria::find($codigo_convocatoria);
			if(!$program instanceof Convocatoria) {
				return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}

			$user = null;
			switch ($program->codigo_orientacion_convocatoria) {
			    case OrientacionConvocatoria::getOrientation('entity'):
			    	if(Input::has('codigo_usuario')) {
						list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('codigo_usuario'));
						if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
							return response()->json(['success' => false, 'errors' => trans('app.exception')]);
						}
    					$user = Usuario::find($codigo_usuario);
			    	}
			    break;

			    case OrientacionConvocatoria::getOrientation('user'):
		            $user = Usuario::find(Auth::user()->codigo_usuario);
		        break;
			}

			// Valid user
			if(!$user instanceof Usuario) {
				return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}

			// Validate apply
			$query = RegistroFaseUsuario::query();
			$query->join('core.fase', 'registro_fase_usuario.codigo_fase', '=', 'fase.codigo_fase');
			$query->where('registro_fase_usuario.codigo_estado', Estado::getState('active'));
			$query->where('registro_fase_usuario.codigo_usuario', $user->codigo_usuario);
			$query->where('fase.codigo_convocatoria', $program->codigo_convocatoria);
			$stages = $query->get();
			if($stages->count() > 0) {
				return response()->json(['success' => true, 'applied' => true, 'nombre_usuario' => $user->nombre_usuario]);
			}
			return response()->json(['success' => true, 'applied' => false, 'url_nickname' => $user->nickname_usuario]);
    	}
    	abort(404);
    }
}
