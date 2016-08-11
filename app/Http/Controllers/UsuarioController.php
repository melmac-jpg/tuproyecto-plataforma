<?php

namespace App\Http\Controllers;

use App\Http\Requests;

use App\Http\Controllers\Controller;

use TuProyecto;

use Request, Redirect, View, Response, Auth, App, Input, DB, Lang, Session, Validator, Log, Cache, Config;

use App\Usuario, App\RegistroSesion, App\Estado, App\UsuarioInstitucion, App\RolUsuarioInstitucion, App\RolInstitucion, App\Persona, App\Entidad, App\DatoEntidad, App\ClaseEmprendimiento, App\PrivacidadContenido, App\Rol;

class UsuarioController extends Controller {

    /**
     * Instantiate a new UsuarioController instance.
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['deactivation', 'store', 'showUrl', 'confirmAccount', 'verifyEmail']]);
        $this->middleware('intended', ['only' => ['showUrl']]);
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Request::ajax()) {
			return response()->json(Usuario::getDataUsers());
        }
        return view('core.user.main');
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
		$data = Input::all();
		$user = new Usuario;

		// Basic data validate
		if ($user->isValid($data)) {
			// Advanced data validation
			$validator = Validator::make(Input::all(), array(
				'password' => 'required|alpha_num|min:8|confirmed'
			));

			if($validator->fails()) {
        		return Redirect::to('register')->with('register_open', 'data-openauto')->withErrors($validator->errors())->withInput();
			}

			try{
				$user = Usuario::store(Input::all());
				if(RegistroSesion::getConfirmEmail()) {
					Usuario::sendConfirmacionEmail($user);
				}
			}catch(\Exception $e){
				Log::error($e->getMessage());
				return Redirect::to('register')->with('register_open', 'data-openauto')->withErrors(Lang::get('app.exception'))->withInput();
			}
			// Login User
        	Auth::loginUsingId($user->codigo_usuario);
			return Redirect::intended(RegistroSesion::getInstitutionHome());
		}
		return Redirect::to('register')->with('register_open', 'data-openauto')->withErrors($user->errors)->withInput();
	}

	/**
	 * Verify Email
	 *
	 * @return Response
	 */
	public function verifyEmail()
	{
		if (Request::ajax()) {

			try {
				if(Input::has('email'))
				{
					$user = Usuario::getUserMail(Input::get('email'));
					$person = Persona::where('codigo_usuario', $user->codigo_usuario)->first();
					
					if(!$person instanceof Persona) {
		    			App::abort(404);
					}

					if($user instanceof Usuario) {
						return Response::json(['success' => true, 'labelname' => $user->nombre_usuario, 'labellastname' => $person->primer_apellido_persona ]);
					}
					return Response::json(['success' => false]);
				}
				return Response::json(['success' => false, 'errors' => 'email no valido']);
			}catch(\Exception $e){
				Log::error($e->getMessage());
				return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
			}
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
		if (Request::ajax()) {
			// Decrypt src-params
			list($codigo_usuario) = TuProyecto::decryptSrcParams($id);
			if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
				App::abort(403);
			}

			$user = Usuario::find($codigo_usuario);
			if(!$user instanceof Usuario) {
    			App::abort(404);
			}

			$data = Input::all();

			if($user->tipo_usuario == Usuario::typeUser('person')){
				$person = Persona::where('codigo_usuario', $user->codigo_usuario)->first();
				if(!$person instanceof Persona) {
	    			App::abort(404);
				}
				$validateUser = $user->isValidUpdate($data);
			}else{
				$validateUser = $user->isValidEntity($data);
			}

			if ($validateUser) {

				// Validate user update
				if(Auth::user()->codigo_usuario === $user->codigo_usuario) {
					DB::beginTransaction();
		        	try {
						$user->fill($data);
						$userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario);
						
						// Role user institution
						if(Input::has('view')) {
							switch (Input::get('view')) {
								case 'rol':
									$roles = [];

									foreach(RolInstitucion::getRoles() as $rol) {
										if(Input::has("rol_$rol->id")){
											// Add role
											$roles[] = $rol->id;
											$user->attachRole($rol);
										}else{
											// Remove role
											$user->detachRole($rol);
										}
									}
									
									// Update roles
									$userInstitution->rol_usuario_institucion = json_encode($roles);
									// $userInstitution->codigo_concepto_institucion = Input::get('codigo_concepto_institucion');
									$userInstitution->save();
								default:
									break;
							} 
						}
			   			$user->save();

						if($user->tipo_usuario == Usuario::typeUser('entity')){

							$exitEmail = Usuario::getUserMail(Input::get('email'));

							if(!$exitEmail instanceof Usuario){

								// Add new user contact
				            	$data = [];
				            	$data['nombre_usuario'] = Input::get('nombre_usuario_contacto');
				            	$data['primer_apellido_persona'] = Input::get('primer_apellido_persona');
				            	$data['segundo_apellido_persona']= Input::get('segundo_apellido_persona');
				            	$data['genero_persona']= Input::get('genero_persona');
				            	$data['correo_electronico'] = Input::get('email');

				            	$usercontact = Usuario::store($data);

				            	$newcontact = $usercontact->codigo_usuario;
							}else{
								$newcontact = $exitEmail->codigo_usuario;
							}

			            	Entidad::where('seg_codigo_usuario', '=', $user->codigo_usuario)
							->update(['seg_codigo_usuario' => $newcontact ]);
			            	
							Entidad::where('codigo_usuario', '=', $user->codigo_usuario)
							->update(['codigo_clase_empre_insti' => Input::get('codigo_clase_empre_insti'), 'codigo_categoria_clase_espacio' => Input::get('codigo_categoria_clase_espacio') ]);
							
				   		}else{
				   			$person->fill($data);
							$person->save();
				   		}

						// Prepare response
						$response = Usuario::buildUser(Usuario::getDataUser($user->nickname_usuario));
						$response->success = true;
						$response->redirect = url(RegistroSesion::getInstitutionHome());

						if(Input::has('checkaccount') && Input::get('checkaccount')) {
							$userInstitution->codigo_estado = Estado::getState('active');
							$userInstitution->save();

							Session::put('_user_status', $userInstitution->codigo_estado);
						}

						// Actions
						if(Input::has('view')) {
							switch (Input::get('view')) {
								case 'rol':
									// Remove cache Requirements Middleware
									Cache::forget( sprintf('_%s_%s_s', 'requirements_middleware', $userInstitution->codigo_institucion, $user->codigo_usuario) );
								default:
									break;	
							}
						}

						// Commit Transaction
						DB::commit();
			   			return Response::json($response);
					}catch(\Exception $e){
					    DB::rollback();
						Log::error($e->getMessage());
						return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
					}
				}
				App::abort(403);
			}
			return Response::json(['success' => false, 'errors' => $user->errors]);
		}
    	App::abort(404);
	}

	/**
	 * Return view confirmdeactivation account .
	 *
	 * @return Response
	 */
	public function confirmdeactivation()
	{
		return View::make('core/user/confirmdeactivation');
	}

	/**
	 * Return view deactivation account .
	 *
	 * @return Response
	 */
	public function deactivation()
	{
		return View::make('core/user/deactivation');
	}

	/**
	 * Return view .
	 *
	 * @return Response
	 */
	public function confirm()
	{
		return View::make('core/middleware/confirm');
	}


	/**
	 * Send confirmation mail message.
	 *
	 * @return Response
	 */
	public function sendMailConfirmation()
	{
		if (Request::ajax()) {
        	try {
        		$user = Usuario::getUserMail(Input::get('correo_electronico'));
        		if( !$user instanceof Usuario || ($user instanceof Usuario && $user->codigo_usuario == Auth::user()->codigo_usuario) ) {
	        		if(!$user instanceof Usuario) {
	        			$user = Auth::user();
	        		}
	        		$user->correo_electronico = Input::get('correo_electronico');
	        		$user->save();

	        		// Send mail confirmation
					Usuario::sendConfirmacionEmail($user);
		   			return Response::json(['success' => true, 'message' => Lang::get('app.confirm.mail.success', ['mail' => $user->correo_electronico])]);
        		}
	   			return Response::json(['success' => false, 'errors' => Lang::get('validation.unique', ['attribute' => 'Correo electronico'])]);
			}catch(\Exception $e){
			    DB::rollback();
				Log::error($e->getMessage());
				return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
			}
		}
    	App::abort(404);
	}

	/**
	 * Send confirmation account mail message.
	 *
	 * @return Response
	 */
	public function confirmAccount()
	{
		$user = Usuario::getUserMail(Input::get('email'));
		if(!$user instanceof Usuario) {
			App::abort(404);
		}

		DB::beginTransaction();
		try {
			if($user->codigo_estado == Estado::getState('confirm')) {
				// Set active state user
				$user->codigo_estado = Estado::getState('active');
				$user->save();

				// Commit Transaction
				DB::commit();

				// Login user
				Auth::loginUsingId($user->codigo_usuario);
			}
			return redirect()->intended(RegistroSesion::getInstitutionHome());
		}catch(\Exception $e){
			DB::rollback();
			Log::error($e->getMessage());
			abort(500);
		}
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		// Decrypt src-params
		list($codigo_usuario) = TuProyecto::decryptSrcParams($id);
		if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
			App::abort(403);
		}
        $user = Usuario::find($codigo_usuario);
        if(!$user instanceof Usuario) {
            abort(404);
        }

        $userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario);
        // Validate user update Cancel Account
        if(in_array(Auth::user()->codigo_usuario, [$userInstitution->codigo_usuario])) {
            DB::beginTransaction();
            try {

                // Update Mentoring institution
                UsuarioInstitucion::where('codigo_usuario_institucion', $userInstitution->codigo_usuario_institucion )->where('codigo_institucion', RegistroSesion::getInstitution())
                    ->update(['codigo_estado' => Estado::getState('removed')]); 

                DB::commit();
                Auth::logout();
                return redirect('deactivation');
            }catch(\Exception $e){
                DB::rollback();
                Log::error($e->getMessage());
                return response()->json(['success' => false, 'errors' => Lang::get('app.exception')]);
            }
        }
        abort(403);
	}

	/**
	 * Display the resource from url.
	 *
	 * @param  String  $nickname
	 * @return Response
	 */
	public function showUrl($id, $tab = null)
	{
		// Type encrypt params
		switch (Input::has('type')) {
		    case 'encrypt':
				// Decrypt src-params
				list($codigo_usuario) = TuProyecto::decryptSrcParams($id);
				if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
					App::abort(403);
		 		}
		 		$user = Usuario::select('usuario.*', 'persona.*')
		 		->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario')
		 		->where('usuario.codigo_usuario', '=', $codigo_usuario)
		 		->first();
		        break;
		    default:
				$user = Usuario::getDataUser($id);
				break;	
		}
		
		if(!$user instanceof Usuario) {
            App::abort(404);
		}

		if (Request::ajax()) {
			return Response::json( Usuario::buildUser($user) );
		}
		return View::make('core/user/main');
	}
}
