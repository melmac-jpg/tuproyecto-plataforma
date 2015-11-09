<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Request, View, Response, Auth;

use App\Curso, App\InscripcionCurso;

class CursoController extends Controller {

    /**
     * Instantiate a new ProyectoController instance.
     */
    public function __construct()
    {
        $this->beforeFilter('csrf', array('on' => ['post','put','patch']));
        $this->beforeFilter('auth', array('except' => ['index', 'showUrl']));
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()){
			return Response::json(Curso::getCourses());
		}
		return View::make('core/learn/main');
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
		if (Request::ajax()) {

			// Decrypt src-params
	        list($codigo_curso) = TuProyecto::decryptSrcParams($id);
	        if(!$codigo_curso || !is_numeric($codigo_curso)) {
	            App::abort(403);
	        }
			$registerCourse = InscripcionCurso::registrationCourse($codigo_curso,Auth::user()->codigo_usuario);
			if(!$registerCourse instanceof InscripcionCurso) {
				App::abort(404);
			}
			$course = Curso::find($registerCourse->codigo_curso);
			if(!$course instanceof Curso) {
				App::abort(404);
			}
			if(Auth::user()->codigo_usuario == $registerCourse->codigo_usuario) 
			{
				DB::beginTransaction();
				try {
					if(Input::has('inscripcion') && Input::get('inscripcion') == false){
						// Set removed state
						InscripcionCurso::where('codigo_usuario', '=', $registerCourse->codigo_usuario)->where('codigo_curso', '=', $course->codigo_curso)
							->update(array('codigo_estado' => Estado::getState('inactive')));
					}
					DB::commit();
					return Response::json(['success' => true, 'inscripcion' => false, 'contador_inscritos' => $course->contador_inscritos - 1]);
				}catch(\Exception $e){
					DB::rollback();
					Log::error($e->getMessage());
					return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
				}
			}
			App::abort(403);
		}
    	App::abort(404);
		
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
	* Display the resource from url.
	*
	* @param  String  $course
	* @return Response
	*/
	public function showUrl($course)
	{
		$course = Curso::getCourseUrl($course);
		if(!$course instanceof Curso) {
            App::abort(404);
		}
		if (Request::ajax()) {
			return Response::json(Curso::buildCourse($course));
		}
		return View::make('core/learn/main');
	}
}
