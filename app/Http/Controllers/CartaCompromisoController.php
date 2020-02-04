<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use DB, Lang, Log, Auth, App;

use TuProyecto;

use App\CartaCompromisoCompra, App\ClaseEmprendimiento, App\RegistroFaseUsuario, App\CategoriaProducto, App\Fase, App\DetalleVoucher, App\Estado;

class CartaCompromisoController extends Controller
{
	/**
	 * Instantiate a new AdjuntoUsuarioController instance.
	 */
	public function __construct()
	{
		$this->middleware('auth', ['except' => ['show']]);
	}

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
	public function create(Request $request)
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
		// Decrypt src-params
		list($codigo_carta_compromiso) = TuProyecto::decryptSrcParams($request->codigo_carta_compromiso);
		if(!$codigo_carta_compromiso || !is_numeric($codigo_carta_compromiso)) {
			abort(403);
		}

		$commitment = CartaCompromisoCompra::find($codigo_carta_compromiso);
		if(!$commitment instanceof CartaCompromisoCompra) {
			abort(500);
		}

		$registrofase = RegistroFaseUsuario::find($commitment->codigo_registro_fase_usuario);
		if(!$registrofase instanceof RegistroFaseUsuario) {
			abort(500);
		}

		$llave_deacceso = DetalleVoucher::where('codigo_usuario', '=', Auth::user()->codigo_usuario)
			->where('codigo_registro_fase_usuario', '=', $registrofase->codigo_registro_fase_usuario)
			->where('codigo_estado', '=', Estado::getState('pending'))
			->first();

		if(!$llave_deacceso instanceof DetalleVoucher) {
			abort(500);
		}

		DB::beginTransaction();
		try {
			$commitment->fecha_aceptacion_carta_compormiso_compra = date('Y-m-d');
			$commitment->save();

			$registrofase->codigo_estado = Estado::getState('linked');
			$registrofase->save();

			$llave_deacceso->codigo_estado = Estado::getState('active');
			$llave_deacceso->save();

			// Enable term marketplace user
			$userInstitution = Auth::user()->institucion;
			$userInstitution->validacion_terminos_marketplace = true;
			$userInstitution->save();

			// Commit Transaction
            DB::commit();
			return redirect()->route('marketplace.index');
		 }catch(\Exception $e){
            DB::rollback();
            Log::error($e->getMessage());
           	abort(500);
        }
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show($id)
	{
		// Decrypt src-params
		// list($codigo_carta_compromiso) = TuProyecto::decryptSrcParams($id);
		$codigo_carta_compromiso = 467;
		if(!$codigo_carta_compromiso || !is_numeric($codigo_carta_compromiso)) {
			abort(403);
		}
		$dataCommitment = CartaCompromisoCompra::getDataCommitment($codigo_carta_compromiso);
		if($dataCommitment instanceof RegistroFaseUsuario)
		{
			// Allowed users
			if( in_array(Auth::user()->codigo_usuario, [$dataCommitment->owner]) || Auth::user()->ability('admin,super-admin', 'view-letter-of-engagement', ['module'  => '/marketplace']) )
			{
				$data = [];
				$data['data'] = $dataCommitment;
				$data['title'] = "Carta de compromiso";

				// Date of aceptation
				list($data['ano'], $data['mes'], $data['dia']) = explode('-', $dataCommitment->fecha_aceptacion_carta_compormiso_compra ? $dataCommitment->fecha_aceptacion_carta_compormiso_compra : date('Y-m-d'));

				// Get Register phase two for the categories
				$oldRegister = RegistroFaseUsuario::where('codigo_usuario', $dataCommitment->codigo_usuario)->where('codigo_fase', Fase::getIdPhase('two_challenge'))->first();
				$data['categories'] = CategoriaProducto::getCategoriesListPdf($oldRegister->codigo_registro_fase_usuario);
				$data['valor_llave_acceso'] = $dataCommitment->valor_asignacion_rfu;
				$data['valor_llave_acceso_letras'] = \NumeroALetras::convertir($dataCommitment->valor_asignacion_rfu, 'PESOS M/CTE');

				// Export pdf
				$pdf = App::make('dompdf.wrapper');

				switch ($dataCommitment->codigo_clase_emprendimiento) {
					case ClaseEmprendimiento::getTypeClass('project'):
						$pdf->loadHTML(view('reports.marketplace.innpulsa.cartacompromiso_project', $data)->render());
					break;

					case ClaseEmprendimiento::getTypeClass('company'):
						$pdf->loadHTML(view('reports.marketplace.innpulsa.cartacompromiso', $data)->render());
					break;
				}

				return @$pdf->stream(sprintf('%s.pdf', 'Carta Compromiso'));
			}
			abort(403);
		}
		abort(404);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id)
	{
		return view('core.middleware.commitment')->with('compromiso', $id);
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
}
