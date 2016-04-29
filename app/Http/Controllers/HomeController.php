<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Request, Redirect, View, Input, Response, Session, URL;

use TuProyecto;

use App\TerminosCondiciones, App\RegistroSesion, App\Institucion;

class HomeController extends Controller {

	/*
	|--------------------------------------------------------------------------
	| Default Home Controller
	|--------------------------------------------------------------------------
	|
	| You may wish to use controllers instead of, or in addition to, Closure
	| based routes. That's great! Here is an example controller method to
	| get you started. To route to this controller, just add the route:
	|
	*/

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		// $institution = Institucion::find(RegistroSesion::getInstitution());
		// if($institution instanceof Institucion) {
		// 	// Compile style institution
		// 	Institucion::compileStyleLanding($institution);

	 //   		// Data prepare
	 //   		RegistroSesion::dataPrepare($institution);

		// 	$data = Institucion::getLandingData($institution);
		// 	return View::make('public.landing.landing', $data);
		// }
		// App::abort(404);

		// Session::put('url.intended', URL::to('/').'/'.RegistroSesion::getInstitutionHome());
		// dd(Session::all());
		return Redirect::route('muro.index');

		// dd('Hola mundo /');
	}

	public function breadcrumb()
	{
		if (Request::ajax()) {
			$path = Input::has('path') ? Input::get('path'): null;
			return Response::json(array('breadcrumbs' => TuProyecto::breadcrumb($path)));
		}
	}

	public function terminos()
	{	
		$data = [];
		$data['terminos'] = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('terms'));
		return View::make('public/terms', $data);
	}

	public function privacidad()
	{
		$data = [];
		$data['terminos'] = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('privacy'));
		return View::make('public/terms', $data);
	}

	public function politicaventas()
	{
		$data = [];
		$data['terminos'] = TerminosCondiciones::termsAndConditions(TerminosCondiciones::getTypeTerms('sales'));
		return View::make('public/terms', $data);
	}
}
