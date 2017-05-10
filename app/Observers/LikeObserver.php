<?php

namespace App\Observers;

use App\Events\Notification;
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
					$title = transtp('notifications.like.title.product', ['user' => Auth::user()->getName()]);
					$content = $objResource->resource->nombre_producto;
					$url = route('marketplace.show', ['marketplace' => $objResource->resource->url_producto]);
					$receivedBy = $objResource->resource->codigo_usuario;
				break;
			}

			$receivedBy = 403;

			// Only send notification $url and $receivedBy != null
			if( !is_null($url) && !is_null($receivedBy) ) {
		    	// Get userReceivedBy
    			$userReceivedBy = MDBUsuario::where('cod', $receivedBy)->first();

    			if( $userReceivedBy instanceof MDBUsuario)
    			{
					$query = MDBNotificacion::query();
					$query->where('institution', RegistroSesion::getInstitution());
					$query->where('type', MDBNotificacion::getType('like'));
					$query->whereIn('receivedBy', [new ObjectID($userReceivedBy->_id)]);
	                $query->whereNotIn('readBy', [new ObjectID($userReceivedBy->_id)]);
					$query->where('resource', $model->codigo_like);
					$notification = $query->first();

					if( !$notification instanceof MDBNotificacion) {
					   	// Broadcasting event
						event(new Notification([
							'title' => $title,
							'content' => !is_null($content) ? $content : $title,
							'url' => $url,
							'receivedBy' => $receivedBy,
							'type' => MDBNotificacion::getType('like'),
							'resource' => $model->codigo_like,
						]));
					}
				}
			}
		}catch(\Exception $e){
			Log::error( sprintf('%s:%s', 'LikeObserver:created', $e->getMessage()) );
		}
	}

	public function updated($model)
	{
		try{
			// Log::error("Updated -> $model");
			if($model->codigo_estado == Estado::getState('removed')) {
				// Default values
				$receivedBy = null;

				// Get source like
				$objResource = Like::getResourceLike($model->id_recurso, $model->codigo_recurso_modulo);
				if(is_null($objResource->resource)) {
					throw new \Exception("Error recuperando Recurso ($model->id_recurso) Modulo ($model->codigo_recurso_modulo)");
				}

				// Prepare
				switch ($model->id_recurso) {
					case Recurso::getResource('producto.gestion'):
						$receivedBy = $objResource->resource->codigo_usuario;
					break;
				}

				Log::error("Buscar notificacion like para eliminar");

				$receivedBy = 403;

				// Only remove notification $receivedBy != null
	// 			if( !is_null($url) && !is_null($receivedBy) ) {

	// 		    	// Get userReceivedBy
	//     			$userReceivedBy = MDBUsuario::where('cod', $receivedBy)->first();

	// 		    	// Get userDeliveredBy
 //        			$userDeliveredBy = Usuario::where('cod', Auth::user()->codigo_usuario)->first()

	//     			if( $userReceivedBy instanceof MDBUsuario)
	//     			{
	// 					$query = MDBNotificacion::query();
	// 					$query->where('institution', RegistroSesion::getInstitution());
	// 					$query->where('type', MDBNotificacion::getType('general'));
	// 					// // $query->where('type', MDBNotificacion::getType('like'));
	// 					$query->whereIn('receivedBy', [new ObjectID($userReceivedBy->_id)]);
	// 	                $query->whereNotIn('readBy', [new ObjectID($userReceivedBy->_id)]);
	// 					$query->where('resource', $model->codigo_like);
	// 					$notification = $query->first();
	// 					Log::error($notification);

	// 					if($notification instanceof MDBNotificacion && in_array(new ObjectID($userDeliveredBy->_id), $notification->deliveredBy)) {
	// 						Log::error("Propia ingreso a eliminar pa");

	// // //                        $notification->delete();
	//                     }
	// 				}
	// 			}
			}
		}catch(\Exception $e){
			Log::error( sprintf('%s:%s', 'LikeObserver:updated', $e->getMessage()) );
		}
	}
}
