<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Session, Request, Redirect, View, Auth, Input, Lang, Response, App, Log, Socialite, TuProyecto, URL;

use App\Usuario, App\Institucion, App\UsuarioInstitucion, App\RegistroSesion, App\Estado, App\Credencial, App\TipoCredencial, App\TipoConcepto;

class AuthController extends Controller {

    /**
     * Create a new authentication controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest', ['except' => ['logOut', 'profileEntity', 'IdentitySwitch', 'profilePerson']]);
    }

	/*
	|--------------------------------------------------------------------------
	| Auth Controller
	|--------------------------------------------------------------------------
	|
	| Controller auth users.
	|
	*/
	public function show($slug)
	{
		$institution = Institucion::getInstitutionSlug($slug);
		if($institution instanceof Institucion) {
			// Compile style institution
			Institucion::compileStyleLanding($institution);

	   		// Data prepare
	   		RegistroSesion::dataPrepare($institution);

			$data = Institucion::getLandingData($institution);
			return View::make('public.landing.landing', $data);
		}
		App::abort(404);
	}

	/**
	 * Used to start session with email and password.
	 */
	public function login()
	{
		if (Request::isMethod('post')) {
		    $user = Usuario::getUserMail(Input::get('correo_electronico'));
			if(!$user instanceof Usuario) {
	        	return Redirect::to('login')->with('login_open', 'data-openauto')->with('login_error', 'No existe una cuenta con el correo electronico asociado')->withInput();
			}
			// Login data
			$userdata = ['correo_electronico' => $user->correo_electronico, 'password' => Input::get('password')];
			$data = ['login_open' => 'data-openauto', 'login_error' => Lang::get('app.valid.login')];

			// User institution validate
			$userInstitution = null;
			if (Auth::validate($userdata)) {
				$userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario);
				if($userInstitution instanceof UsuarioInstitucion) {
					if( !in_array($userInstitution->codigo_estado, [Estado::getState('locked'), Estado::getState('inactive')]) ) {

						if(Auth::attempt($userdata)) {
				   		    return Redirect::intended(RegistroSesion::getInstitutionHome());
				       	}
		       			return Redirect::to('login')->with($data)->withInput();
					}
					$data['login_error'] = Lang::get('app.error.user.locked');
					return Redirect::to('login')->with($data)->withInput();
				}
				$data['login_error'] = Lang::get('app.error.userinstitution');
				return Redirect::to('login')->with($data)->withInput();
			}
			return Redirect::to('login')->with($data)->withInput();
		}elseif (Request::isMethod('get')) {
			return View::make('public.login.login');
		}
	}

	/**
	 * Used to start session with email and password.
	 */
	public function register()
	{
        $institution = Institucion::findOrFail(RegistroSesion::getInstitution());
        $type = '';
        if(Input::has('type')){
        	$type = Input::get('type');
        }
		return View::make('public.login.register', ['institution' => $institution, 'type' => $type]);
	}

	/**
	 * Used to start session with Linkedin and Facebook.
	 */
	public function LoginSocial()
	{
		if (Request::ajax()) {
            try{
            	return Response::json( $this->socialAuth(Input::all()) );
			}catch(\Exception $e){
				Log::error($e->getMessage());
				return Response::json(array('success' => false, 'errors' => Lang::get('app.exception')));
			}
		}
		App::abort(404);
	}

	/**
	 * Used to start session with Twitter.
	 */
	public function loginTwitter()
	{
		try{
		    // If code is provided get user data and sign in
		    if (!empty(Input::get('oauth_token')) && !empty(Input::get('oauth_verifier')))
		    {
		    	$user = Socialite::with('twitter')->user();  
		        if(is_object($user) && isset($user->id)) {
					$data['tipo_credencial'] = 'twitter';
			        $data['credencial'] = $user->id;
		        	$data['nombre_usuario'] = $user->name;
		        	$data['primer_apellido_persona'] = '-';
		        	$data['nickname_usuario'] = $user->nickname ?: '';
		        	$data['imagen_usuario'] = $user->user['profile_image_url'] ?: '';
		        	$data['biografia_usuario'] = $user->user['description'] ?: '';
		        	$data['typeuser'] = Input::get('typeuser');
		        
		        	$user = $this->socialAuth($data);
		        	if(isset($user['success']) && $user['success'] == true) {
		   		    	return redirect()->intended(RegistroSesion::getInstitutionHome());
	        		}
	        		Log::error($user);
	   		    	return redirect()->route('login')->with(['login_error' => $user['errors']]);
		        }
    			App::abort(500);
		    }
	        // Redirect to twitter login url
    		return Socialite::driver('twitter')->redirect();

		}catch(\Exception $e){
			Log::error($e->getMessage());
			return back()->withErrors(Lang::get('app.exception'));
		}
	}

	/**
	 * Used to start session with Twitter, Linkedin and Facebook.
	 */
	public function socialAuth($data)
	{
		$states = Institucion::getStateValidation(RegistroSesion::getInstitution());
    	// Evaluate credencial
     	$credential = Credencial::where('credencial', '=', $data['credencial'])
          	->where('codigo_tipo_credencial', '=', TipoCredencial::getType($data['tipo_credencial']))
          	->first();	            
		// Credential
		if(!$credential instanceof Credencial) {
          	// Get user
			$user = Usuario::getUserMail(isset($data['correo_electronico']) ? $data['correo_electronico']: '');
			if(!$user instanceof Usuario) {
        		$user = Usuario::store($data);
				// Different state depending on whether the mail is empty && valid requiere validation confirm email
				if(empty($user->correo_electronico) && RegistroSesion::getConfirmEmail()) {
					$user->codigo_estado = Estado::getState('confirm');
				}
				// Nickname twitter default
				if( (TipoCredencial::getType($data['tipo_credencial']) == TipoCredencial::getType('twitter')) && (isset($data['nickname_usuario'])) ) {
					if(!Usuario::getUser($data['nickname_usuario']) instanceof Usuario){
						$user->nickname_usuario = $data['nickname_usuario'];
					}
				}
				$user->save();
            }
		}else{
			$user = Usuario::find($credential->codigo_usuario);
		}

		// Evaluate credencial
     	$credential = Credencial::where('credencial', '=', $data['credencial'])
          	->where('codigo_tipo_credencial', '=', TipoCredencial::getType($data['tipo_credencial']))
			->where('codigo_institucion', '=', RegistroSesion::getInstitution())
          	->first();
		if(!$credential instanceof Credencial) {
	        $credential = new Credencial();
	      	$credential->codigo_institucion = RegistroSesion::getInstitution();
	      	$credential->codigo_tipo_credencial = TipoCredencial::getType($data['tipo_credencial']);
	      	$credential->codigo_usuario = $user->codigo_usuario;
	      	$credential->codigo_estado = Estado::getState('active');
	      	$credential->credencial = $data['credencial'];
	      	$credential->save();
		}

  	  	// User institution
      	$userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario);
		if($userInstitution instanceof UsuarioInstitucion) {
			if( !in_array($userInstitution->codigo_estado, [Estado::getState('locked'), Estado::getState('inactive')]) ) {
  				Auth::loginUsingId($userInstitution->codigo_usuario);
				return ['success' => true, 'codigo_credencial' => $credential->codigo_credencial, 'redirect' => session('url.intended', url(RegistroSesion::getInstitutionHome()))];
			}
  			return ['success' => false, 'errors' => Lang::get('app.error.user.locked')];
		}
  		return ['success' => false, 'errors' => Lang::get('app.error.userinstitution')];
	}

	/**
	 * Validation Email
	 *
	 * @return Response
	 */
	public function validateEmail()
	{
		if (Request::ajax()) {
			try {
				if(Input::has('correo_electronico'))
				{
					$user = Usuario::getUserMail(Input::get('correo_electronico'));
					if($user instanceof Usuario) {
						$userInstitution = UsuarioInstitucion::where('codigo_usuario', '=', $user->codigo_usuario)->where('codigo_institucion', '=', RegistroSesion::getInstitution())->first();
						if($userInstitution instanceof UsuarioInstitucion){
							return Response::json(['success' => true, 'isvalid' => true, 'isjoin' => true, 'labelbtn' => Lang::get('app.login')]);
						}
						return Response::json(['success' => true, 'isvalid' => true, 'isjoin' => false, 'message' => Lang::get('user.join.login'), 'labelbtn' => Lang::get('app.login.join')]);
					}
					return Response::json(['success' => true, 'isvalid' => false, 'labelbtn' => Lang::get('app.login')]);
				}
				return Response::json(['success' => true, 'isvalid' => false, 'labelbtn' => Lang::get('app.login')]);
			}catch(\Exception $e){
				Log::error($e->getMessage());
				return Response::json(['success' => false, 'errors' => Lang::get('app.exception'), 'labelbtn' => Lang::get('app.login')]);
			}
		}
    	App::abort(404);
	}

	public function logOut()
	{
		Auth::logout();
		return Redirect::route('home');
	}

	public function language($lang)
    {
   		$_lang = Cookie::forever('_lang', $lang);
		return Redirect::route('home')->withCookie($_lang);
    }

	/**
	 * Return view .
	 *
	 * @return Response
	 */
	public function profilePerson()
	{	
		$data = [];
		$data['userInstitution'] = UsuarioInstitucion::getUserInstitution(Auth::user()->codigo_usuario);
		$data['birthdate'] = Auth::user()->getDateBirth();

		return View::make('core/middleware/pendingprofile', $data);
	}

	/**
	 * Return view .
	 *
	 * @return Response
	 */
	public function profileEntity()
	{	
		
		$data = [];
		$data['userInstitution'] = UsuarioInstitucion::getUserInstitution(Auth::user()->codigo_usuario);

		return View::make('core/middleware/pendingprofileentity', $data);
	}

	/**
	 * Validation Identity User
	 *
	 * @return Response
	 */
	public function IdentitySwitch()
	{
		if (Request::ajax()) {
			try {
				// Decrypt src-params
                // list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('srcparams'));
                // if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
                //     App::abort(403);
                // }
                
				Auth::loginUsingId(Input::get('srcparams'));
		         
				return Response::json(['success' => true]);

			}catch(\Exception $e){
				Log::error($e->getMessage());
				return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
			}
		}
    	App::abort(404);
	}

}
