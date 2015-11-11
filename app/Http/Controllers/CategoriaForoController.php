<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, App;

use App\Foro, App\CategoriaForo;

class CategoriaForoController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if (Request::ajax()) {			
			return Response::json(Foro::getLastPost());
		}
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
		$category = CategoriaForo::find($id);
		if(!$category instanceof CategoriaForo) {
            App::abort(404);
		}

		if (Request::ajax()) {
			return Response::json(Foro::getPost($category, Foro::$perCategory));
		}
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
	 * @param  String  $category
	 * @return Response
	 */
	public function showUrl($category)
	{
		$category = CategoriaForo::getCategory($category);
		if(!$category instanceof CategoriaForo) {
            App::abort(404);
		}

		if (Request::ajax()) {
			return Response::json(Foro::getPost($category));
		}

		$data = Foro::getGlobalData();
		return View::make('public/forum/main', $data);
	}

}
