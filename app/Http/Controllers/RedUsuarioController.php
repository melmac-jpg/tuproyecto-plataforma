<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto, SendEmail;

use  Response, Auth, App, Input, DB, Lang, URL, Log;

use App\RedUsuario, App\Usuario, App\RegistroSesion, App\Estado;

class RedUsuarioController extends Controller {
    
    /**
     * Instantiate a new RedUsuarioController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['confirm']]);
    }
	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index(Request $request)
	{
		if($request->ajax()) {
            if($request->has('user')) {
            	// Decrypt src-params
                list($codigo_usuario) = TuProyecto::decryptSrcParams($request->user);
                if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
                    App::abort(403);
                }
                $user = Usuario::find($codigo_usuario);
                if(!$user instanceof Usuario) {
                    abort(404);
                }
                return response()->json(RedUsuario::getNetworkUsers($user->codigo_usuario));
            }
        }
        abort(404);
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
		// 
	}


	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show(Request $request, $id)
	{
		// 
  //   	if($request->ajax()) {
		// 	// Decrypt src-params
		// 	list($codigo_usuario) = TuProyecto::decryptSrcParams($id);
		// 	if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
		// 		App::abort(403);
		// 	}
		// 	$userNetwork = RedUsuario::where('seg_codigo_usuario', $codigo_usuario)->where('codigo_usuario', Auth::user()->codigo_usuario)->first();
		//    	// Prepare response
		// 	$response = new \stdClass();
		// 	if($userNetwork instanceof RedUsuario){
		// 		$response = RedUsuario::buildUserNetwork($userNetwork);
		// 	}
		// 	$response->success = true;
		// 	return response()->json($response);
		// }
  //   	App::abort(404);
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
	public function update(Request $request, $id)
	{
		if($request->ajax()) {
			// Decrypt src-params
			list($codigo_usuario) = TuProyecto::decryptSrcParams($id);
			if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
				App::abort(403);
			}

			$user = Usuario::find($codigo_usuario);
			if(!$user instanceof Usuario) {
				App::abort(404);
			}

			DB::beginTransaction();
			try {

				// User Network
				$dataUserNetwork = RedUsuario::where('seg_codigo_usuario', $user->codigo_usuario)->where('codigo_usuario', Auth::user()->codigo_usuario)->first();
				if ($dataUserNetwork instanceof RedUsuario ) {
					RedUsuario::where('seg_codigo_usuario', $dataUserNetwork->seg_codigo_usuario)->where('codigo_usuario', Auth::user()->codigo_usuario)
					->update(['codigo_estado' => Estado::getState('confirm')]);
				}else{
					$userNetwork = new RedUsuario;
					$userNetwork->seg_codigo_usuario = $user->codigo_usuario;
					$userNetwork->codigo_usuario = Auth::user()->codigo_usuario;
					$userNetwork->codigo_institucion = RegistroSesion::getInstitution();
					$userNetwork->codigo_estado = Estado::getState('confirm');
					$userNetwork->fecha_red_usuario = date('Y-m-d');
		   			$userNetwork->hora_red_usuario = date('H:i:s');
		   			$userNetwork->save();
				}

			    DB::rollback();
				return 'vamos bien';


				// Mail notification
			    $data = [];
			    $data['_subject'] = Lang::get('user.mail.network.user.subject', ['user' => Auth::user()->getName()]);
			    $data['_template'] = 'emails.user.confirmusernetwork';

			    $data['confirm'] = Lang::get('user.mail.network.user.confirm');

			    $data['_url_user_action'] = URL::route('usuario.nickname', ['nickname' => Auth::user()->nickname_usuario], false);
			    $data['_name_user_action'] = Auth::user()->nombre_usuario;
			    $data['_image_user'] = Auth::user()->imagen_usuario;

			    $data['_to'] = $user->correo_electronico;
			    $data['_institution'] = $user->codigo_institucion;

		    	$data['_url_confirm'] = URL::route('usuario.confirmacion.confirmar',['seg' => TuProyecto::encryptSrcParams([$user->codigo_usuario]),'u' => TuProyecto::encryptSrcParams([Auth::user()->codigo_usuario])], false);
	        	$data['_to_name'] = $user->getName();

			   	SendEmail::notification($data);

				// Commit Transaction
				DB::commit();
				return response()->json(['success' => true, 'codigo_estado' => Estado::getState('confirm')]);

			}catch(\Exception $e){
			    DB::rollback();
				Log::error($e->getMessage());
				return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
			}
		}
		App::abort(404);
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
            // Decrypt src-params
            list($seg_codigo_usuario) = TuProyecto::decryptSrcParams($id);
            if(!$seg_codigo_usuario || !is_numeric($seg_codigo_usuario)) {
                abort(403);
            }
            $seg_user = Usuario::find($seg_codigo_usuario);
            if(!$seg_user instanceof Usuario) {
                abort(404);
            }

            // User Network
			$dataUserNetwork = RedUsuario::where('seg_codigo_usuario', $seg_user->codigo_usuario)->where('codigo_usuario', Auth::user()->codigo_usuario)->first();

			if (!$dataUserNetwork instanceof RedUsuario ) {
				abort(404);
			}
			
            // Validate user update network
            if(Auth::user()->codigo_usuario == $dataUserNetwork->codigo_usuario) {
                DB::beginTransaction();
                try {
                    // Set removed network
                    RedUsuario::where('seg_codigo_usuario', '=', $dataUserNetwork->seg_codigo_usuario)
                        ->update(['codigo_estado' => Estado::getState('removed')]);

                    DB::commit();
                    return response()->json(['success' => true]);
                }catch(\Exception $e){
                    DB::rollback();
                    Log::error($e->getMessage());
                    return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
                }
            }
            abort(403);
        }
        abort(404);
    }

	/**
	 * Confirm invitation to user network.
	 *
	 * @return Response
	 */
	public function confirm()
	{
		try{
  			// Decrypt src-params
			list($seg_usuario) = TuProyecto::decryptSrcParams(Input::get('seg'));
			if(!$seg_usuario || !is_numeric($seg_usuario)) {
				App::abort(403);
			}

			list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('u'));
			if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
				App::abort(403);
			}

			$seg_user = Usuario::find($seg_usuario);
	        if(!$seg_user instanceof Usuario) {
				App::abort(403);
			}

			$user = Usuario::find($codigo_usuario);
	        if(!$user instanceof Usuario) {
				App::abort(403);
			}

			$network_user = RedUsuario::where('seg_codigo_usuario', $seg_user->codigo_usuario)->where('codigo_usuario', $user->codigo_usuario)->first();
			if($network_user instanceof RedUsuario) {
				RedUsuario::where('seg_codigo_usuario', $network_user->seg_codigo_usuario)->where('codigo_usuario', $network_user->codigo_usuario)
					->update(['codigo_estado' => Estado::getState('active')]);
			}
        	Auth::loginUsingId($network_user->seg_codigo_usuario);
			return Redirect::route('usuario.nickname', ['nickname' => $seg_user->nickname_usuario]);

		}catch(\Exception $e){
    		Log::error($e->getMessage());
    		return Redirect::route('home');
		}
	}

}
