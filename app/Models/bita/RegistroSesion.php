<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use Session, Cookie, Config;

class RegistroSesion extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'bita.registro_sesion';

   	protected $primaryKey = 'codigo_registro_sesion';

   	public $timestamps = false;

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
		return Session::get( '_inst_confirm_email', true );
	}

	public static function getInitState() {
		return Session::get( '_inst_init_state', Estado::getState('pending') );
	}

	public static function getFacebookApiKey() {
		return Session::get( '_facebook_api_key', Config::get('tuproyecto.facebook_api_key') );
	}

	public static function getLinkedinApiKey() {
		return Session::get( '_linkedin_api_key', Config::get('tuproyecto.linkedin_api_key') );
	}

	public static function getGoogleAnalytics() {
		return Session::get( '_google_analytics', Config::get('tuproyecto.google_analytics') );
	}

    public static function getTwitterApiKey() {
        return Session::get( '_twitter_api_key', Config::get('tuproyecto.twitter_api_key') );
    }

    public static function getTwitterSecretKey() {
        return Session::get( '_twitter_secret_key', Config::get('tuproyecto.twitter_secret_key') );
    }

    public static function getColors() {
		return Cookie::get('_inst_colors');
	}
}
