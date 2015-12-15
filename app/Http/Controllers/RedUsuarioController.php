<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto, SendEmail;

use  Response, Auth, App, Input, DB, Lang, URL, Log, Redirect;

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
				$state_friendship = null;
				switch ($request->state_friendship) {
				    case 'invitation':
				    	RedUsuario::invitationFriendship($user);
				    	$state_friendship = 'waiting_answer';
				        break;

			        case 'pending_confirm':
			        	if ($request->has('cancel_friendship')) {
			        		RedUsuario::cancelFriendship($user);
				    		$state_friendship = 'invitation';

			        	}else{
			        		RedUsuario::confirmFriendship($user, Auth::user()->codigo_usuario);
				    		$state_friendship = 'friend';
			        	}
			        	break;

			        case 'friend':
			        	RedUsuario::cancelFriendship($user);
				    	$state_friendship = 'invitation';
			        break;

				}
				// Commit Transaction
				DB::commit();
				return response()->json(['success' => true, 'state_friendship' => $state_friendship]);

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
            $user = Usuario::find($seg_codigo_usuario);
            if(!$user instanceof Usuario) {
                abort(404);
            }
			
            // Validate user update network
            DB::beginTransaction();
            try {
                // Set removed network
				DB::statement("UPDATE core.red_usuario SET codigo_estado = ".Estado::getState('removed')."
					WHERE (codigo_usuario = ".Auth::user()->codigo_usuario." AND seg_codigo_usuario = {$user->codigo_usuario}) OR 
							(codigo_usuario = {$user->codigo_usuario} AND seg_codigo_usuario = ".Auth::user()->codigo_usuario.")");
        		
        		DB::commit();
                return response()->json(['success' => true, 'state_friendship' => 'invitation']);
            }catch(\Exception $e){
                DB::rollback();
                Log::error($e->getMessage());
                return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
            }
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
			
			RedUsuario::confirmFriendship($user,$seg_user->codigo_usuario);
        	Auth::loginUsingId($seg_user->codigo_usuario);
			return Redirect::route('usuario.nickname.tab', ['nickname' => $user->nickname_usuario, 'tab'=>'muro']);

		}catch(\Exception $e){
    		Log::error($e->getMessage());
    		return Redirect::route('home');
		}
	}

}
