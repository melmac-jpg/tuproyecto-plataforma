<?php

namespace App\Http\Controllers;

use App\AcuerdoCompra;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;

use App, DB, Log, Lang, Auth;

use App\Adjunto, App\EntregableAcuerdo, App\TipoAdjunto, App\Compra;

class AdjuntoEntregableAcuerdoController extends Controller
{
    /**
     * Instantiate a new AdjuntoEntregableAcuerdoController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		//
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		//
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		if($request->ajax()) {
			$data =$request->all();

			$deliverableAgreement = EntregableAcuerdo::find($request->codigo_entregable_acuerdo);
			if(!$deliverableAgreement instanceof EntregableAcuerdo) {
				abort(404);
			}

			DB::beginTransaction();
			try {
				if ($request->hasFile('file'))
				{
					$file = $request->file('file');
					$result = Adjunto::upload($file->getRealPath(), $file->getClientOriginalName(), 'document');

					if(is_object($result) && $result->success === true) {

						// Adjunto
						$attached = new Adjunto();
						$attached->codigo_tipo_adjunto = TipoAdjunto::getTypeAttached('document');
						$attached->direccion_adjunto = $result->file_path;
						$attached->nombre_adjunto = $file->getClientOriginalName();
                        $attached->fecha_adjunto = date('Y-m-d H:i:s');
						$attached->save();

						// Adjunto Entregable
						$deliverableAgreement->codigo_adjunto = $attached->codigo_adjunto;
						$deliverableAgreement->save();

						// Update Acuerdo
						AcuerdoCompra::where('codigo_acuerdo_compra', $data['codigo_acuerdo_compra'])
							->update(['fecha_cargue_entregables' => date('Y-m-d')]);

						// Prepare response
						$response = new \stdClass();
						$response->uuid = TuProyecto::encryptSrcParams([$attached->codigo_adjunto]);
						$response->codigo_tipo_adjunto = $attached->codigo_tipo_adjunto;
						$response->direccion_adjunto = $attached->direccion_adjunto;
						$response->name = $attached->nombre_adjunto;
						$response->success = true;

						// Commit Transaction
						DB::commit();
						return response()->json($response);
					}
				}
				DB::rollback();
				return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}catch(\Exception $e){
				DB::rollback();
				Log::error($e->getMessage());
				return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}
		}
		abort(404);
	}

	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function indexEntregables()
	{dd('indexAdjuntos');
		//
	}

	/**
	 * guardar adjuntos de compra, Rutan
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function storeAdjuntoRutan(Request $request)
	{
		if($request->ajax()) {
			$data =$request->all();

			// $deliverableAgreement = EntregableAcuerdo::find($request->codigo_entregable_acuerdo);
			// if(!$deliverableAgreement instanceof EntregableAcuerdo) {
			// 	abort(404);
			// }

			DB::beginTransaction();
			try {
				if ($request->hasFile('file'))
				{
					$file = $request->file('file');
					dd('archivo', $file->getClientOriginalName());
					$result = Adjunto::upload($file->getRealPath(), $file->getClientOriginalName(), 'document');

					if(is_object($result) && $result->success === true) {

						// Adjunto
						$attached = new Adjunto();
						$attached->codigo_tipo_adjunto = TipoAdjunto::getTypeAttached('document');
						$attached->direccion_adjunto = $result->file_path;
						$attached->nombre_adjunto = $file->getClientOriginalName();
                        $attached->fecha_adjunto = date('Y-m-d H:i:s');
						$attached->save();

						// Adjunto Entregable
						// $deliverableAgreement->codigo_adjunto = $attached->codigo_adjunto;
						// $deliverableAgreement->save();

						// new Acuerdo Compra
						//permite llevar fecha creacion entregable, aceptación/aprobacion entregables
						$acuerdo_compra = new AcuerdoCompra;
						$acuerdo_compra->codigo_estado = 32;
						$acuerdo_compra->codigo_compra = $request->codigo_compra;
						// $acuerdo_compra->codigo_adjunto = 
						$acuerdo_compra->fecha_cargue_entregables = date('Y-m-d');
						//guardamos la observacion en comentario_liquidacion_acuerdo
						// $acuerdo_compra->comentario_liquidacion_acuerdo = ;
						$acuerdo_compra->save();

						// Prepare response
						$response = new \stdClass();
						$response->uuid = TuProyecto::encryptSrcParams([$attached->codigo_adjunto]);
						$response->codigo_tipo_adjunto = $attached->codigo_tipo_adjunto;
						$response->direccion_adjunto = $attached->direccion_adjunto;
						$response->name = $attached->nombre_adjunto;
						$response->success = true;

						// Commit Transaction
						DB::commit();
						return response()->json($response);
					}
				}
				DB::rollback();
				return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}catch(\Exception $e){
				DB::rollback();
				Log::error($e->getMessage());
				return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}
		}
		abort(404);
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show($id)
	{
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id)
	{
		//
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, $id)
	{
		//
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		//
	}

	/**
     * Show the form for editing the specified resource.
     *
     * @param  string  $tab
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
	public function deliberable($tab, $id)
	{
		// Decrypt src-params
        list($codigo_compra) = TuProyecto::decryptSrcParams($id);
        if(!$codigo_compra || !is_numeric($codigo_compra)) {
            abort(403);
        }

        $purchase = Compra::find($codigo_compra);
        if(!$purchase instanceof Compra) {
            abort(404);
        }

        // Only the user evaluate the buyer
        if( in_array($tab, ['compras'])) {
            if( !in_array(Auth::user()->codigo_usuario, [$purchase->codigo_usuario]) ){
                abort(404);
            }
        }
        // Only the user evaluate the seller
        if( in_array($tab, ['ventas'])) {
            if( !in_array(Auth::user()->codigo_usuario, [$purchase->seg_codigo_usuario]) ){
                abort(404);
            }
        }
        return view('public/marketplace/main');
	}
}
