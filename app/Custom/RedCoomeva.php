<?php

namespace Custom;

use Artisaninweb\SoapWrapper\SoapWrapper;

use TuProyecto, SendEmail, Log, AWS;

use App\Usuario, App\Institucion, App\Curso;

class RedCoomeva
{
	public static function soapConsultarAsociadoVida(Usuario $user, SoapWrapper $soapWrapper)
	{
		$soapWrapper->add('RedCoomeva', function ($service) {
			$service->wsdl('https://secure.coomeva.com.co/WsAsociado/services/datosAsociadoVida?wsdl');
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
		if(is_null($user->tipo_identificacion_usuario) || empty($user->tipo_identificacion_usuario)) {
			throw new \Exception("No es posible recuperar tipo de identificacion {$user->tipo_identificacion_usuario}.");
		}

		if(is_null($user->identificacion_usuario) || empty($user->identificacion_usuario)) {
			throw new \Exception("No es posible recuperar número de identificacion {$user->identificacion_usuario}.");
		}

		// Valid identificacion_usuario
		$query = Usuario::query();
		$query->join('core.usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', Institucion::getInstitution('redcoo'));
        });
		$query->where('usuario.identificacion_usuario', $user->identificacion_usuario);
		$query->where('usuario.tipo_identificacion_usuario', $user->tipo_identificacion_usuario);
		$query->where('usuario.codigo_usuario', '!=', $user->codigo_usuario);
		$exist = $query->first();

		if($exist instanceof Usuario){
			return "Ya se encuentra registrado un tercero con este tipo y número de identificación.";
		}

		// Usuario institucion
		$userinstitution = $user->institucion;

		// Estados suministrador por redcoomeva
		$response = self::soapConsultarAsociadoVida($user, $soapWrapper);
		if(isset($response->estado) && in_array($response->estado, [10, 11])) {
			$userinstitution->usuario_asociado = true;
			$userinstitution->save();
		}

		return 'OK';
	}

	/**
	 * Verify account.
	 */
	public static function verifyaccount(Usuario $user, SoapWrapper $soapWrapper)
	{
		$response = new \stdClass();
		$response->success = true;
		$response->message = null;
		$response->button = null;
		$response->link = null;

		try {
			// Evaluate status
			$soapResponse = self::soapConsultarAsociadoVida($user, $soapWrapper);
			if($soapResponse->codRetornoWS) {
				if(isset($soapResponse->estado) && in_array($soapResponse->estado, [10, 11])) {
					if(!$soapResponse->email || empty($soapResponse->email)) {
						$soapResponse->message = "Para conectar tu cuenta de <b>RED COOMEVA</b> con tu afiliación a la <b>COOPERATIVA COOMEVA</b> es necesario que tengas una dirección de correo electrónico en el registro de la cooperativa. En este momento no encontramos ninguna cuenta de correo electrónico vinculada a tu afiliación. Por favor ingresa al siguiente enlace y actualiza tu correo electrónico y teléfono celular.";
						$response->link = "http://pasaporte.coomeva.com.co/pasaporte-web/";
					}else{
						$response->message = "Para conectar tu cuenta de <b>RED COOMEVA</b> con tu afiliación a la <b>COOPERATIVA COOMEVA</b> hemos enviado un correo electrónico a la dirección <b>".strtolower($soapResponse->email)."</b>. Si ya no tienes acceso a la cuenta de correo electrónico a la que fue enviado el correo de activación, debes actualizar tu correo electrónico y teléfono celular en el siguiente enlace y realizar de nuevo esta acción.";
						$response->link = "http://pasaporte.coomeva.com.co/pasaporte-web/";
						$response->button = "REENVIAR MENSAJE DE CONFIRMACIÓN";

						// Mail verification
						$data = [];
						$data['_subject'] = 'Verificación cuenta';
						$data['_template'] = 'emails.custom.redcoo.verification';
						$data['_to'] = strtolower($soapResponse->email);
						$data['_to_name'] = $user->nombre_usuario;

						$data['_url_action'] = route('verify.account.mail', ['email' => TuProyecto::encryptSrcParams([$user->codigo_usuario])]);
						SendEmail::notification($data);

						Log::info(sprintf('%s:%s', 'Movil usuario', $user->movil_usuario));
						// SMS verification
						if( $user->movil_usuario ) {
							Log::info(sprintf('%s:%s', 'Enviando a', "+57 $user->movil_usuario"));

							$sns = AWS::createClient('sns');
					        $args = [
					            "SenderID" => 'RedCoomeva',
					            "SMSType" => 'Transactional',
					            "Message" => 'Verificar tu cuenta es fácil - simplemente inicia sesión y haz clic en el siguiente enlace '.route('verify.account.mail', ['email' => TuProyecto::encryptSrcParams([$user->codigo_usuario])]),
					            "PhoneNumber" => "+57 $user->movil_usuario"
					        ];
					        $sns->publish($args);
				       }
					}
				}else{
					$response->message = "Estas registrado en la <b>COOPERATIVA COOMEVA</b> y puedes tener acceso a todas las funciones de la plataforma, pero necesitamos que te contactes con la cooperativa para validar el estado de tu cuenta, una vez confirmes que todo esta en orden por favor intenta realizar esta acción de nuevo.";
				}
			}else{
				$response->message = "Esta acción esta habilitada únicamente para usuarios asociados a la <b>COOPERATIVA COOMEVA</b>. Si quieres tener acceso a esta acción y a los beneficios que te ofrece ser asociado haz click en el siguiente enlace.";
				$response->link = "https://secure.coomeva.com.co/digautogestion/vinculacion/";
			}
		}catch(\Exception $e) {
			Log::error(sprintf('%s:%s', 'RedCoomeva verifyaccount', $e->getMessage()));

			$response->success = false;
			$response->button = "INTERTARLO DE NUEVO";
			$response->message = "No hemos podido consultar la información de tu registro en la base de datos de la <b>COOPERATIVA COOMEVA</b>, puedes intentarlo de nuevo.";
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
