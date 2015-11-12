<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Request, Response, Redirect, View, Auth, Input, App, DB, Log, Lang, URL;

use TuProyecto;

use App\Producto, App\Proyecto, App\Estado, App\ProductoEmprendimiento;

class ProductoController extends Controller {

    /**
     * Instantiate a new ProductoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index','show','filterCategory', 'showCategoryProduct']]);
    }
	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()){
			return Response::json(Producto::getProducts());
		}
		return View::make('public/marketplace/main');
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
		 	$data = Input::all();

			$project = Proyecto::find(Input::get('codigo_proyecto'));
			if(!$project instanceof Proyecto) {
	            App::abort(404);
			}
			$product = new Producto;
			if ($product->isValid($data)) {

				// Validate unique url
				$seo_url = TuProyecto::seoUrl(Input::get('nombre_producto'));
				$objProject = Producto::getProductUrl($seo_url);
				if($objProject instanceof Producto) {
					// numero aleatorio
					$seo_url=sprintf("%s-%s", $seo_url, TuProyecto::randomUrl());
				}

				DB::beginTransaction();
	        	try {
					// Producto
					$product->fill($data);
					$product->codigo_estado = Estado::getState('active');
					$product->url_producto = $seo_url;
		   			$product->save();

		   			// Producto Emprendimiento
		   			$productEntrepreneur = new ProductoEmprendimiento();
					$productEntrepreneur->codigo_producto = $product->codigo_producto;
		   			$productEntrepreneur->codigo_proyecto = $project->codigo_proyecto;
					$productEntrepreneur->codigo_estado = Estado::getState('active');
		   			$productEntrepreneur->save();

		   			// Prepare response
					$response = Producto::buildProduct($product);
					$response->success = true;

					// Commit Transaction
					DB::commit();
					return Response::json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}
			}
			return Response::json(array('success' => false, 'errors' => $product->errors));
		}
    	App::abort(404);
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
			$product = Producto::getProductUrl($url);
			if(!$product instanceof Producto) {
	            App::abort(404);
			}
			return Response::json(Producto::buildProduct($product));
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
		if (Request::ajax()) {

			$product = Producto::find(Input::get('codigo_producto'));
			if(!$product instanceof Producto) {
	            App::abort(404);
			}
			
			$productEntrepreneur = ProductoEmprendimiento::getProject($product->codigo_producto);
			if(!$productEntrepreneur instanceof ProductoEmprendimiento) {
	            App::abort(404);
			}
			
			$project = Proyecto::find($productEntrepreneur->codigo_proyecto);
			if(!$project instanceof Proyecto) {
	            App::abort(404);
			}

			// Get all data
			$data = Input::all();
			if ($product->isValid($data)) {
				// Validate users update proyect
				if(in_array(Auth::user()->codigo_usuario, $project->getAllowedUsers())) {
					DB::beginTransaction();
		        	try {
			            $product->fill($data);
	            		$product->save();

					    // Prepare response
			   			$response = Producto::buildProduct($product);
						$response->success = true;

						// Commit Transaction
						DB::commit();
						return Response::json($response);
					}catch(\Exception $e){
					    DB::rollback();
						Log::error($e->getMessage());
						return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
					}
				}
				return Response::json(array('success' => false, 'errors' => $product->errors));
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
		if (Request::ajax()) {

			$product = Producto::find(Input::get('codigo_producto'));
			if(!$product instanceof Producto) {
				App::abort(404);
			}

			$productEntrepreneur = ProductoEmprendimiento::getProject($product->codigo_producto);

			if(!$productEntrepreneur instanceof ProductoEmprendimiento) {
				App::abort(404);
			}

			$project = Proyecto::find($productEntrepreneur->codigo_proyecto);
			if(!$project instanceof Proyecto) {
	            App::abort(404);
			}

			// Validate users update proyect
			if(in_array(Auth::user()->codigo_usuario, $project->getAllowedUsers())) {
				DB::beginTransaction();
				try {
					// Set removed state
					Producto::where('codigo_producto', '=', $product->codigo_producto)
						->update(array('codigo_estado' => Estado::getState('removed')));

					ProductoEmprendimiento::where('codigo_producto', '=', $product->codigo_producto)->where('codigo_proyecto', '=', $project->codigo_proyecto)
						->update(array('codigo_estado' => Estado::getState('removed')));

					DB::commit();
					return Response::json(array('success' => true));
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
	 * Url the form for category.
	 *
	 * @return Response
	 */
    public function filterCategory($type, $category)
	{
		$categoryProduct = CategoriaProducto::getCategoryProduct($category);
		if(!$categoryProduct instanceof CategoriaProducto) {
            App::abort(404);
		}
		return View::make('public/marketplace/main');
	}

	public function showCategoryProduct($type, $category, $product)
	{
		$dataProduct = Producto::getProductUrl($product, $category);
		if(!$dataProduct instanceof Producto) {
            App::abort(404);
		}
		return View::make('public/marketplace/main');
	}

}
