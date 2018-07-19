<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\TipoIdentificacion;

class TipoIdentificacionController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index(Request $request)
	{
		if($request->ajax()){
			return response()->json( TipoIdentificacion::identificationType( $request->all() ) );
		}
		abort(404);
	}
}
