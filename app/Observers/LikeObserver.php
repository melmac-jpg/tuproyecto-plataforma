<?php

namespace App\Observers;

use App\Events\Notification;
use App\Events\LeaveNotification;
use App\Models\mongodb\Notificacion as MDBNotificacion;
use App\Models\mongodb\Usuario as MDBUsuario;

use App\Like, App\Recurso, App\Producto, App\Estado, App\RegistroSesion;

use MongoDB\BSON\ObjectID;
use Log, Auth;

class LikeObserver
{
	public function created($model)
	{
		try{
			// Default values
			$receivedBy = $content = $url = null;
			$title = transtp('notifications.like.title.general', ['user' => Auth::user()->getName()]);

			// Get source like
			$objResource = Like::getResourceLike($model->id_recurso, $model->codigo_recurso_modulo);
			if(is_null($objResource->resource)) {
				throw new \Exception("Error recuperando Recurso ($model->id_recurso) Modulo ($model->codigo_recurso_modulo)");
			}

			// Prepare
			switch ($model->id_recurso) {
				case Recurso::getResource('producto.gestion'):
					$title = transtp('notifications.like.title.product');
					$content = $objResource->resource->nombre_producto;
					$url = route('marketplace.show', ['marketplace' => $objResource->resource->url_producto]);
					$receivedBy = $objResource->resource->codigo_usuario;
				break;
			}

			$receivedBy = 403;

			// Only send notification $url and $receivedBy != null
			if( !is_null($url) && !is_null($receivedBy) )
			{
		    	// Get userReceivedBy
    			$userReceivedBy = MDBUsuario::where('cod', $receivedBy)->first();
    			if( $userReceivedBy instanceof MDBUsuario)
    			{
				   	// Broadcasting event
					event(new Notification([
						'title' => $title,
						'content' => !is_null($content) ? $content : $title,
						'url' => $url,
						'receivedBy' => $receivedBy,
						'type' => MDBNotificacion::getType('like'),
						'module' => $model->id_recurso,
						'resource' => $model->codigo_recurso_modulo
					]));
				}
			}
		}catch(\Exception $e){
			Log::error( sprintf('%s:%s', 'LikeObserver:created', $e->getMessage()) );
		}
	}

	public function updated($model)
	{
		try{
			if($model->codigo_estado == Estado::getState('removed'))
			{
				$title = null;

				// Get source like
				$objResource = Like::getResourceLike($model->id_recurso, $model->codigo_recurso_modulo);
				if(is_null($objResource->resource)) {
					throw new \Exception("Error recuperando Recurso ($model->id_recurso) Modulo ($model->codigo_recurso_modulo)");
				}

				// Prepare
				switch ($model->id_recurso) {
					case Recurso::getResource('producto.gestion'):
						$title = transtp('notifications.like.title.product');
					break;
				}
		   		// Broadcasting event
				event(new LeaveNotification([
					'title' => $title,
					'type' => MDBNotificacion::getType('like'),
					'module' => $model->id_recurso,
					'resource' => $model->codigo_recurso_modulo
				]));
			}
		}catch(\Exception $e){
			Log::error( sprintf('%s:%s', 'LikeObserver:updated', $e->getMessage()) );
		}
	}
}
