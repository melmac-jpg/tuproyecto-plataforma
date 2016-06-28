<?php

namespace App\Observers;

use App\Events\Notification;

use Log;

class LikeObserver
{
	public function created($model)
	{
		// Log::error("Created -> $model");
		// try{
		// 	event(new Notification([
		// 		'title' => 'Solicitud de amistad',
		// 		'content' => 'Pedro Camargo te invito a ser su amigo.',
		// 		'receivedBy' => '403'
		// 	]));

		// 	// event(new Notification([
		// 	// 	'title' => 'Publicacion muro',
		// 	// 	'content' => 'Soporte técnico publico en tu muro.',
		// 	// 	'receivedBy' => '1'
		// 	// ]));
		// }catch(\Exception $e){
		// 	Log::error( sprintf('%s %s Event: %s', 'Redis server', $e->getMessage(), 'Notification') );
		// }
	}

	public function updated($model)
	{
		// Log::error("Updated -> $model");
	}
}
