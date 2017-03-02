<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto;

use DB, Lang, Log, Auth;

use App\Compra, App\AcuerdoCompra, App\ActividadAcuerdo, App\UsuarioAcuerdo, App\EntregableAcuerdo, App\Estado;

class AcuerdoController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
	   abort(404);
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		return view('public.marketplace.main');
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		if ($request->ajax()) {
			$data = $request->all();
			$purchaseAgreement = new AcuerdoCompra;
			if ($purchaseAgreement->isValid($data)) {

				// Decrypt src-params
				list($codigo_compra) = TuProyecto::decryptSrcParams($request->input('codigo_compra'));
				if(!$codigo_compra || !is_numeric($codigo_compra)) {
					App::abort(403);
				}

				DB::beginTransaction();
				try {
					// Purchase agreement
					$purchaseAgreement->codigo_compra = $codigo_compra;
					$purchaseAgreement->codigo_estado = Estado::getState('active');
					$purchaseAgreement->fecha_acuerdo_compra = date('Y-m-d');
					$purchaseAgreement->alcance_acuerdo_compra = $request->input('alcance_acuerdo_compra');
					$purchaseAgreement->resultados_acuerdo_compra = $request->input('resultados_acuerdo_compra');
					$purchaseAgreement->save();


					// Activity agreement
					$array_activity_agreement = $request->input('actividad_acuerdo');
					for ($i=0; $i < count($array_activity_agreement) ; $i++) {
						// Insert Activity Agreement
						$activityAgreement = new ActividadAcuerdo();
						$activityAgreement->codigo_acuerdo_compra = $purchaseAgreement->codigo_acuerdo_compra;
						$activityAgreement->codigo_estado = Estado::getState('active');
						$activityAgreement->desc_actividad_acuerdo = $array_activity_agreement[$i]['desc_actividad_acuerdo'];
						$activityAgreement->sesiones_presencial = $array_activity_agreement[$i]['sesiones_presencial'];
						$activityAgreement->sesiones_virtual = $array_activity_agreement[$i]['sesiones_virtual'];
						$activityAgreement->resp_comprador_actividad = $array_activity_agreement[$i]['resp_actividad_acuerdo'] == 'resp_comprador_actividad' ? true : false;
						$activityAgreement->resp_proveedor_actividad = $array_activity_agreement[$i]['resp_actividad_acuerdo'] == 'resp_proveedor_actividad' ? true : false;
						$activityAgreement->save();
					}

					// User agreement
					$array_user_agreement = $request->input('asesor_acuerdo');

					for ($u=0; $u < count($array_user_agreement) ; $u++) {
						// Insert User Agreement
						$userAgreement = new UsuarioAcuerdo();
						$userAgreement->codigo_acuerdo_compra = $purchaseAgreement->codigo_acuerdo_compra;
						$userAgreement->codigo_estado = Estado::getState('active');
						$userAgreement->nombre_usuario_acuerdo = $array_user_agreement[$u]['nombre_usuario_acuerdo'];
						$userAgreement->cargo_usuario_acuerdo = $array_user_agreement[$u]['cargo_usuario_acuerdo'];
						$userAgreement->correo_usuario_acuerdo = $array_user_agreement[$u]['correo_usuario_acuerdo'];
						$userAgreement->save();
					}

					// Deliverable agreement
					$array_deliverable_agreement = $request->input('entregable_acuerdo');
					for ($d=0; $d < count($array_deliverable_agreement) ; $d++) {

						// Insert Deliverable Agreement
						$deliverableAgreement = new EntregableAcuerdo();
						$deliverableAgreement->codigo_acuerdo_compra = $purchaseAgreement->codigo_acuerdo_compra;
						$deliverableAgreement->codigo_estado = Estado::getState('active');
						$deliverableAgreement->descripcion_entregable =$array_deliverable_agreement[$d]['descripcion_entregable'];
						$deliverableAgreement->save();
					}

					// Commit Transaction
					DB::commit();
					return response()->json(['success' => true, 'message' => transtp('marketplace.agreement.create')]);
				}catch(\Exception $e){
					DB::rollback();
					Log::error($e->getMessage());
					return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
				}
			}
			return response()->json(['success' => false, 'errors' => $purchaseAgreement->errors]);
		}
		abort(404);
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show(Request $request, $id)
	{
        // Decrypt src-params
		list($codigo_acuerdo_compra) = TuProyecto::decryptSrcParams($id);
		if(!$codigo_acuerdo_compra || !is_numeric($codigo_acuerdo_compra)) {
			abort(403);
		}

        $purchaseAgreement = AcuerdoCompra::getAgreement($codigo_acuerdo_compra);
        if(!$purchaseAgreement instanceof AcuerdoCompra) {
            abort(404);
        }

        if ($request->ajax()) {
            return response()->json(AcuerdoCompra::buildPurchaseAgreement($purchaseAgreement));
        }
		return view('public.marketplace.main');
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id)
	{
		return view('public.marketplace.main');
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
	 * Confirm resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function confirmar(Request $request)
	{
		if ($request->ajax()) {
			DB::beginTransaction();
			try {
		        // Decrypt src-params
				list($codigo_acuerdo_compra) = TuProyecto::decryptSrcParams($request->codigo_acuerdo_compra);
				if(!$codigo_acuerdo_compra || !is_numeric($codigo_acuerdo_compra)) {
		           	throw new \Exception("No es posible recuperar acuerdo de compra obligatorio");
				}

		        $agreement = AcuerdoCompra::find($codigo_acuerdo_compra);
		        if(!$agreement instanceof AcuerdoCompra) {
		           	throw new \Exception("No es posible recuperar acuerdo de compra $codigo_acuerdo_compra");
		        }

		        $purchase = Compra::find($agreement->codigo_compra);
		        if(!$purchase instanceof Compra) {
		           	throw new \Exception("No es posible recuperar compra $codigo_acuerdo_compra");
		        }

		        if(!in_array(Auth::user()->codigo_usuario, [$purchase->codigo_usuario])) {
			        DB::rollback();
					return response()->json(['success' => false, 'errors' => "El acuerdo de compra solo puede ser confirmado por el COMPRADOR."]);
		        }

		        // Agreement confirm
		        $agreement->codigo_estado = Estado::getState('confirm');
		        $agreement->save();

				// Commit Transaction
				DB::commit();
				return response()->json(['success' => true, 'message' => transtp('marketplace.agreement.confirmed')]);
			}catch(\Exception $e){
				DB::rollback();
				Log::error(sprintf('%s:%s', 'AcuerdoController confirmar', $e->getMessage()));
				return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}
		}
		abort(404);
	}
}
