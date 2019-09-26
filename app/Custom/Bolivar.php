<?php


namespace App\Custom;


use App\Entidad;
use App\Usuario;
use SendEmail;

class Bolivar
{
	public static $survey_emprende_2020 = 110;

	public static function sendMailEndApplication($user) {

		$entity = Entidad::where('codigo_usuario', '=', $user->codigo_usuario)->first();
		$userCreator = Usuario::find($entity->seg_codigo_usuario);

		// Send notification
		$data = [];
		$data['_template'] = 'emails.user.callregister';
		$data['_inst'] = 38;
		$data['_subject'] = ' ¡Gracias por inscribirte a Emprende País!';
		$data['_to'] = $userCreator->correo_electronico;
		$data['_to_name'] = ucwords(strtolower($userCreator->nombre_usuario));

		SendEmail::notification($data);
	}

}
