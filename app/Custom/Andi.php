<?php

namespace Custom;

use Artisaninweb\SoapWrapper\SoapWrapper;

use TuProyecto, SendEmail, Log, AWS;

use App\Usuario, App\Institucion, App\Curso;

class Andi
{

   	/**
	 * Custom actions register user.
	 */
	public static function register(Usuario $user, SoapWrapper $soapWrapper)
	{
		// Usuario institucion
		$userinstitution = $user->institucion;

		// Estados suministrador por redcoomeva
		$response = self::soapConsultarAsociadoVida($user, $soapWrapper);
		if($response->codRetornoWS) {
			$userinstitution->usuario_asociado = true;
			$userinstitution->save();
		}

		return 'OK';
	}

	/**
	 * Verify account.
	 */
	public static function verifyaccount(Usuario $user)
	{
		$response = new \stdClass();
		$response->success = true;
		$response->message = null;
		$response->button = null;
		$response->link = null;

		try {
			// Evaluate status			
			$response->message = "Para postularte como miembro de la ANDI del futuro te invitamos a postularte en el siguiente link.";
			$response->link = "http://andidelfuturo.com/convocatoria/aplicacion-andi-del-futuro";
			
		}catch(\Exception $e) {
			Log::error(sprintf('%s:%s', 'ANDI del futuro verifyaccount', $e->getMessage()));

			$response->success = false;
			$response->button = "INTERTARLO DE NUEVO";
			$response->message = "No hemos podido consultar la información de tu registro en la base de datos de la ANDI del futuro, puedes intentarlo de nuevo.";
		} finally {
			return $response;
		}
	}

   	/**
	 * Custom actions verify acount.
	 */
	public static function verify(Usuario $user) {
		$user->attachRole(39);
	}

   	/**
	 * Custom evaluate subscription.
	 */
	public static function subscription($request, Usuario $user) {
		$response = new \stdClass();
		$response->success = false;

		if(in_array($request->segment(1), ['aprende'])) {
			$course = Curso::getCourseUrl($request->segment(4));
			if($course->curso_gratis) {
				$response->success = true;
				return $response;
			}
		}

		if( $user->hasRole('asociado') ){
			$response->success = true;
		}
		
		return $response;
	}
}
