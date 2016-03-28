<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use Request, Response, Redirect, Auth, Input, App, DB, Log, Lang, URL;

use TuProyecto, SendEmail;

use App\GrupoProyecto, App\Proyecto, App\Usuario, App\Estado, App\RolProyecto;

class GrupoProyectoController extends Controller {

    /**
     * Instantiate a new GrupoProyectoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index', 'confirmar']]);
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()){
			return Response::json(GrupoProyecto::getUsersTeamProject());
		}
		App::abort(404);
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
			// Valid project
			$project = Proyecto::find(Input::get('codigo_proyecto'));
			if(!$project instanceof Proyecto) {
				App::abort(403);
			}

			$data = Input::all();
			$grupoproyecto = new GrupoProyecto;
			if ($grupoproyecto->isValid($data)) {
	        	try {

	        		$rol = RolProyecto::find(Input::get('codigo_rol_proyecto'));
					if(!$rol instanceof RolProyecto) {
						App::abort(403);
					}

	        		// Mail notification
				    $data = [];
				    $data['_subject'] = Lang::get('project.mail.group.project.subject', ['user' => Auth::user()->nombre_usuario, 'project' => $project->nombre_proyecto]);
				    $data['_template'] = 'emails.project.notificationgroup';

				    // Data Template
				    $data['nombre_proyecto'] = $project->nombre_proyecto;
				    $data['url_proyecto'] = URL::route('proyecto.proyecto', ['proyecto' => $project->url_proyecto], false);
				    $data['confirm'] = Lang::get('project.mail.group.project.confirm');
			        $data['invitation'] = Input::has('mensaje_invitacion') ? Input::get('mensaje_invitacion'): '';

				    $data['_url_user_action'] = URL::route('usuario.nickname', ['nickname' => Auth::user()->nickname_usuario], false);
				    $data['_name_user_action'] = Auth::user()->nombre_usuario;

				    $data['_to'] = Input::get('email');
				    $data['_institution'] = $project->usuario->codigo_institucion;

				    $data['rol'] = $rol->nombre_rol_proyecto;

					$user = Usuario::where('correo_electronico', '=', Input::get('email'))->first();
			        if(!$user instanceof Usuario) {
			        	$data['_url_confirm'] = URL::route('proyecto.equipo.confirmar',['m' => TuProyecto::encryptSrcParams([Input::get('email')]),'p' => TuProyecto::encryptSrcParams([$project->codigo_proyecto]),'n' => Input::get('nombre_usuario'),'a' => Input::get('primer_apellido_persona'), 'r' => Input::get('codigo_rol_proyecto')], false);
			        	$data['_to_name'] = Input::get('nombre_usuario').' '.Input::get('primer_apellido_persona') ;
			        }else{
			        	$data['_url_confirm'] = URL::route('proyecto.equipo.confirmar',['m' => TuProyecto::encryptSrcParams([Input::get('email')]),'p' => TuProyecto::encryptSrcParams([$project->codigo_proyecto]), 'r' => Input::get('codigo_rol_proyecto')], false);
			        	$data['_to_name'] = $user->nombre_usuario;
			        }

				   	SendEmail::notification($data);
					// Commit Transaction
					return Response::json(array('success' => true, 'requestPost' => true, 'message' => Lang::get('project.group.success', ['user' => $data['_to_name'], 'mail' => $data['_to']])));
				}catch(\Exception $e){
					Log::error($e->getMessage());
					return Response::json(array('success' => false, 'requestPost' => true, 'errors' => Lang::get('app.exception')));
				}
			}
			return Response::json(['success' => false, 'errors' => $grupoproyecto->errors]);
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
		if (Request::ajax()) {

			// Decrypt src-params
	        list($codigo_proyecto) = TuProyecto::decryptSrcParams(Input::get('codigo_proyecto'));
	        if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
	            App::abort(403);
	        }
			$groupProject = GrupoProyecto::removeUserGroup(Input::get('codigo_usuario'),$codigo_proyecto);
			if(!$groupProject instanceof GrupoProyecto) {
				App::abort(404);
			}
			$project = Proyecto::find($groupProject->codigo_proyecto);
			if(!$project instanceof Proyecto) {
				App::abort(404);
			}
			if(in_array(Auth::user()->codigo_usuario, $project->getAllowedUsers())) 
			{
				DB::beginTransaction();
				try {
					// Set removed state
					GrupoProyecto::where('codigo_usuario', '=', $groupProject->codigo_usuario)->where('codigo_proyecto', '=', $groupProject->codigo_proyecto)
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
	 * Confirm invitation to project team.
	 *
	 * @return Response
	 */
	public function confirmar()
	{
		try{
  			// Decrypt src-params
			list($correo_electronico) = TuProyecto::decryptSrcParams(Input::get('m'));
			if(!$correo_electronico || !is_string($correo_electronico)) {
				App::abort(403);
			}

			list($codigo_proyecto) = TuProyecto::decryptSrcParams(Input::get('p'));
			if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
				App::abort(403);
			}

			$project = Proyecto::find($codigo_proyecto);
	        if(!$project instanceof Proyecto) {
				App::abort(403);
			}

			$rol = RolProyecto::find(Input::get('r'));
			if(!$rol instanceof RolProyecto) {
				App::abort(403);
			}

			$user = Usuario::where('correo_electronico', '=', $correo_electronico)->first();
	        if(!$user instanceof Usuario) {
            	// Add guest user
            	$data = [];
            	$data['nombre_usuario'] = Input::get('n');
            	$data['primer_apellido_persona'] = Input::get('a');
            	$data['correo_electronico'] = $correo_electronico;
            	$user = Usuario::store($data);

	        	// Notification
            	Usuario::newGuestUser($user);
            }

			$member = GrupoProyecto::where('codigo_usuario', $user->codigo_usuario)->where('codigo_proyecto', $project->codigo_proyecto)->first();
			if($member instanceof GrupoProyecto) {
				if($member->codigo_estado != Estado::getState('active')) {
					GrupoProyecto::where('codigo_usuario', $user->codigo_usuario)->where('codigo_proyecto', $project->codigo_proyecto)
						->update(['codigo_estado' => Estado::getState('active')]);
				}
			}else{
				$member = new GrupoProyecto;
				$member->codigo_usuario = $user->codigo_usuario;
				$member->codigo_proyecto = $project->codigo_proyecto;
				$member->codigo_estado = Estado::getState('active');
				$member->codigo_rol_proyecto = $rol->codigo_rol_proyecto;
				$member->save();
			}

        	Auth::loginUsingId($member->codigo_usuario);
			return Redirect::route('proyecto.proyecto', $project->url_proyecto);

		}catch(\Exception $e){
    		Log::error($e->getMessage());
    		return Redirect::route('home');
		}
	}
}
