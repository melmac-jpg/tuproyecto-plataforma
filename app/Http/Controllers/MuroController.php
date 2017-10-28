<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Auth, Input, Validator, DB, App, Queue, Log, Lang, Entrust;

use TuProyecto, MetaData, SendEmail;

use App\Muro, App\Estado, App\Modulo, App\MuroInstitucion, App\RegistroSesion, App\Canal, App\CategoriaCanal;

class MuroController extends Controller {

    /**
     * Instantiate a new MuroController instance.
     */
    public function __construct()
    {
    	if (App::environment('local')) {
    		$this->middleware('react', ['only' => ['index']]);
    	}
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index(Request $request)
	{
		if (App::environment('local')) {

			$channel['channels'] = Canal::getChannels()->toArray();
			$channel['categories'] = CategoriaCanal::getCategories()->toArray();
			return view('layout.document.layout', compact('channel'));
		}

		if ($request->ajax()) {
	        return response()->json(Muro::search());
		}
		$data = Muro::getGlobalData();
		return view('core/wall/wall', $data);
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
	public function store(Request $request)
	{
		if ($request->ajax()) {
	        if(Auth::user()->codigo_estado != Estado::getState('active')){
				App::abort(403);
			}

			$data = Input::all();
			$muro = new Muro;
			if ($muro->isValid($data)) {

				DB::beginTransaction();
	        	try {
					// Wall
					$muro->fill($data);
					$muro->texto_muro = strip_tags(trim($muro->texto_muro),'<br><a>');
					$muro->visibilidad_muro = Muro::getVisibility('public');
					$muro->codigo_modulo = Modulo::getModule('wall');
					$muro->codigo_estado = Estado::getState('active');
		   			$muro->codigo_usuario = Auth::user()->codigo_usuario;

		   			// Channel
		   			if(Input::has('url_canal')) {
		   				$channel = Canal::where('url_canal', Input::get('url_canal'))->where('canal.codigo_institucion', RegistroSesion::getInstitution())->first();
		   				if(!$channel instanceof Canal) {
		   					throw new \Exception("No existe canal ".Input::get('url_canal'));
		   				}
		   				$muro->codigo_canal = $channel->codigo_canal;
		   			}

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
						Queue::push('App\Muro@notification', ['codigo_muro' => $muro->codigo_muro, 'codigo_institucion' => RegistroSesion::getInstitution()]);
		   			}

					// Commit Transaction
					DB::commit();
					return response()->json($response);
				}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
		            return response()->json(['success' => false, 'errors' => trans('app.exception')]);
				}
			}
            return response()->json(['success' => false, 'errors' => $muro->errors]);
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
	public function destroy(Request $request, $id)
	{
		if ($request->ajax()) {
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
	            return response()->json(['success' => true]);
			}catch(\Exception $e){
				DB::rollback();
				Log::error($e->getMessage());
	            return response()->json(['success' => false, 'errors' => trans('app.exception')]);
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
	            return response()->json(['success' => false, 'errors' => trans('app.exception')]);
			}
		}
    	App::abort(404);
	}
}
