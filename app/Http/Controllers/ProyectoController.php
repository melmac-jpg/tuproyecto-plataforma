<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Request, Response, View, Auth, Input, App, DB, Log, Lang, URL;

use TuProyecto, SendEmail;

use App\Proyecto, App\ModeloNegocio, App\Estado, App\ProyectoInstitucion, App\RegistroSesion, App\PrivacidadContenido, App\ClaseEmprendimiento, App\GrupoProyecto, App\Tag, App\TagProyecto;

class ProyectoController extends Controller {

    /**
     * Instantiate a new ProyectoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index','showUrl','showFilterUrl']]);
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()){
			return Response::json(Proyecto::getProjects());
		}
		return View::make('core/project/main');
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
			$proyecto = new Proyecto;
			if ($proyecto->isValid($data)) {

		   		// Validate unique url
				$seo_url = TuProyecto::seoUrl(Input::get('nombre_proyecto'));
				$objProject = Proyecto::getProjectUrl($seo_url);
				if($objProject instanceof Proyecto) {
					$project_url = URL::route('proyecto.proyecto', array('project' => $objProject->url_proyecto));
					return Response::json(array('success' => false, 'errors' => Lang::get('project.error.title', array('url' => $project_url))));
				}

				DB::beginTransaction();
	        	try {
					// Proyecto
					$proyecto->fill($data);
					$proyecto->codigo_estado = Estado::getState('active');
		   			$proyecto->codigo_usuario = Auth::user()->codigo_usuario;
		   			$proyecto->fecha_creacion_proyecto = date('Y-m-d');
		   			$proyecto->hora_creacion_proyecto = date('H:i:s');
		   			$proyecto->url_proyecto = $seo_url;
		   			if(Input::has('entidad_apoyo_emprendimiento')) {
		   				$proyecto->entidad_apoyo_emprendimiento = true;
		   			}
		   			$proyecto->save();

		   			//Project Institution
		   			$projectInstitution = new ProyectoInstitucion;
		            $projectInstitution->codigo_proyecto = $proyecto->codigo_proyecto;
		            $projectInstitution->codigo_institucion = RegistroSesion::getInstitution();
					$projectInstitution->codigo_privacidad_contenido = PrivacidadContenido::getPrivacy('public');
					$projectInstitution->codigo_estado = Estado::getState('active');

					// Mail notification
				    $data = [];

		   			switch ($proyecto->codigo_clase_emprendimiento) {
					    case ClaseEmprendimiento::getClass('idea'):
					    	$data['_subject'] = Lang::get('project.mail.create.idea.subject');
					    	$data['_template'] = 'emails.project.createidea';
					        break;

					    case ClaseEmprendimiento::getClass('entrepreneurship'):
				            $projectInstitution->codigo_etapa_proyecto = Input::get('codigo_etapa_proyecto');
				   			//Group Project
				   			$projectGroup = new GrupoProyecto;
				            $projectGroup->codigo_usuario =  Auth::user()->codigo_usuario;
				            $projectGroup->codigo_proyecto = $proyecto->codigo_proyecto;
				            $projectGroup->codigo_estado = Estado::getState('active');
				         	$projectGroup->save();

					    	$data['_subject'] = Lang::get('project.mail.create.subject');
					    	$data['_template'] = 'emails.project.create';

					        break;

					    case ClaseEmprendimiento::getClass('group'):
					    	$data['_subject'] = Lang::get('project.mail.create.group.subject');
					    	$data['_template'] = 'emails.project.creategroup';
					        break;

					    case ClaseEmprendimiento::getClass('company'):
							$projectInstitution->codigo_etapa_proyecto = Input::get('codigo_etapa_proyecto');
							$data['_subject'] = Lang::get('project.mail.create.company.subject');
							$data['_template'] = 'emails.project.createcompany';
							
					        break;
					}

					$projectInstitution->save();

		   			// Prepare response
		   			$response = Proyecto::buildProject($proyecto);
					$response->success = true;

					// Data Template
				    $data['nombre_proyecto'] = $proyecto->nombre_proyecto;
				    $data['url_proyecto'] = URL::route('proyecto.proyecto', array('proyecto' => $proyecto->url_proyecto), false);

				    $data['_url_user_action'] = URL::route('usuario.nickname', array('nickname' => $proyecto ->usuario->nickname_usuario), false);
				    $data['_name_user_action'] = $proyecto->usuario->nombre_usuario;

				    $data['_to'] = $proyecto->usuario->correo_electronico;
				    $data['_to_name'] = $proyecto->usuario->getName();
				    $data['_institution'] = $proyecto->usuario->codigo_institucion;

				    SendEmail::notification($data);

					// Commit Transaction
					DB::commit();
					return Response::json($response);

				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
				}
			}
			return Response::json(array('success' => false, 'errors' => $proyecto->errors));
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
			$question = Proyecto::getProjectUrl($url);

			if(!$question instanceof Proyecto) {
	            App::abort(404);
			}
			return Response::json(Proyecto::buildProject($question));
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
		if(Request::ajax()) {
			$project = Proyecto::getProjectUrl($id);
			if(!$project instanceof Proyecto) {
	            App::abort(404);
			}

			// Validate users update proyect
			if(in_array(Auth::user()->codigo_usuario, $project->getAllowedUsers())) {
				$data = Input::all();
				// Valid minimal data project
				if ($project->isValid($data)){
					// Valid update
					if ($project->isValidUpdate($data)){
						
						DB::beginTransaction();
			        	try{
			        		$project->fill($data);

							if(Input::has('url_edit_proyecto') && Input::get('url_edit_proyecto') != $project->url_proyecto){
						   		// Validate unique url
								$objProject = Proyecto::getProjectUrl(Input::get('url_edit_proyecto'));
								if($objProject instanceof Proyecto) {
									$project_url = URL::route('proyecto.proyecto', array('project' => $objProject->url_proyecto));
									DB::rollback();
									return Response::json(array('success' => false, 'errors' => Lang::get('project.error.title', array('url' => $project_url))));
								}
								$project->url_proyecto = Input::get('url_edit_proyecto');
							}
							if (Input::has('nombre_proyecto')) {
								$project->nombre_proyecto = Input::get('nombre_proyecto');
							}

							//Project Institution
				   			$projectInstitution = ProyectoInstitucion::where('codigo_proyecto',$project ->codigo_proyecto)->where('codigo_estado', Estado::getState('active'))->first();
				   			if($projectInstitution instanceof ProyectoInstitucion) {

				   				$data = [];
				   				if(Input::has('codigo_categoria_proyecto') && Input::get('codigo_categoria_proyecto')!=0){
				   					$data['codigo_categoria_proyecto'] = Input::get('codigo_categoria_proyecto');
								}
								if(Input::has('codigo_privacidad_contenido') && Input::get('codigo_privacidad_contenido')!=0 ){
									$data['codigo_privacidad_contenido'] = Input::get('codigo_privacidad_contenido');
								}
								if(Input::has('codigo_etapa_proyecto') && Input::get('codigo_etapa_proyecto')!=0){
									$data['codigo_etapa_proyecto'] = Input::get('codigo_etapa_proyecto');
								}

					         	// Set data
					         	if(is_array($data) && count($data)) { 
									ProyectoInstitucion::where('codigo_proyecto', '=', $project->codigo_proyecto)->where('codigo_estado', '=', Estado::getState('active'))
									->update($data);				            
								}
							}
							
							$project->save();
							
							// Tags project
				   			$inputTags = explode(',', Input::get('tags_proyecto'));
							$tags = $project->tags()->get();
							foreach ($tags as $tag) {
								if(!in_array($tag->texto_tag, $inputTags)) {
									$project->tags()->detach($tag);
								}
							}

							if(Input::has('tags_proyecto') && is_array($inputTags) && count($inputTags) > 0) {
						   		foreach($inputTags as $item) {							
									if(!$tags->contains('texto_tag', $item)){
				   			  			$tag = Tag::firstOrCreate(['texto_tag' => $item]);
										if(!$tag instanceof Tag) {
											throw new Exception('tag not found');
										}
										$project->tags()->attach($tag);
									}
							   	}
							}

							// Prepare response
							$response = Proyecto::buildProject(Proyecto::getProjectUrl($project->url_proyecto));
							$response->success = true;

							DB::commit();
							return Response::json($response);

						}catch(\Exception $e){
						    DB::rollback();
							Log::error($e->getMessage());
							return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
						}
					}
					return Response::json(array('success' => false, 'errors' => $project->errors));
				}
				return Response::json(array('success' => false, 'errors' => $project->errors));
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
			$project = Proyecto::find($id);
			if(!$project instanceof Proyecto) {
	            App::abort(404);
			}

			$projectInstitution = ProyectoInstitucion::getProjectInstitution($project->codigo_proyecto, RegistroSesion::getInstitution());

			if(!$projectInstitution instanceof ProyectoInstitucion) {
				App::abort(404);
			}

			// Validate users update proyect
			if(in_array(Auth::user()->codigo_usuario, $project->getAllowedUsers())) {
				DB::beginTransaction();
				try {
					// Set removed state
					$project->codigo_estado = Estado::getState('removed');
					$project->save();

					ProyectoInstitucion::where('codigo_proyecto', '=', $projectInstitution->codigo_proyecto)->where('codigo_institucion', '=', $projectInstitution->codigo_institucion)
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
	* Display the resource from url.
	*
	* @param  String  $category
	* @param  String  $project
	* @return Response
	*/
	public function showUrl($project)
	{
		$project = Proyecto::getProjectUrl($project);
		if(!$project instanceof Proyecto) {
            App::abort(404);
		}

		if (Request::ajax()) {
			return Response::json(Proyecto::buildProject($project));
		}
		$data = [];
		$data['project'] = $project;
		return View::make('core/project/main', $data);	
	}

	public function showFilterUrl($filter, $url)
	{
		return $this->showUrl($url);
	}
}
