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
				$data = [];
				if(in_array($request->segment(1), ['aprende'])) {
					$data['course'] = $request->segment(4);
				}
				return redirect()->route('comprar.index', $data);
			}
		}

		return $next($request);
	}
}
