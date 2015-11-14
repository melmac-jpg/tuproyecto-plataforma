<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Request, Response, View, Auth, Input, Validator, DB, App, Queue, Log, Lang;

use TuProyecto, MetaData;

use App\Muro, App\Estado, App\Modulo, App\MuroInstitucion, App\RegistroSesion;

class MuroController extends Controller {

    /**
     * Instantiate a new MuroController instance.
     */
    public function __construct()
    {
        // $query = App\AceptacionTerminos::query();
        // $query->join('param.version_terminos', 'aceptacion_terminos.codigo_version_terminos', '=', 'version_terminos.codigo_version_terminos');        
        // $query->join('param.terminos_condiciones', function($join) {
        //     $join->on('version_terminos.codigo_terminos_condiciones', '=', 'terminos_condiciones.codigo_terminos_condiciones')
        //         ->on('terminos_condiciones.version_actual_terminos', '=', 'version_terminos.numero_version_terminos');
        // });
        // $query->where('aceptacion_terminos.codigo_usuario_institucion', 61803);
        // $query->where('terminos_condiciones.codigo_estado', Estado::getState('active'));
        // $terms = $query->lists('tipo_terminos')->toArray();
        // if(in_array(App\TerminosCondiciones::getTypeTerms('terms'), $terms) && in_array(App\TerminosCondiciones::getTypeTerms('privacy'), $terms)){
        // 	echo 'Encontradodsssss <br/>';
        // }

        // var_dump(session('_acceptance_terms'));
        // die();

        $this->middleware('auth');
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if (Request::ajax()) {
			return Response::json(Muro::search());
		}
		$data = Muro::getGlobalData();
		return View::make('core/wall/wall', $data);
	}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		//
	}


	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store()
	{
		if (Request::ajax()) {
	        if(Auth::user()->codigo_estado != Estado::getState('active')){
				App::abort(403);	
			}

			$data = Input::all();
			$muro = new Muro;
			if ($muro->isValid($data)) {

				DB::beginTransaction();
	        	try {
					// Foro
					$muro->fill($data);
					$muro->texto_muro = strip_tags(trim($muro->texto_muro),'<br><a>');
					$muro->visibilidad_muro = Muro::getVisibility('public');
					$muro->codigo_modulo = Modulo::getModule('wall');
					$muro->codigo_estado = Estado::getState('active');
		   			$muro->codigo_usuario = Auth::user()->codigo_usuario;

		   			if(Input::has('srcparams-user')) {
   						// Decrypt src-params
						list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('srcparams-user'));
						if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
							App::abort(403);
						}	
						if(Auth::user()->codigo_usuario !== $codigo_usuario) {
				   			$muro->codigo_modulo = Modulo::getModule('users');
				   			$muro->codigo_recurso_modulo = $codigo_usuario;
				   		}
					}

		   			$muro->fecha_muro = date('Y-m-d');
		   			$muro->hora_muro = date('H:i:s');
		   			$muro->save();

		   			$wallInstitution = new MuroInstitucion;
		   			$wallInstitution->codigo_muro = $muro->codigo_muro;
		   			$wallInstitution->codigo_institucion = RegistroSesion::getInstitution();
					$wallInstitution->codigo_estado = Estado::getState('active');
		   			$wallInstitution->save();

		   			// Gamification (Replace for gamification Likes)
		   			// PuntoUsuario::gamification('muro.gestion.crear', Estado::getState('active'), Auth::user()->codigo_usuario, $muro->codigo_muro);

		   			// Prepare response
					$response = Muro::buildPosts(Muro::getPosts($muro->codigo_muro));
					$response->success = true;

		   			// Mail notification
		   			if($muro->codigo_modulo === Modulo::getModule('users') && Auth::user()->codigo_usuario !== $codigo_usuario) {
						Queue::push('App\Muro@notification', ['codigo_muro' => $muro->codigo_muro]);
		   			}

					// Commit Transaction
					DB::commit();
					return Response::json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
				}
			}
			return Response::json(array('success' => false, 'errors' => $muro->errors));
		}
    	App::abort(404);
	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		//
	}


	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		//
	}


	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		//
	}


	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		if (Request::ajax()) {
			DB::beginTransaction();
			try {
				$muro = Muro::find($id);
				if(!$muro instanceof Muro) {
					throw new Exception("Error Processing Request");
				}
				if(Auth::user()->codigo_usuario == $muro->codigo_usuario){
					// Set removed state
					$muro->codigo_estado = Estado::getState('removed');
					$muro->save();

					// Gamification (Replace for gamification Likes) (remove points)
		   			// PuntoUsuario::gamification('muro.gestion.crear', Estado::getState('removed'), Auth::user()->codigo_usuario, $muro->codigo_muro);

					// Commit Transaction
					DB::commit();
				}else{
					DB::rollback();
				}
				return Response::json(array('success' => true));
			}catch(\Exception $e){
				DB::rollback();
				Log::error($e->getMessage());
				return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
			}
		}
    	App::abort(404);
	}

	/**
	 * Display preview metadata.
	 *
	 * @return Response
	 */
	public function metadata()
	{
		if (Request::ajax()) {
			try {
				// Validate URL
				$data = Input::all();
				if(Input::has('url')) {
					// Remove HTML tags from a string
					$data['url'] = strip_tags(Input::get('url'));
				}

				$validator = Validator::make($data, array('url' => 'required|url'));
				if (!$validator->passes()) {
		            throw new Exception($validator->errors());
		        }

	     		$meta = new MetaData(trim($data['url']));
				$meta->parse();
				$metaData = $meta->finalize();
				$metaData->success = true;
				return Response::json($metaData);
			}catch(\Exception $e){
				Log::warning($e->getMessage());
				return Response::json(array('success' => $e->getMessage()));
			}
		}
    	App::abort(404);
	}
}
