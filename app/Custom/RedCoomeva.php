<?php

namespace Custom;

use Artisaninweb\SoapWrapper\SoapWrapper;

use App\Usuario, App\Institucion;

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

		// Estados suministrador por redcoomeva
		$response = self::soapConsultarAsociadoVida($user, $soapWrapper);
		if(isset($response->estado) && in_array($response->estado, [10, 11])) {
			$user->usuario_asociado = true;
			$user->save();
		}

		return 'OK';
	}

	/**
	 * Verify account.
	 */
	public static function verifyaccount(Usuario $user, SoapWrapper $soapWrapper)
	{
		$message = null;
		try {
			//Prepare message
			$message = "Esta acción está habilitada para usuarios con pasaporte COOMEVA. Si quieres tener acceso a esta acción y a los beneficios que te ofrece el pasaporte COOMEVA haz click en el siguiente enlace";

			// Evaluate status
			$response = self::soapConsultarAsociadoVida($user, $soapWrapper);
			if($response->codRetornoWS) {



				if(isset($response->estado) && in_array($response->estado, [10, 11])) {
					// $message = 'asdasd';
				}
			}
		}catch(\Exception $e){
			$message = "Ocurrio un error";
		} finally {
			return $message;
		}
	}
}
