<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Request, View, Auth, App;

use App\Curso, App\CategoriaCurso, App\InscripcionCurso;

class AprendeController extends Controller {

	/**
     * Instantiate a new ProyectoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index', 'showUrl', 'filterCategory', 'showCategoryCourse']]);
        $this->middleware('intended', ['only' => ['index', 'showUrl', 'filterCategory', 'showCategoryCourse']]);
        $this->middleware('subscription', ['only' => ['showContentCourse']]);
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
		return view('core/learn/main');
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
	public function show($url)
	{
		if (Request::ajax()) {
			$course = Curso::getCourseUrl($url);

			if(!$course instanceof Curso) {
	            App::abort(404);
			}
			return Response::json(Curso::buildCourse($course));
		}
		App::abort(404);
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
	public function filterCategory($type, $category)
	{
		$category = CategoriaCurso::getCategory($category);
		if(!$category instanceof CategoriaCurso) {
            App::abort(404);
		}
		return view('core/learn/main');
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

		return view('core/learn/main');
	}

	public function showCategoryCourse($type, $category, $course)
	{
		$course = Curso::getCourseUrl($course, $category);
		if(!$course instanceof Curso) {
            App::abort(404);
		}

		$course= Curso::buildCourse($course);

		return view('core/learn/main', compact('course'));
	}

	public function showContentCourse($type, $category, $course)
	{  
		$dataCourse = Curso::getCourseUrl($course, $category);
		if(!$dataCourse instanceof Curso) {
            App::abort(404);
		}

		$registrationCourse = InscripcionCurso::registrationCourse($dataCourse->codigo_curso, Auth::user()->codigo_usuario );
		if(!$registrationCourse instanceof InscripcionCurso) {
			return redirect()->route('aprende.categoria.curso', ['type' => $type, 'category' => $category, 'course' => $course]);
		}

		$data['course'] = Curso::buildCourse($dataCourse);

		return view('core/learn/main', $data);
	}

	public function showCourseThemeClass($type,$category,$course, $theme, $class)
	{
		$dataCourse = Curso::getCourseUrl($course, $category, $theme, $class);
		if(!$dataCourse instanceof Curso) {
            App::abort(404);
		}
		$registrationCourse = InscripcionCurso::registrationCourse($dataCourse->codigo_curso, Auth::user()->codigo_usuario );
		if(!$registrationCourse instanceof InscripcionCurso) {
			return redirect()->route('aprende.categoria.curso', ['type' => $type, 'category' => $category, 'course' => $course]);
		}
		return view('core/learn/main');
    }
    
    public function showCourseThemeSurvey($type,$category,$course, $survey)
	{
           
		return view('core/survey/main');
	}
}
