<?php

namespace App\Observers;

use App\Events\Notification;

class RedUsuarioObserver
{
	public function created($model)
	{
		event(new Notification($model));
	}
}