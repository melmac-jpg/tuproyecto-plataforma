<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Request, View, Response, Auth, App;

use App\Curso, App\InscripcionCurso;

class CursoController extends Controller {

    /**
     * Instantiate a new CursoController instance.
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
