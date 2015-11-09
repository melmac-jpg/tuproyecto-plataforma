<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use DB, Request, View, Input, Response, Auth;

use TuProyecto;

use App\InscripcionCurso, App\Estado;

class InscripcionCursoController extends Controller {

    /**
     * Instantiate a new InscripcionCursoController instance.
     */
    public function __construct()
    {
        $this->beforeFilter('csrf', array('on' => ['post']));
        $this->beforeFilter('auth');
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		//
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
			// Decrypt src-params
	        list($codigo_curso) = TuProyecto::decryptSrcParams(Input::get('codigo_curso'));
	        if(!$codigo_curso || !is_numeric($codigo_curso)) {
	            App::abort(403);
	        }
			DB::beginTransaction();
        	try {
				// Inscripcion Curso
				$registrationCourse = InscripcionCurso::where('codigo_curso', '=', $codigo_curso)->where('codigo_usuario', '=', Auth::user()->codigo_usuario)->first();
        		if($registrationCourse instanceof InscripcionCurso){
        			InscripcionCurso::where('codigo_curso', '=', $codigo_curso)->where('codigo_usuario', '=', Auth::user()->codigo_usuario)
        				->update(array('codigo_estado' => Estado::getState('active')));
        		}else{
        			$inscripcioncurso = new InscripcionCurso;
					$inscripcioncurso->codigo_curso = $codigo_curso;
		   			$inscripcioncurso->codigo_usuario = Auth::user()->codigo_usuario;
					$inscripcioncurso->codigo_estado = Estado::getState('active');
		   			$inscripcioncurso->fecha_inscripcion_curso = date('Y-m-d');
		   			$inscripcioncurso->hora_inscripcion_curso = date('H:i:s');
		   			$inscripcioncurso->save();
        		}

				// Commit Transaction
				DB::commit();
				return Response::json(array('success' => true));
			}catch(\Exception $e){
			    DB::rollback();
				Log::error($e->getMessage());
				return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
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
