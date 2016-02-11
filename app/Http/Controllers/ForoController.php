<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use DB, Request, View, Response, Input, Lang, Log, Auth, App, URL;

use App\Foro, App\Estado, App\TagForo, App\Tag, App\ForoInstitucion, App\RegistroSesion, App\PuntoUsuario, App\CategoriaForo;

class ForoController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if (Request::ajax()) {
			return Response::json(Foro::search());
		}
		$data = Foro::getGlobalData();
		return View::make('public/forum/main', $data);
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
			$foro = new Foro;
			if ($foro->isValid($data)) {
				// Validate unique url
				$seo_url = TuProyecto::seoUrl(Input::get('titulo_foro'));
				$objForo = Foro::getForum($seo_url);
				if($objForo instanceof Foro) {
					$forum_url = URL::route('foro.categoria.tema', array('category' => $objForo->categoria->url_categoria_foro, 'theme' => $objForo->url_foro));
					return Response::json(array('success' => false, 'errors' => Lang::get('forum.error.title', array('url' => $forum_url))));
				}

				DB::beginTransaction();
	        	try {
					// Foro
					$foro->fill($data);
					$foro->url_foro = $seo_url;
					$foro->codigo_estado = Estado::getState('active');
		   			$foro->codigo_usuario = Auth::user()->codigo_usuario;
		   			$foro->fecha_apertura_foro = date('Y-m-d');
		   			$foro->hora_apertura_foro = date('H:i:s');
		   			$foro->save();

	   				// Tags forum
		   			$inputTags = explode(',', Input::get('tags_foro'));
					$tags = $foro->tags()->get();
					// foreach ($tags as $tag) {
					// 	if(!in_array($tag->texto_tag, $inputTags)) {
					// 		$foro->tags()->detach($tag);
					// 	}
					// }

					if(Input::has('tags_foro') && is_array($inputTags) && count($inputTags) > 0) {
				   		foreach($inputTags as $item) {							
							if(!$tags->contains('texto_tag', $item)){
		   			  			$tag = Tag::firstOrCreate(['texto_tag' => $item]);
								if(!$tag instanceof Tag) {
									throw new Exception('tag not found');
								}
								$foro->tags()->attach($tag);
							}
					   	}
					}

		   // 			// Tags
		   // 			$tags_foro = Input::get('tags_foro');
		   // 			if($tags_foro) {
			  //  			Tag::setTags($tags_foro);
				 //   		foreach(explode(',', $tags_foro) as $item) {
				 //   			$tag = Tag::getTag($item);
					// 		if(!$tag instanceof Tag) {
					// 			throw new Exception('tag not found');
					// 		}
					// 		$tagforo = new TagForo();
					// 		$tagforo->codigo_foro = $foro->codigo_foro;
					// 		$tagforo->codigo_tag = $tag->codigo_tag;
					// 		$tagforo->codigo_estado = Estado::getState('active');
					// 		$tagforo->save();
					// 	}
					// }

		   			$forumInstitution = new ForoInstitucion;
		   			$forumInstitution->codigo_foro = $foro->codigo_foro;
		   			$forumInstitution->codigo_institucion = RegistroSesion::getInstitution();
					$forumInstitution->codigo_estado = Estado::getState('active');
		   			$forumInstitution->save();

		   			// Gamification
		   			PuntoUsuario::gamification('foro.gestion.crear', Estado::getState('active'), Auth::user()->codigo_usuario, $foro->codigo_foro);
					// Commit Transaction
					DB::commit();
					return Response::json(array('success' => true, 'codigo_foro' => $foro->codigo_foro));
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
				}
			}
			return Response::json(array('success' => false, 'errors' => $foro->errors));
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

	/**
	 * Display the resource from url.
	 *
	 * @param  String  $category
	 * @param  String  $forum
	 * @return Response
	 */
	public function showUrl($category, $forum)
	{
		$category = CategoriaForo::getCategory($category);
		if(!$category instanceof CategoriaForo) {
            App::abort(404);
		}

		$forum = Foro::getForum($forum);
		if(!$forum instanceof Foro) {
            App::abort(404);
		}

		// Private forum group
		if($forum->foro_grupo) {
			if(!in_array(Auth::user()->codigo_usuario, $forum->getAllowedUsers())) {
            	// App::abort(404);
			}
		}

		if (Request::ajax()) {
			return Response::json(Foro::buildForum($forum));
		}

		$data = Foro::getGlobalData();
		$data['forum'] = $forum;

		return View::make('public/forum/main', $data);
	}
}
