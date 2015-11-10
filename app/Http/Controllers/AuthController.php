<?php

namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Request, Redirect, View, Auth, Input, Lang, Response, App;

use App\Usuario, App\Institucion, App\UsuarioInstitucion, App\RegistroSesion, App\Estado, App\Credencial, App\TipoCredencial;

class AuthController extends Controller {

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
		if (Auth::check()) {
			return Redirect::route('home');
		}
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
		if (Auth::check()) {
			return Redirect::route('home');
		}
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
				$userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario, RegistroSesion::getInstitution());
				if($userInstitution instanceof UsuarioInstitucion) {
					if( !in_array($userInstitution->codigo_estado, [Estado::getState('locked'), Estado::getState('inactive')]) ) {
						if(Auth::attempt($userdata)) {
				   		    return Redirect::intended('home');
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
		if (Auth::check()) {
			return Redirect::route('home');
		}
		return View::make('public.login.register');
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
	public function LoginTwitter()
	{
		try{
		    $token = Input::get('oauth_token');
		    $verify = Input::get('oauth_verifier');
		    $tw = OAuth::consumer('Twitter');

		    // If code is provided get user data and sign in
		    if (!empty($token) && !empty($verify))
		    {
		        $token = $tw->requestAccessToken($token, $verify);
		        // Send a request with it
		        $result = json_decode( $tw->request( 'account/verify_credentials.json' ), true );

		        if(isset($result['id'])) {
			        $data['tipo_credencial'] = 'twitter';
			        $data['credencial'] = $result['id'];
		        	$data['nombre_usuario'] = $result['name'];
		        	$data['primer_apellido_usuario'] = '-';
		        	$data['nickname_usuario'] = isset($result['screen_name']) ? $result['screen_name'] : '';
		        	$data['imagen_usuario'] = isset($result['profile_image_url']) ? $result['profile_image_url'] : '';
		        	$data['biografia_usuario'] = isset($result['description']) ? $result['description'] : '';

		        	$result = $this->socialAuth($data);
		        	if(isset($result['success']) && $result['success'] == true) {
		   		    	return Redirect::intended($result['redirect']);
		        	}
					Log::error($result);
					return Redirect::to('login')->with(['login_open' => 'data-openauto', 'login_error' => $result['errors']]);	
		        }
    			App::abort(500);
		    }
	        // Redirect to twitter login url
	        $reqToken = $tw->requestRequestToken();
	        $url = $tw->getAuthorizationUri(array('oauth_token' => $reqToken->getRequestToken()));
	        return Redirect::to( (string) $url );
		}catch(\Exception $e){
			Log::error($e->getMessage());
			return Response::json(['success' => false, 'errors' => Lang::get('app.exception')]);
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
	      	$credential->codigo_institucion = $user->codigo_institucion;
	      	$credential->codigo_tipo_credencial = TipoCredencial::getType($data['tipo_credencial']);
	      	$credential->codigo_usuario = $user->codigo_usuario;
	      	$credential->codigo_estado = Estado::getState('active');
	      	$credential->credencial = $data['credencial'];
	      	$credential->save();
		}

  	  	// User institution
      	$userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario, RegistroSesion::getInstitution());
		if($userInstitution instanceof UsuarioInstitucion) {
			if( !in_array($userInstitution->codigo_estado, [Estado::getState('locked'), Estado::getState('inactive')]) ) {
  				Auth::loginUsingId($userInstitution->codigo_usuario);
				return ['success' => true, 'codigo_credencial' => $credential->codigo_credencial, 'redirect' => 'home'];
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
		return Redirect::to(RegistroSesion::getInstitutionSlug());
	}

	public function language($lang)
    {
   		$_lang = Cookie::forever('_lang', $lang);
		return Redirect::route('home')->withCookie($_lang);
    }

	public function authintegrate()
	{
		if(Input::has('codigo_usuario')) {
			Auth::loginUsingId(Input::get('codigo_usuario'));
			if(Input::has('action_integrate')){
				return Redirect::route(Input::get('action_integrate'));
			}
			return Redirect::route('muro.index');
		}else{
			return Redirect::away("http://redemprendedoresbavaria.net");
		}
	}
}
