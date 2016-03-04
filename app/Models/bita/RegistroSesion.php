<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Session, Cookie, Config, Auth, Cache;

class RegistroSesion extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'bita.session';

	public static function sessionPrepare(Usuario $user)
	{	
		// Institution
		$institution = $user->institucion;

		// Compile style institution
   		Institucion::compileStyle($institution);

   		// Data prepare
   		RegistroSesion::dataPrepare($institution);
	}

	// Cookies prepare
	public static function dataPrepare(Institucion $institution)
	{
		// Cookies prepare
		if(!Cookie::has('_inst_slug') || Cookie::get('_inst_slug') != $institution->slug_institucion) {
			Cookie::queue(Cookie::forever('_inst_key', $institution->codigo_institucion));
			Cookie::queue(Cookie::forever('_inst_privacy', $institution->privacidad_institucion));
			Cookie::queue(Cookie::forever('_inst_slug', $institution->slug_institucion));
			Cookie::queue(Cookie::forever('_inst_name', $institution->nombre_institucion));
			Cookie::queue(Cookie::forever('_inst_img', Institucion::getLogo($institution->codigo_institucion)));

			// Social Links
			$social_links = Institucion::getSocialLinks($institution->codigo_institucion);
			Cookie::queue(Cookie::forever('_inst_facebook', $social_links->facebook ? $social_links->facebook : Config::get('tuproyecto.social_facebook')));
			Cookie::queue(Cookie::forever('_inst_twitter', $social_links->twitter ? $social_links->twitter : Config::get('tuproyecto.social_twitter')));
			Cookie::queue(Cookie::forever('_inst_youtube', $social_links->youtube ? $social_links->youtube : Config::get('tuproyecto.social_youtube')));
			
			// Institutions colors
			Cookie::queue(Cookie::forever('_inst_colors', Institucion::getColors()));
		}	
		// Auth user only used commetchat
		if(Auth::check()) {
			Cookie::queue(Cookie::forever('_user_id', Auth::user()->codigo_usuario));
		}
		
		// Session prepare
		Session::put('_inst_key', $institution->codigo_institucion);
		Session::put('_inst_privacy', $institution->privacidad_institucion);
		Session::put('_inst_confirm_email', $institution->validacion_correo);
		Session::put('_inst_init_state', $institution->codigo_estado_inicial);
		Session::put('_inst_slug', $institution->slug_institucion);
		Session::put('_inst_name', $institution->nombre_institucion);

		Session::put('_facebook_api_key', $institution->facebook_api_key);
		Session::put('_linkedin_api_key', $institution->linkedin_api_key);
        Session::put('_google_analytics', $institution->google_analytics);

        Session::put('_twitter_api_key', $institution->twitter_api_key);
        Session::put('_twitter_secret_key', $institution->twitter_secret_key);
	}

	public static function entrySteps()
	{
		// $cache = sprintf('_%s_%s_%s', 'requirements_middleware', RegistroSesion::getInstitution(), Auth::user()->codigo_usuario);
  //       if (Cache::has($cache)) {
  //           return Cache::get($cache);    
  //       }

  //       return Cache::rememberForever($cache, function() {

	        $query = PasoIngresoInstitucion::query();
	        $query->select("paso_ingreso_institucion.*");
	        // Paso usuario
	        $query->leftJoin('core.paso_usuario', function($join) {
	            $join->on('paso_ingreso_institucion.codigo_paso_ingreso', '=', 'paso_usuario.codigo_paso_ingreso')
	                ->on('paso_ingreso_institucion.codigo_institucion', '=', 'paso_usuario.codigo_institucion')
	                ->where('paso_usuario.codigo_usuario', '=', Auth::user()->codigo_usuario);
	        });
	        // Rol institucion
	        $query->join('core.rol_institucion', function($join) {
	            $join->on('paso_ingreso_institucion.codigo_institucion', '=', 'rol_institucion.codigo_institucion')
	                ->on('paso_ingreso_institucion.codigo_rol', '=', 'rol_institucion.codigo_rol');        
	     	});
	        // Usuario institucion
	        $query->join('core.usuario_institucion', function($join) {
	            $join->on('paso_ingreso_institucion.codigo_institucion', '=', 'usuario_institucion.codigo_institucion')
	                ->where('usuario_institucion.codigo_usuario', '=', Auth::user()->codigo_usuario);
	     	});
	        $query->where('paso_ingreso_institucion.codigo_institucion', RegistroSesion::getInstitution());
	        $query->where('paso_ingreso_institucion.codigo_estado', Estado::getState('active'));
	        $query->whereNull('paso_usuario.fecha_paso_usuario');

			$query->whereRaw("rol_to_array(usuario_institucion.rol_usuario_institucion)::integer[] @> ARRAY[paso_ingreso_institucion.codigo_rol]::integer[] = true");
			return $query->toSql();
			return $query->get();
        // });
	}

	public static function getInstitution() {
		return Session::get( '_inst_key', Cookie::get('_inst_key') );
	}

	public static function getInstitutionName() {
		return Session::get( '_inst_name', Cookie::get('_inst_name') );
	}

	public static function getInstitutionSlug() {
		return Session::get( '_inst_slug', Cookie::get('_inst_slug') );
	}

	public static function getPrivacy() {
		return Session::get( '_inst_privacy', Cookie::get('_inst_privacy') );
	}

	public static function getConfirmEmail() {
		return session('_inst_confirm_email', true);
	}

	public static function getInitState() {
		return Session::get( '_inst_init_state', Estado::getState('pending') );
	}

	public static function getFacebookApiKey() {
		return session('_facebook_api_key', config('tuproyecto.facebook_api_key'));
	}

	public static function getLinkedinApiKey() {
		return session('_linkedin_api_key', config('tuproyecto.linkedin_api_key'));
	}

	public static function getGoogleAnalytics() {
		return session('_google_analytics', config('tuproyecto.google_analytics'));
	}

    public static function getTwitterApiKey() {
    	return session('_twitter_api_key', config('services.twitter.client_id'));    
    }

    public static function getTwitterSecretKey() {
    	return session('_twitter_secret_key', config('services.twitter.client_secret'));
    }

    public static function getColors() {
		return Cookie::get('_inst_colors');
	}
}
