<?php

namespace App\Observers;

use App\Events\Notification;

use App\RegistroSesion, App\ComentarioDiscusion, App\Modulo, App\Recurso, App\Estado;

use Log, Queue;

class ComentarioDiscusionObserver
{
	public function created($model)
	{
		// Mail notification
		Queue::push('App\ComentarioDiscusion@notification',['codigo_comentario' => $model->codigo_comentario, 'codigo_discucion' => $model->codigo_discucion, 'codigo_institucion' => RegistroSesion::getInstitution()]);

		// try {

		//    	// Broadcasting event
		// 	// event(new Notification([
		// 	// 	'title' => trans('user.notification.title'),
		// 	// 	'content' => trans('user.notification.content', ['user' => Auth::user()->getName()]),
		// 	// 	'receivedBy' => $user->codigo_usuario,
		// 	// 	'type' => MDBNotificacion::getType('friendship')
		// 	// ]));
		// } catch (\Exception $e) {
		// 	Log::error( sprintf('%s:%s', 'ComentarioDiscusionObserver:created', $e->getMessage()) )
		// }
	}

	private function prepareNotification($model) {
		// Default values
		$title = transtp('notifications.discussion_comment.title.general');
		$notifyOwner = array();
		$notifyParticipants = array();
		$participants = array();

		$discussionComment = ComentarioDiscusion::buildComment(ComentarioDiscusion::getComment($model->codigo_discucion, $model->codigo_comentario));
		$participants =

		// prepare notification data
		$dataNotification = [
			'type' => MDBNotificacion::getType('discussion'),
			'url' => route('discusion.show', ['discusion' => $discussion->url_discusion])
		];
		$dataParticipants = [
			'type' => MDBNotificacion::getType('discussion'),
			'receivedBy' => $participants
		];
	}
}
