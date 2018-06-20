<?php

namespace Custom;

use Artisaninweb\SoapWrapper\SoapWrapper;

use TuProyecto, SendEmail, Log, AWS;

use App\Usuario, App\Institucion, App\Curso;

class Andi
{
	public static function soapConsultarAsociadoVida(Usuario $user, SoapWrapper $soapWrapper)
	{
		$context = stream_context_create([
			// set some SSL/TLS specific options
			'ssl' => [
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true
			]
		]);
		$soapWrapper->add('RedCoomeva', function ($service) use($context) {
			$service->wsdl('https://secure.coomeva.com.co/WsAsociado/services/datosAsociadoVida?wsdl')
			->options([ 'stream_context' => $context ]);
		});

		// Without classmap
		$response = $soapWrapper->call('RedCoomeva.consultarAsociadoVida', [
			// 'identificacion' => '31264675',
			// 'identificacion' => '94412240',
			// 'identificacion' => '1023878024',
			'identificacion' => $user->identificacion_usuario,
			'tipDocumento' => $user->tipo_identificacion_usuario
		]);
	
		return $response;
	}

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
			
			$response->message = "Para verificar tu cuenta te invitamos a compartirnos tus datos para que un asesor te contacte y puedas aprovechar este y otros beneficios.";
			$response->link = "https://secure.coomeva.com.co/digautogestion/vinculacion/";
			
		}catch(\Exception $e) {
			Log::error(sprintf('%s:%s', 'RedCoomeva verifyaccount', $e->getMessage()));

			$response->success = false;
			$response->button = "INTERTARLO DE NUEVO";
			$response->message = "No hemos podido consultar la información de tu registro en la base de datos de la Coomeva, puedes intentarlo de nuevo.";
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
