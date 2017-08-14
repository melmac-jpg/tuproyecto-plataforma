<?php

namespace App\Http\Middleware;

use Closure;

use App\RegistroSesion;

class Subscription
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Closure  $next
	 * @return mixed
	 */
	public function handle($request, Closure $next)
	{
		if ($request->user() && !$request->user()->subscribed()) {

			if(RegistroSesion::institution()->suscripcion) {
				return redirect()->route('precios');
			}else{
				return redirect()->route('aprende.categoria.curso', ['type' => $request->segment(2), 'category' => $request->segment(3), 'course' => $request->segment(4)]);
			}
		}

		return $next($request);
	}
}
