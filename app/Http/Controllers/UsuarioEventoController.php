<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use TuProyecto, Auth, Log, DB;

use App\UsuarioEvento, App\Estado, App\UsuarioInstitucion;

class UsuarioEventoController extends Controller
{

	/**
	 * Display a listing of the resource.
	 *
	 * @param  Request  $request
	 * @return Response
	 */
	public function index(Request $request)
	{
		//
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  Request  $request
	 * @return Response
	 */
	public function store(Request $request)
	{
		// return $request->all();
		if($request->ajax()){
			list($codigo_evento) = TuProyecto::decryptSrcParams($request->codigo_evento);
			if(!$codigo_evento || !is_numeric($codigo_evento)) {
				abort(403);
			}

			$userInstitution = UsuarioInstitucion::where('codigo_usuario', Auth::user()->codigo_usuario)->first();
			if(!$userInstitution instanceof UsuarioInstitucion){
				abort(404);
			}

			$userEvent = new UsuarioEvento;

			DB::beginTransaction();
			try {
				$userEvent->codigo_evento = $codigo_evento;
				$userEvent->codigo_estado = Estado::getState('active');
				$userEvent->codigo_usuario_institucion = $userInstitution->codigo_usuario_institucion;
				$userEvent->fecha_usuario_evento =  date('Y-m-d H:m:s');
				$userEvent->save();

				$response = $userEvent;
				$response->success = true;
				$response->message = '¡Te has registrado correctamente!';
				$response->register = true;

				DB::commit();
				return response()->json($response);
			}catch(\Exception $e){
				DB::rollback();
				Log::error(sprintf('%s:%s', 'UsuarioEventoController store', $e->getMessage()));
				return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
			}
		}
		abort(404);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  Request  $request
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy(Request $request, $id)
	{

	}
}
