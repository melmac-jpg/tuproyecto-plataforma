<?php

namespace Custom;

use TuProyecto;

use Auth, Log, DB, URL;

use App\Encuesta, App\Usuario, App\UsuarioInstitucion, App\UsuarioEncuesta, App\RegistroSesion;

class UniSabana
{
	public static $register = 57;

   	/**
	 * Custom actions insert register terpel.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function register(Encuesta $survey, $request)
	{
		// Prepare data user
		$data = [];
		$data['correo_electronico'] =  isset($request['pregunta_1553']) ? trim($request['pregunta_1553']) :'';
		$data['nombre_usuario'] =  isset($request['pregunta_1550']) ? trim($request['pregunta_1550']) :'';
		$data['primer_apellido_persona'] =  isset($request['pregunta_1551']) ? trim($request['pregunta_1551']) :'';
		$data['segundo_apellido_persona'] =  isset($request['pregunta_1574']) ? trim($request['pregunta_1574']) :'';


		$user = Usuario::getUserMail($data['correo_electronico']);
		if($user instanceof Usuario) {
			// Validate user
			$userSurvey = UsuarioEncuesta::where('codigo_encuesta', '=', $survey->codigo_encuesta)->where('codigo_usuario', '=', $user->codigo_usuario)->first();
			if($userSurvey instanceof UsuarioEncuesta) {
				return "Ya se encuentra registrado un usuario con este correo electrónico.";
			}

			// Validate usuario institucon
			$userInstitution = UsuarioInstitucion::where('codigo_usuario', '=', $user->codigo_usuario)->where('codigo_institucion', '=', RegistroSesion::getInstitution())->first();
			if($userInstitution instanceof UsuarioInstitucion) {
				return "Ya se encuentra registrado un usuario con este correo electrónico.";
			}
		}else{
			$user = Usuario::store($data);
		}
		return $user;
	}
}
