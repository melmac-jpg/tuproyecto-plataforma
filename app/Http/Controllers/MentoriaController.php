<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use DB, Request, View, Response, Input, Queue, Lang, Log, Auth, App;

use App\Mentoria, App\Estado, App\Evento, App\RegistroSesion, App\MentoriaInstitucion, App\Usuario;

class MentoriaController extends Controller {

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
			return Response::json(Mentoria::getMentorings());
		}

		return View::make('core/mentoring/main');
   	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create($id)
	{
		// Decrypt src-params
		list($codigo_usuario) = TuProyecto::decryptSrcParams($id);
		if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
			App::abort(403);
 		}
 		$user = Usuario::select('usuario.*', 'persona.*')
 		->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario')
 		->where('usuario.codigo_usuario', '=', $codigo_usuario)
 		->first();
		
		if(!$user instanceof Usuario) {
            App::abort(404);
		}

		if (Request::ajax()) {
			return Response::json( Usuario::buildUser($user) );
		}

		return View::make('core/mentoring/main');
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
	 * Display the specified resource from id.
	 *
	 * @param  int  $id
	 * @param  string  $rol
	 * @return Response
	 */
	public function show($id)
	{
		if (Request::ajax()) {

			// Decrypt url
			list($url, $codigo_mentoria) = explode('-', $id);
			if(!$codigo_mentoria || !is_numeric($codigo_mentoria)) {
				App::abort(403);
			}

			$mentoring = Mentoria::getMentoring($codigo_mentoria);
			if(!$mentoring instanceof Mentoria) {
	            App::abort(404);
			}

			return Response::json(Mentoria::buildMentoring($mentoring));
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
		list($url, $codigo_mentoria) = explode('-', $id);
		if(!$codigo_mentoria || !is_numeric($codigo_mentoria)) {
			App::abort(403);
		}

		$mentoring = Mentoria::find($codigo_mentoria);
		if(!$mentoring instanceof Mentoria) {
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
			// Decrypt url
			list($url, $codigo_mentoria) = explode('-', $id);
			if(!$codigo_mentoria || !is_numeric($codigo_mentoria)) {
				App::abort(403);
			}

			$mentoring = Mentoria::find($codigo_mentoria);
			if(!$mentoring instanceof Mentoria) {
				App::abort(404);
			}

			$event = Evento::find($mentoring->codigo_evento);
			if(!$event instanceof Evento) {
				App::abort(404);
			}

			$message = '';
			DB::beginTransaction();
			try {
				switch (Input::get('action')) {
					case 'confirm-mentoring':
						$eventMentoring = Mentoria::getMentoringEvent($event->codigo_evento);
						if($eventMentoring instanceof Mentoria) {
							$event->codigo_estado = Estado::getState('confirmed');
							$event->save();
							// Mail notification Confirm
							Queue::push('App\Mentoria@notificationConfirm', ['codigo_mentoria' => $mentoring->codigo_mentoria, 'codigo_evento' => $event->codigo_evento]);
							$message = Lang::get('mentoring.notification.schedule.confirm');
						}
						break;
					default:
					//
				}
				// Commit Transaction
				DB::commit();
				return Response::json(['success' => true, 'message' => $message, 'estado_evento' => $event->codigo_estado]);
			}catch(\Exception $e){
			    DB::rollback();
				Log::error($e->getMessage());
				return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
			}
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
			// Decrypt url
			list($url, $codigo_mentoria) = explode('-', $id);
			if(!$codigo_mentoria || !is_numeric($codigo_mentoria)) {
				App::abort(403);
			}

			$mentoring = Mentoria::find($codigo_mentoria);
			if(!$mentoring instanceof Mentoria) {
				App::abort(404);
			}

			$event = Evento::find($mentoring->codigo_evento);
			if(!$event instanceof Evento) {
				App::abort(404);
			}

			// Validate user update event
			if(in_array(Auth::user()->codigo_usuario, [$event->codigo_usuario, $mentoring->codigo_usuario])) {
				DB::beginTransaction();
				try {
					
					// Set removed state
					Mentoria::where('codigo_mentoria', '=', $mentoring->codigo_mentoria)
						->update(['codigo_estado' => Estado::getState('removed'), 'codigo_evento' => null]);

					// Set active state
					Evento::where('codigo_evento', '=', $event->codigo_evento)
						->update(['codigo_estado' => Estado::getState('active')]);

					// Update Mentoring institution
					MentoriaInstitucion::where('codigo_mentoria', $mentoring->codigo_mentoria )->where('codigo_institucion', RegistroSesion::getInstitution())
						->update(['codigo_estado' => Estado::getState('removed')]);	

					DB::commit();
					return Response::json(array('success' => true, 'estado_evento' => $event->codigo_estado));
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
	 * Display a groups.
	 *
	 * @return Response
	 */
	public function getProjects()
	{
		// Decrypt src-params
		if (Request::ajax()) {
			list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('codigo_usuario'));
			if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
				App::abort(403);
			}
			
			$user = Usuario::find($codigo_usuario);
			if(!$user instanceof Usuario) {
				App::abort(404);
			}
			return Response::json(Mentoria::getProjects($user->codigo_usuario));
		}
		App::abort(404);
	}
}
