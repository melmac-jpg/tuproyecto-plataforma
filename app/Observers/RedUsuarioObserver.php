<?php

namespace App\Observers;

use App\Events\Friendship;

class RedUsuarioObserver
{
	public function created($model)
	{
		event(new Friendship($model));
	}
}