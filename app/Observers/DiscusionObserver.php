<?php

namespace App\Observers;

use App\Events\Notification;
use App\Events\LeaveNotification;
use App\Models\mongodb\Notificacion as MDBNotificacion;
use App\Models\mongodb\Usuario as MDBUsuario;

use App\Discusion, App\Modulo, App\Recurso, App\Estado;

use MongoDB\BSON\ObjectID;
use Log, Auth, TuProyecto;

class DiscusionObserver
{
	public function created($model)
	{
		try {
			list($notifyOwner, $notifyParticipants) = $this->prepareNotification($model);

			// Get userReceivedBy
			$userReceivedBy = MDBUsuario::where('cod', $notifyOwner['receivedBy'])->first();
			if( $userReceivedBy instanceof MDBUsuario && $notifyOwner['receivedBy'] !== Auth::user()->codigo_usuario ) {
			   	// Broadcasting event
				event(new Notification($notifyOwner));
			}

			if(isset($notifyParticipants['receivedBy']) && is_array($notifyParticipants['receivedBy']) && count($notifyParticipants['receivedBy']) > 0) {
				// Broadcasting event
				event(new Notification($notifyParticipants));
			}

		} catch (\Exception $e) {
			Log::error( sprintf('%s:%s', 'DiscusionObserver:created ', $e->getMessage()) );
		}
	}

	public function updated($model)
	{
		try {
			if($model->codigo_estado == Estado::getState('removed')) {

				list($notifyOwner, $notifyParticipants) = $this->prepareNotification($model);

			   	// Broadcasting event
				event(new LeaveNotification($notifyOwner));

				if(is_array($notifyParticipants['receivedBy']) && count($notifyParticipants['receivedBy']) > 0) {
					// Broadcasting event
					event(new LeaveNotification($notifyParticipants));
				}

			}
		}catch(\Exception $e) {
			Log::error( sprintf('%s:%s', 'DiscusionObserver:updated', $e->getMessage()) );
		}
	}

	private function prepareNotification($model) {
		// Default values
		$title = transtp('notifications.discussion.title.general');
		$notifyOwner = array();
		$notifyParticipants = array();
		$participants = array();

		// get type content data from discussion
		$discussion = Discusion::getDataDiscussion($model->codigo_discucion);
		if(!$discussion instanceof Discusion) {
			throw new \Exception("Error getting discussion for notify.");
		}
		$discussion = Discusion::buildDiscussion($discussion);
		$participants = Discusion::getContentParticipants($discussion->codigo_modulo, $discussion->origin);

		// prepare notification data
		$dataNotification = [
			'type' => MDBNotificacion::getType('discussion'),
			'url' => route('discusion.show', ['discusion' => $discussion->url_discusion])
		];
		$dataParticipants = [
			'type' => MDBNotificacion::getType('discussion'),
			'receivedBy' => $participants
		];
		if( !empty($discussion->origin) ) {
			$dataNotification['receivedBy'] = $discussion->origin->usuario_origen;
			$dataNotification['resource'] = $dataParticipants['resource'] = $discussion->origin->codigo_origen;
			$dataNotification['content'] = $dataParticipants['content'] = $discussion->origin->titulo_origen ?: $discussion->origin->texto_origen;

			$dataParticipants['url'] = $discussion->origin->url_origen ?: route('discusion.show', ['discusion' => $discussion->url_discusion]);

			if( !empty($discussion->origin->imagen_origen) ) {
				$dataNotification['image'] = $dataParticipants['image'] = $discussion->origin->imagen_origen;
			}
		}

		switch ($discussion->codigo_modulo) {
			case Modulo::getModule('wall'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.wall'),
					'module' => Recurso::getResource('muro.gestion')
				]);
				$notifyParticipants = array_merge($dataParticipants, [
					'title' => transtp('notifications.discussion.titleAlt.wall'),
					'module' => Recurso::getResource('muro.gestion')
				]);
			break;

			case Modulo::getModule('forum'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.forum'),
					'module' => Recurso::getResource('foro.gestion')
				]);
				$notifyParticipants = array_merge($dataParticipants, [
					'title' => transtp('notifications.discussion.titleAlt.forum'),
					'module' => Recurso::getResource('foro.gestion')
				]);
			break;

			case Modulo::getModule('blog'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.article'),
					'module' => Recurso::getResource('blog.gestion')
				]);
				$notifyParticipants = array_merge($dataParticipants, [
					'title' => transtp('notifications.discussion.titleAlt.article'),
					'module' => Recurso::getResource('blog.gestion')
				]);
			break;

			case Modulo::getModule('calendar'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.event'),
					'module' => Recurso::getResource('eventos.gestion')
				]);
				$notifyParticipants = array_merge($dataParticipants, [
					'title' => transtp('notifications.discussion.titleAlt.event'),
					'module' => Recurso::getResource('eventos.gestion')
				]);
			break;

			case Modulo::getModule('calls'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.call'),
					'module' => Recurso::getResource('convocatoria.gestion')
				]);
				$notifyParticipants = array_merge($dataParticipants, [
					'title' => transtp('notifications.discussion.titleAlt.call'),
					'module' => Recurso::getResource('convocatoria.gestion')
				]);
			break;

			case Modulo::getModule('mentoring'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.mentoring'),
					'module' => Recurso::getResource('mentoria.gestion')
				]);
				$notifyParticipants = array_merge($dataParticipants, [
					'title' => transtp('notifications.discussion.titleAlt.mentoring'),
					'module' => Recurso::getResource('mentoria.gestion')
				]);
			break;

			case Modulo::getModule('users'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.entity'),
					'module' => Recurso::getResource('proyectos.gestion')
				]);
				$notifyParticipants = [];
			break;

			case Modulo::getModule('marketplace'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.marketplace'),
					'module' => Recurso::getResource('producto.gestion')
				]);
				$notifyParticipants = [];
			break;

			case Modulo::getModule('learn'):
				$notifyOwner = array_merge($dataNotification, [
					'title' => transtp('notifications.discussion.title.course'),
					'module' => Recurso::getResource('aprende.gestion')
				]);
				$notifyParticipants = array_merge($dataParticipants, [
					'title' => transtp('notifications.discussion.titleAlt.course'),
					'module' => Recurso::getResource('aprende.gestion')
				]);
			break;

			default:
				$notifyOwner = array_merge($dataNotification, [
					'title' => $title,
					'resource' => $discussion->id_discucion,
					'receivedBy' => $discussion->codigo_usuario,
					'content' => $discussion->texto_discucion,
					'module' => Recurso::getResource('discusion.gestion')
				]);
			break;
		}

		return [$notifyOwner, $notifyParticipants];
	}
}
