<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Request, View, Response, Auth, App;

use App\Contenido, App\TipoContenido, App\Estado;

class BlogController extends Controller {

    /**
     * Instantiate a new BlogController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index', 'show', 'showUrl', 'filterCategory']]);
        $this->middleware('intended', ['only' => ['index', 'show', 'showUrl', 'filterCategory']]);
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()){
			return Response::json(Contenido::getArticles());
		}
		return View::make('public/blog/main');
    }

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		$domain = 'tuproyecto.com';
		if (strpos(Request::getHost(), 'redemprendedoresbavaria') !== false) {
			$domain = 'redemprendedoresbavaria.net';
  		}
		return Redirect::away('http://red.'.$domain.'/authintegrate?codigo_usuario='.Auth::user()->codigo_usuario_mysql.'&action_integrate=crearcontenido');
	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store(Request $request)
	{
		// if($request->ajax()){
		//
        //     DB::beginTransaction();
		// 	try {
		//
		//
		// 		// Commit Transaction
		// 		DB::commit();
		// 		return response()->json(['success' => true, 'message' => '']);
		//
		// 	}catch(\Exception $e){
		// 		DB::rollback();
		// 		Log::error(sprintf('%s:%s', 'BlogController:store', $e->getMessage()));
		// 		return response()->json(['success' => false, 'errors' => trans('app.exception')]);
		// 	}
		// }
		// abort(404);
	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($url)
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
	* @param  String  $article
	* @return Response
	*/
	public function showUrl($category, $article)
	{
		$article = Contenido::getArticle($article);
		if(!$article instanceof Contenido || $article->codigo_estado != Estado::getState('active')) {
            App::abort(404);
		}

		if($article->url_tipo_contenido != $category) {
            App::abort(404);
		}

		if (Request::ajax()) {
			return Response::json(Contenido::buildArticle($article));
		}
		$data = [];
		$data['article'] = $article;

		return View::make('public/blog/main', $data);
	}

	/**
	 * Url the form for category.
	 *
	 * @return Response
	 */
    public function filterCategory($category)
	{
		$typeCategory = TipoContenido::getTypeContent($category);
		if(!$typeCategory instanceof TipoContenido) {
            App::abort(404);
		}
		return View::make('public/blog/main');
	}
}
