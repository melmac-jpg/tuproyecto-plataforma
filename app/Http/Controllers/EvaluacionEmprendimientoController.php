<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use TuProyecto, Auth, DB, Log, Lang;

use App\ResultadoEvaluacionEmprendimiento, App\EvaluacionItemEmprendimiento, App\Estado, App\ItemEvaluacionEmprendimiento, App\AsignacionJurado, App\Usuario, App\Convocatoria, App\RegistroFaseUsuario, App\OpcionEvaluacionPregunta;

class EvaluacionEmprendimientoController extends Controller
{
	/**
	 * Instantiate a new EvaluacionEmprendimientoController instance.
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
	public function index(Request $request)
	{
		if($request->ajax()) {
            return response()->json(AsignacionJurado::getProjectsEvaluation());
        }
		return view('core.evaluator.main');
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
		//
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show(Request $request, $id)
	{
		$user = Usuario::where('nickname_usuario', '=', $id)->first();
	   	if(!$user instanceof Usuario) {
	            abort(404);
	    }

		$dataEvaluation = AsignacionJurado::getDataEvaluation($user, $request->phase);
		if(!$dataEvaluation instanceof AsignacionJurado) {
            abort(404);
		}

		if(!Auth::user()->codigo_usuario == $dataEvaluation->codigo_usuario) {
			abort(403);
		}

		if ($request->ajax()) {
			return response()->json( AsignacionJurado::buildEvaluation($dataEvaluation) );
		}
		return view('core/evaluator/main');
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
        if ($request->ajax()) {
            $data = $request->all();

            // Decrypt src-params
            list($codigo_usuario) = TuProyecto::decryptSrcParams($request->input('seg_codigo_usuario'));
            if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
                abort(403);
            }

            $userEntrepreneurship = Usuario::find($codigo_usuario);
            if(!$userEntrepreneurship instanceof Usuario) {
                abort(404);
            }

            $assignment = RegistroFaseUsuario::select('codigo_asignacion_jurado')
            	->join('core.fase', 'registro_fase_usuario.codigo_fase', '=', 'fase.codigo_fase')
            	->join('core.asignacion_jurado', 'registro_fase_usuario.codigo_registro_fase_usuario', '=', 'asignacion_jurado.codigo_registro_fase_usuario')
            	->where('registro_fase_usuario.codigo_usuario', $userEntrepreneurship->codigo_usuario)
            	->where('asignacion_jurado.codigo_usuario', Auth::user()->codigo_usuario)
            	->where('url_fase', $request->input('url_fase') )
            	->first();

            if( $request->input('codigo_asignacion_jurado') ==  $assignment->codigo_asignacion_jurado ) {

	            $evalEntrepreneurship = ResultadoEvaluacionEmprendimiento::where('codigo_asignacion_jurado', $request->input('codigo_asignacion_jurado'))->first();
	            if(!$evalEntrepreneurship instanceof ResultadoEvaluacionEmprendimiento) {
	            	$evalEntrepreneurship = new ResultadoEvaluacionEmprendimiento;
	        	}

	            if ($evalEntrepreneurship->isValid($data))
	            {
	            	// Get items
	                $items = ItemEvaluacionEmprendimiento::where('codigo_estado' , Estado::getState('active'))->orderBy('codigo_item_evaluacion', 'asc')->get();

	                $answers = [];
	                $response = new \stdClass();
	                DB::beginTransaction();
	                try {

	                	if(!$request->input('evaluation')) {
	                    	// Eval Result Entrepreneurship
		                    $evalEntrepreneurship->codigo_estado = Estado::getState('active');
		                    $evalEntrepreneurship->codigo_evaluacion_emprendimiento = $request->input('codigo_evaluacion_emprendimiento');
		                    $evalEntrepreneurship->codigo_usuario = Auth::user()->codigo_usuario;
		                    $evalEntrepreneurship->seg_codigo_usuario = $userEntrepreneurship->codigo_usuario;
		                    $evalEntrepreneurship->codigo_asignacion_jurado = $request->input('codigo_asignacion_jurado');
		                }
	                    $evalEntrepreneurship->fecha_resultado_evaluacion = date('Y-m-d');
	                    $evalEntrepreneurship->hora_resultado_evaluacion = date('H:i:s');
		                $evalEntrepreneurship->comentario_resultado_evaluacion = $request->input('comentario_resultado_evaluacion');
		                $evalEntrepreneurship->save();

	                    foreach ($items as $item)
	                    {
	                        if($request->has("codigo_evaluacion_item_$item->codigo_item_evaluacion"))
	                        {
	                        	$choice = OpcionEvaluacionPregunta::find($request->input('codigo_evaluacion_item_'.$item->codigo_item_evaluacion));
	                        	if(!$choice instanceof OpcionEvaluacionPregunta) {
        							throw new \Exception(sprintf('%s:%s', 'EvaluacionEmprendimientoController update', "Recuperando opción evaluación pregunta"));
	                        	}

	                        	$evalItemEntrepreneurship = EvaluacionItemEmprendimiento::where('evaluacion_item_emprendimiento.codigo_resultado_evaluacion', $evalEntrepreneurship->codigo_resultado_evaluacion)->where('evaluacion_item_emprendimiento.codigo_item_evaluacion', $item->codigo_item_evaluacion)->first();

								if(!$evalItemEntrepreneurship instanceof EvaluacionItemEmprendimiento) {
									// Evaluation Item Entrepreneurship
		                            $evalItemEntrepreneurship = new EvaluacionItemEmprendimiento();
		                            $evalItemEntrepreneurship->codigo_resultado_evaluacion = $evalEntrepreneurship->codigo_resultado_evaluacion;
		                            $evalItemEntrepreneurship->codigo_estado = Estado::getState('active');
		                            $evalItemEntrepreneurship->codigo_item_evaluacion = $item->codigo_item_evaluacion;
								}

	                            $evalItemEntrepreneurship->puntaje_resul_eval_empren = $choice->valor_opc_eval_pregunta;
	                            $evalItemEntrepreneurship->valor_evaluacion_item = $choice->codigo_opc_eval_pregunta;
	                            $evalItemEntrepreneurship->save();
	                        }
	                    }

                     	// Set state evaluation
	                    AsignacionJurado::where('codigo_asignacion_jurado', $request->input('codigo_asignacion_jurado'))->update(['codigo_estado' => Estado::getState('evaluated')]);

	                    // Callback
						$evalEntrepreneurship->callback($userEntrepreneurship, $evalEntrepreneurship);

	                    // Prepare response
	                    $response = AsignacionJurado::buildEvaluation(AsignacionJurado::getDataEvaluation($userEntrepreneurship,$request->input('url_fase')));
	                    $response->success = true;
	                    $response->message = transtp('evaluations.success');

						// Commit Transaction
						DB::commit();
						return response()->json($response);

	                }catch(\Exception $e){
	                    DB::rollback();
	                    Log::error($e->getMessage());
	                    return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
	                }
	            }
	            return response()->json(['success' => false, 'errors' => $evalEntrepreneurship->errors]);
	        }
	        return response()->json(['success' => false, 'errors' => Lang::get('evaluation.change.assignment')]);
        }
        abort(404);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(Request $request, $id)
	{
        if ($request->ajax()) {
            // Decrypt src-params
            list($codigo_usuario) = TuProyecto::decryptSrcParams($request->input('seg_codigo_usuario'));
            if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
                abort(403);
            }

            $userEntrepreneurship = Usuario::find($codigo_usuario);
            if(!$userEntrepreneurship instanceof Usuario) {
                abort(404);
            }

            DB::beginTransaction();
            try {

				DB::rollback();
                // return response()->json(['success' => false, 'errors' => trans('app.exception')]);
                return response()->json(['success' => true, 'message' => transtp('evaluations.return')]);


	    		// Commit Transaction
				DB::commit();
				return response()->json(['success' => true]);

            }catch(\Exception $e){
                DB::rollback();
                Log::error($e->getMessage());
                return response()->json(['success' => false, 'errors' => trans('app.exception')]);
            }

       	}
        abort(404);
	}
}
