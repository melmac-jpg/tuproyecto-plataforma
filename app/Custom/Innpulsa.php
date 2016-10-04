<?php

namespace Custom;

use TuProyecto;

use Auth, Log, DB, URL, SendEmail, Lang;

use App\Usuario, App\Encuesta;

class Innpulsa
{
	public static $challenge = 49;

    public static $challenge_reto1 = 113;

   	/**
	 * Custom actions send mail challenge.
	 *
	 */
   	public function notificationChallenge($job, $dataUser)
   	{
   		//Data User
   		$user = Usuario::find($dataUser['codigo_usuario']);
   		try
   		{
			// Mail notification
			$data = [];
			$data['_subject'] = Lang::get('innpulsa.mail.subject');
	        $data['_template'] = 'emails.custom.innpulsa.notificationChallenge';
			$data['_url_user_action'] = $user->getProfileUrl();
			$data['_name_user_action'] = $user->nombre_usuario;
			$data['_to'] = $user->correo_electronico;
			$data['_to_name'] = $user->nombre_usuario;
			$data['_inst'] = $dataUser['codigo_institucion'];
			SendEmail::notification($data);

			// Delete Job
			$job->delete();

		}catch(\Exception $e){
			Log::error(sprintf('%s:%s', 'Innpulsa notification', $e->getMessage()));
        }
	}

	/**
	 * Custom data report.
	 *
	 */
}
