<?php

namespace App\Observers;

use App\Events\Notification;

use App\RegistroSesion;

use Log, Queue;

class ComentarioDiscusionObserver
{
	public function created($model)
	{
		// Mail notification
		Queue::push('App\ComentarioDiscusion@notification',['codigo_comentario' => $model->codigo_comentario, 'codigo_discucion' => $model->codigo_discucion, 'codigo_institucion' => RegistroSesion::getInstitution()]);

	   	// Broadcasting event
		// event(new Notification([
		// 	'title' => trans('user.notification.title'),
		// 	'content' => trans('user.notification.content', ['user' => Auth::user()->getName()]),
		// 	'receivedBy' => $user->codigo_usuario,
		// 	'type' => MDBNotificacion::getType('friendship')
		// ]));
	}	
}
