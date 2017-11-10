<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Request, View, Response, Auth, App, Input, DB, Log;

use App\Contenido, App\TipoContenido, App\Estado, App\ContenidoInstitucion, App\RegistroSesion;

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
		return View::make('public/blog/main');
	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
		if(Request::ajax()){
			$data = Input::all();
			$article = new Contenido;
			if ($article->isValid($data)) {
	            DB::beginTransaction();
				try {
					$article->fill($data);
					$article->codigo_institucion = RegistroSesion::getInstitution();
					$article->codigo_estado = Estado::getState('active');
					$article->codigo_usuario = Auth::user()->codigo_usuario;
					$article->fecha_contenido = date('Y-m-d');
					$article->hora_contenido = date('H:m:s');
					$article->url_contenido = slugtp(Input::get('nombre_contenido'), $article->getTable(), 'url_contenido');
					$article->save();

					$institutionArticle = new ContenidoInstitucion;
					$institutionArticle->codigo_institucion = RegistroSesion::getInstitution();
					$institutionArticle->codigo_estado = Estado::getState('active');
					$institutionArticle->codigo_contenido = $article->codigo_contenido;
					$institutionArticle->codigo_tipo_cont_institucion = Input::get('codigo_tipo_cont_institucion');
					$institutionArticle->save();

					// Commit Transaction
					DB::commit();
					return response()->json(['success' => true, 'message' => 'El artículo ha sido creado correctamente!!', 'codigo_contenido' => $article->codigo_contenido]);

				}catch(\Exception $e){
					DB::rollback();
					Log::error(sprintf('%s:%s', 'BlogController:store', $e->getMessage()));
					return response()->json(['success' => false, 'errors' => trans('app.exception')]);
				}
			}
			return Response::json(array('success' => false, 'errors' => $article->errors));
		}
		abort(404);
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
