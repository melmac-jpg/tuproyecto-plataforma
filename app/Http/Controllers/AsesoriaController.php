<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, Auth, Input, DB, Log, Lang;

use App\Asesoria, App\Estado, App\AsesoriaProyecto, App\Tag, App\TagAsesoria, App\AsesoriaInstitucion, App\RegistroSesion;

class AsesoriaController extends Controller {

    /**
     * Instantiate a new MentoriaController instance.
     */
    public function __construct()
    {
        $this->beforeFilter('csrf', ['except' => ['index', 'show', 'showUrl', 'create', 'patch']]);
        $this->beforeFilter('auth');
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()){
			return Response::json(Asesoria::getPostsMentoring());
		}
		return View::make('core/mentoring/main');
   	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		return View::make('core/mentoring/main');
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
			$asesoria = new Asesoria;
			if ($asesoria->isValid($data)) {
				DB::beginTransaction();
	        	try {
					// Asesoria
					$asesoria->fill($data);
					$asesoria->codigo_estado = Estado::getState('active');
		   			$asesoria->codigo_usuario = Auth::user()->codigo_usuario;
		   			$asesoria->fecha_asesoria = date('Y-m-d');
		   			$asesoria->hora_asesoria = date('H:i:s');
		   			$asesoria->save();

		   			$asesoria_proyecto = new AsesoriaProyecto;
		   			$asesoria_proyecto->codigo_proyecto = Input::get('codigo_proyecto');
		   			$asesoria_proyecto->codigo_asesoria = $asesoria->codigo_asesoria;
		   			$asesoria_proyecto->save();

		   			// Tags
		   			$tags_asesoria = Input::get('tags_asesoria');
		   			if($tags_asesoria) {
			   			Tag::setTags($tags_asesoria);
				   		foreach(explode(',', $tags_asesoria) as $item) {
				   			$tag = Tag::getTag($item);
							if(!$tag instanceof Tag) {
								throw new Exception('tag not found');
							}
							$tagasesoria = new TagAsesoria();
							$tagasesoria->codigo_asesoria = $asesoria->codigo_asesoria;
							$tagasesoria->codigo_tag = $tag->codigo_tag;
							$tagasesoria->codigo_estado = Estado::getState('active');
							$tagasesoria->save();
						}
					}

		   			$questionInstitution = new AsesoriaInstitucion;
		   			$questionInstitution->codigo_asesoria = $asesoria->codigo_asesoria;
		   			$questionInstitution->codigo_institucion = RegistroSesion::getInstitution();
					$questionInstitution->codigo_estado = Estado::getState('active');
		   			$questionInstitution->save();

					// Commit Transaction
					DB::commit();
					return Response::json(['success' => true, 'codigo_asesoria' => TuProyecto::encryptSrcParams([$asesoria->codigo_asesoria]), 'url_asesoria' => sprintf("%s-%s", 'pregunta', $asesoria->codigo_asesoria)]);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
				}
			}
			return Response::json(array('success' => false, 'errors' => $asesoria->errors));
		}
    	App::abort(404);
	}

	/**
	 * Display the resource from id.
	 *
	 * @param  String  $id
	 * @return Response
	 */
	public function show($id)
	{
		if (Request::ajax()) {

			// Decrypt url
			list($url, $codigo_asesoria) = explode('-', $id);
			if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
				App::abort(403);
			}

			$question = Asesoria::getMentoring($codigo_asesoria);
			if(!$question instanceof Asesoria) {
	            App::abort(404);
			}

			return Response::json(Asesoria::buildMentoring($question));
		}
		App::abort(404);
	}

	/**
	 * Display the resource from url.
	 *
	 * @param  String  $rol
	 * @param  String  $id
	 * @return Response
	 */
	public function showUrl($rol = null, $id)
	{
		// Decrypt url
		list($url, $codigo_asesoria) = explode('-', $id);
		if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
			App::abort(403);
		}

		$question = Asesoria::find($codigo_asesoria);
		if(!$question instanceof Asesoria) {
            App::abort(404);
		}

		return View::make('core/mentoring/main');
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
			list($codigo_asesoria) = TuProyecto::decryptSrcParams(Input::get('codigo_asesoria'));
			if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
				App::abort(403);
			}

			$asesoria = Asesoria::find($codigo_asesoria);
			if(!$asesoria instanceof Asesoria) {
	            App::abort(403);
			}

			if(in_array(Auth::user()->codigo_usuario, [$asesoria->codigo_usuario])) {
				DB::beginTransaction();
	        	try {
					if(Input::has('close')) {
						if(Input::get('close') === true) {
							$asesoria->codigo_estado = Estado::getState('closed');
						}
					}
				    $asesoria->save();

				    // Prepare response
		   			$response = Asesoria::buildMentoring(Asesoria::getMentoring($asesoria->codigo_asesoria));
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
}
