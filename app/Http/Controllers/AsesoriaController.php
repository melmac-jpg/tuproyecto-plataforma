<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, View, Response, Auth, Input, DB, Log, Lang, App;

use App\Asesoria, App\Estado, App\Tag, App\TagAsesoria, App\AsesoriaInstitucion, App\RegistroSesion, App\Usuario, App\Entidad;

class AsesoriaController extends Controller {

    /**
     * Instantiate a new MentoriaController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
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

			// Decrypt src-params
            list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('codigo_usuario'));
            if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
                abort(403);
            }

            // Decrypt src-params
            list($user_entity) = TuProyecto::decryptSrcParams(Input::get('codigo_entidad'));
            if(!$user_entity || !is_numeric($user_entity)) {
                abort(403);
            }

            $user = Usuario::find($codigo_usuario);
            if(!$user instanceof Usuario) {
                abort(404);
            }
            $entity = Entidad::where('codigo_usuario', '=', $user_entity)->first();
            if(!$entity instanceof Entidad) {
                App::abort(404);
            }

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
		   			$asesoria->seg_codigo_usuario = $user->codigo_usuario;
		   			$asesoria->codigo_entidad = $entity->codigo_entidad;
		   			$asesoria->save();

					// Tags
		   			$inputTags = explode(',', Input::get('tags_asesoria'));
					$tags = $asesoria->tags()->get();

					if(Input::has('tags_asesoria') && is_array($inputTags) && count($inputTags) > 0) {
				   		foreach($inputTags as $item) {							
							if(!$tags->contains('texto_tag', $item)){
		   			  			$tag = Tag::firstOrCreate(['texto_tag' => $item]);
								if(!$tag instanceof Tag) {
									throw new Exception('tag not found');
								}
								$asesoria->tags()->attach($tag);
							}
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

			// Type encrypt params
            switch (Input::has('type')) {
                case 'encrypt':
                    // Decrypt src-params
                    list($codigo_asesoria) = TuProyecto::decryptSrcParams($id);
                    if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
                        App::abort(403);
                    }
                    break;
                default:

                    // Decrypt url
					list($url, $codigo_asesoria) = explode('-', $id);
					if(!$codigo_asesoria || !is_numeric($codigo_asesoria)) {
						App::abort(403);
					}
                    break;
            }

			$advice = Asesoria::getMentoring($codigo_asesoria);
			if(!$advice instanceof Asesoria) {
	            App::abort(404);
			}

			return Response::json(Asesoria::buildAdvice($advice));
		}
		App::abort(404);
       return View::make('core/mentoring/main');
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
		if(!in_array(Auth::user()->codigo_usuario, $question->getAllowedUsers())) {
			App::abort(403);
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
		   			$response = Asesoria::buildAdvice(Asesoria::getMentoring($asesoria->codigo_asesoria));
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
