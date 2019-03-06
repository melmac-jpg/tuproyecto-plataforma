<?php

namespace App\Http\Middleware;

use TuProyecto, Closure, Log;

use Custom\Innpulsa;

use App\RegistroSesion, App\Institucion, App\Compra, App\Producto;

class PasosCompra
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

    	if ($request->user()) {
            $institucion = $request->user()->institucion->institucion;
    
		    if(!$institucion->pasos_compra){

                if($request->has('product')) {
                    return redirect()->route('marketplace.compras.create', ['product'=>$request->input('product')]);
                }
                
                $params = $request->route()->parameters();

                $actions = ['shipping','payment', 'confirm'];
                $action = array_keys($params)[0];

                $purchase_id = null;
                if (!empty($action) && in_array($action, $actions)) {
                    $purchase_id = $request->route($action);
                }
        
                if($purchase_id) {
            
                    list($codigo_compra) = TuProyecto::decryptSrcParams($purchase_id);
                    if(!$codigo_compra || !is_numeric($codigo_compra)) {
                        abort(403);
                    }

                    $purchase = Compra::find($codigo_compra);
                    if(!$purchase instanceof Compra) {
                                abort(404);
                    }

                    // Find product
                    $product = Producto::getProductUrl(Producto::find($purchase->codigo_producto)->url_producto);
                    if(!$product instanceof Producto) {
                        abort(404);
                    }
                } 
            }        				
		}
        
		return $next($request);
	}
}
