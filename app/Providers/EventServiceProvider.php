<?php

namespace App\Providers;

use Illuminate\Contracts\Events\Dispatcher as DispatcherContract;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

use App\Observers\LikeObserver, App\Observers\DiscusionObserver, App\Observers\DiscusionContenidoObserver, App\Observers\DiscusionAsesoriaObserver, App\Observers\ComentarioDiscusionObserver;

use App\Like, App\DiscusionInstitucion, App\DiscusionContenido, App\DiscusionAsesoria, App\ComentarioDiscusion;

class EventServiceProvider extends ServiceProvider
{
	/**
	 * The event listener mappings for the application.
	 *
	 * @var array
	 */
	protected $listen = [];

	/**
	 * The subscriber classes to register.
	 *
	 * @var array
	 */
	protected $subscribe = [
		'App\Listeners\UserEventListener',
	];

	/**
	 * Register any other events for your application.
	 *
	 * @param  \Illuminate\Contracts\Events\Dispatcher  $events
	 * @return void
	 */
	public function boot(DispatcherContract $events)
	{
		parent::boot($events);

		Like::observe(new LikeObserver);
		DiscusionInstitucion::observe(new DiscusionObserver);
		// DiscusionContenido::observe(new DiscusionContenidoObserver);
		// DiscusionAsesoria::observe(new DiscusionAsesoriaObserver);
		ComentarioDiscusion::observe(new ComentarioDiscusionObserver);
	}
}
