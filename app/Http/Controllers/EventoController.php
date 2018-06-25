<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use DB, Request, View, Response, Auth, Input, Log, Lang, App;

use App\Evento, App\Estado, App\TipoEventoCalendario, App\TipoEvento, App\EventoInstitucion, App\AsesoriaInstitucion, App\RegistroSesion, App\Muro, App\Modulo, App\Canal, App\ContenidoCanal;

class EventoController extends Controller {

	/**
     * Instantiate a new EventoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['index', 'show']]);
        $this->middleware('intended', ['only' => ['index', 'show']]);
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()){
			return Response::json(Evento::getEvents( Request::all() ));
		}
		return View::make('public/calendar/main');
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

			$typeEvenCalendar = TipoEventoCalendario::getCalendarInstitution(Input::get('codigo_tipo_evento'));
			if(!$typeEvenCalendar instanceof TipoEventoCalendario) {
				App::abort(403);
			}

			$event = new Evento;
			if ($event->isValid($data)) {
				DB::beginTransaction();
	        	try {
	        		$event->fill($data);
					$event->codigo_calendario = $typeEvenCalendar->codigo_calendario;
					$event->codigo_usuario = Auth::user()->codigo_usuario;
					$event->codigo_estado = Estado::getState('active');
					$event->privacidad_evento = false;
					$event->url_evento = slugtp($event->nombre_evento, 'core.evento', 'url_evento');

		   			// Date start event
   					if(Input::has('fecha_inicio')) {
						list($date, $time) = explode(' ', Input::get('fecha_inicio'));
			   			$event->fecha_evento = $date;
						$event->hora_inicio_evento = $time;
					}

		   			// Date end event
					if(Input::has('fecha_fin')) {
						list($date, $time) = explode(' ', Input::get('fecha_fin'));
			   			$event->fecha_fin_evento = $date;
						$event->hora_fin_evento = $time;
					}

		   			$event->asistencia_evento = false;
					$event->save();

		   			$eventInstitution = new EventoInstitucion;
		   			$eventInstitution->codigo_evento = $event->codigo_evento;
		   			$eventInstitution->codigo_tipo_evento_calendario = $typeEvenCalendar->codigo_tipo_evento_calendario;
		   			$eventInstitution->codigo_institucion = RegistroSesion::getInstitution();
					$eventInstitution->codigo_estado = Estado::getState('active');
		   			$eventInstitution->save();

		   			// Channel
		   			$channel = null;
		   			if(Input::has('url_canal')) {
		   				$channel = Canal::where('url_canal', Input::get('url_canal'))->where('canal.codigo_institucion', RegistroSesion::getInstitution())->first();
		   				if(!$channel instanceof Canal) {
		   					throw new \Exception("No existe el canal ".Input::get('url_canal'));
		   				}

		   				$cchannel = new ContenidoCanal;
		   				$cchannel->codigo_canal = $channel->codigo_canal;
		   				$cchannel->codigo_estado = Estado::getState('active');
		   				$cchannel->codigo_modulo = Modulo::getModule('calendar');
		   				$cchannel->codigo_recurso_modulo = $event->codigo_evento;
		   				$cchannel->save();
		   			}

					// Prepare response
					$response = new \stdClass();
					switch (Input::has('action')) {
						case 'wall':
							// Prepare data wall
							$data = [];
							$data['codigo_canal'] = $channel instanceof Canal ?  $channel->codigo_canal : null;
							$data['codigo_modulo'] = Modulo::getModule('calendar');
							$data['codigo_recurso_modulo'] = $event->codigo_evento;
							$data['texto_muro'] = sprintf('%s <a href="%s">Ver más</a>', $event->nombre_evento, route('calendario.evento.show', ['evento' => $event->url_evento]));

							$muro = Muro::store($data);
							if( !$muro instanceof Muro ) {
								throw new \Exception("Error creando post muro");
							}
							$response = Muro::buildPosts(Muro::getPosts($muro->codigo_muro));
						break;

						default:
							$response->codigo_evento = TuProyecto::encryptSrcParams([$event->codigo_evento]);
							$response->id = $event->codigo_evento;
							$response->start = $event->fecha_evento.'T'.$event->hora_inicio_evento;
							$response->end = $event->fecha_fin_evento.'T'.$event->hora_fin_evento;
							$response->className = 'available';
							$response->owner = true;
							$response->success = true;
						break;
					}

					// Commit Transaction
					DB::commit();
					return Response::json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error(sprintf('%s:%s', 'EventoController store', $e->getMessage()));
					return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}
			}
			return Response::json(array('success' => false, 'errors' => $event->errors));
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
		// Filters
		switch (Input::has('type')) {
		    case 'encrypt':
				// Decrypt src-params
				list($codigo_evento) = TuProyecto::decryptSrcParams($id);
				if(!$codigo_evento || !is_numeric($codigo_evento)) {
					App::abort(403);
		 		}
		 		$event = Evento::getEvent($codigo_evento);
		        break;
		    default:
				$event = Evento::getUrlEvent($id);
				break;
		}

		if(!$event instanceof Evento) {
            App::abort(404);
		}

		if (Request::ajax()) {
			return Response::json(Evento::buildEvent($event));
		}

		$data['event'] = $event;
		return View::make('public/calendar/main', $data);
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
			list($codigo_evento) = TuProyecto::decryptSrcParams($id);
			if(!$codigo_evento || !is_numeric($codigo_evento)) {
				App::abort(403);
			}

			$data = Input::all();

			$event = Evento::find($codigo_evento);
			if(!$event instanceof Evento) {
				App::abort(404);
			}

			$message = '';
			DB::beginTransaction();
			try {
				// Channel
	   			$channel = null;
	   			if(Input::has('url_canal')) {
	   				$channel = Canal::where('url_canal', Input::get('url_canal'))->where('canal.codigo_institucion', RegistroSesion::getInstitution())->first();
	   				if(!$channel instanceof Canal) {
	   					throw new \Exception("No existe el canal ".Input::get('url_canal'));
	   				}

	   				$cchannel = ContenidoCanal::where('codigo_modulo', Modulo::getModule('calendar'))->where('codigo_recurso_modulo', $event->codigo_evento)->first();
	   				if(!$cchannel instanceof ContenidoCanal) {
		   				$cchannel->codigo_estado = Estado::getState('inactive');
	   					// throw new \Exception("No se puede asociar el canal con el contenido");
	   				}else {
		   				$cchannel->codigo_canal = $channel->codigo_canal;
		   				$cchannel->codigo_estado = Estado::getState('active');
	   				}
	   				$cchannel->save();
	   			}

				switch (Input::get('action')) {
					case 'schedule-mentoring':
						$message = Evento::scheduleMentoring($event);
						break;
					case 'confirm-mentoring':
						$message = Evento::confirmMentoring($event);
						break;
					case 'edit-event':
						$event->fill($data);
						// Date start event
						if(Input::has('fecha_evento')) {
							list($date, $time) = explode(' ', Input::get('fecha_evento'));
				   			$event->fecha_evento = $date;
							$event->hora_inicio_evento = $time;
						}

			   			// Date end event
						if(Input::has('fecha_fin_evento')) {
							list($date, $time) = explode(' ', Input::get('fecha_fin_evento'));
				   			$event->fecha_fin_evento = $date;
							$event->hora_fin_evento = $time;
						}
						$event->save();

						$response = Evento::buildEvent($event);
						$response->success = true;
						$response->message = 'Datos editados correctamente';

						// Commit Transaction
						DB::commit();
						return Response::json($response);
						break;
					case 'wall':
						// get reference to wall entry
						$muro = Muro::find(Input::get('codigo_muro'));
						if(!$muro instanceof Muro) {
							throw new \Exception("Error actualizando post muro");
						}

						// update the event
						$message = Evento::updateEvent($event);

						// Prepare data wall
						$muro->codigo_canal = $channel instanceof Canal ?  $channel->codigo_canal : null;
						$muro->texto_muro = sprintf('%s <a href="%s">Ver más</a>', $event->nombre_evento, route('calendario.evento.show', ['evento' => $event->url_evento]));
						$muro->save();

						$response = Muro::buildPosts(Muro::getPosts($muro->codigo_muro));
						$response->success = true;

						// Commit Transaction
						DB::commit();
						return Response::json($response);
						break;
					default:
						$message = Evento::updateEvent($event);

						// Prepare response
						$response = new \stdClass();
						$response->id = $event->codigo_evento;
						$response->start = $event->fecha_evento.'T'.$event->hora_inicio_evento;
						$response->end = $event->fecha_fin_evento.'T'.$event->hora_fin_evento;
						$response->className = 'available';
						$response->success = true;

						// Commit Transaction
						DB::commit();
						return Response::json($response);
				}

				// Commit Transaction
				DB::commit();
				return Response::json(['success' => true, 'message' => $message]);
			}catch(\Exception $e){
			    DB::rollback();
				Log::error(sprintf('%s:%s', 'EventoController:update', $e->getMessage()));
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
			// Decrypt src-params
			list($codigo_evento) = TuProyecto::decryptSrcParams($id);
			if(!$codigo_evento || !is_numeric($codigo_evento)) {
				App::abort(403);
			}
			$event = Evento::find($codigo_evento);
			if(!$event instanceof Evento) {
				App::abort(404);
			}
			// Validate user update event
			if(Auth::user()->codigo_usuario == $event->codigo_usuario) {
				DB::beginTransaction();
				try {
					// Set removed state
					Evento::where('codigo_evento', '=', $event->codigo_evento)
						->update(['codigo_estado' => Estado::getState('removed')]);

					// Update event institution
					EventoInstitucion::where('codigo_evento', $event->codigo_evento)->where('codigo_institucion', RegistroSesion::getInstitution())
						->update(['codigo_estado' => Estado::getState('removed')]);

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
}
