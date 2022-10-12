<?php

namespace App\Custom;

use Illuminate\Support\Collection;

use TuProyecto;

use Auth, Log, DB, URL, SendEmail, Lang, DateTime;

use App\Usuario,
    App\Encuesta,
    App\UsuarioEncuesta;

class Rutan
{
	public static $program_ruta_del_emprendimiento = 249;
	public static $codigo_evaluacion_emprendimiento_rutan = 28;

    public static function validFirstRutaEmprendimiento(UsuarioEncuesta $userSurvey, $request)
	{
		$response = new \stdClass();
		$response->success = true;

		// Get user entity
		$query = Usuario::query();
		$query->select(
            'entidad.codigo_entidad',
            'entidad.codigo_usuario',
            'entidad.codigo_clase_empre_insti'
        );
		$query->join('core.entidad', 'usuario.codigo_usuario', '=', 'entidad.codigo_usuario');
		$query->where('usuario.codigo_usuario', $userSurvey->codigo_usuario);
		$user = $query->first();

		if(!$user instanceof Usuario) {
			$response->success = false;
			$response->data = trans('app.exception');
			return $response;
		}
        
		// Validacion inconsistencia empresa, pagina 3
		if(isset($request['current_page']) && $request['current_page'] == 3) {
			if($user->codigo_clase_empre_insti == 60) { // es proyecto?
                if($request['pregunta_6044_opcion'] == 12261){
                    $response->success = false;
                    $response->data = "Usted está registrando datos de una empresa, sin embargo, 
                        su registro se realizó con un proyecto. Por favor validar.";
                    return $response;
                }
			}
		}

		return $response;
	}

	public static function notificationsOfEvaluation(int $codigo_evaluacion_emprendimiento, $data, $user_project)
	{
		switch ($codigo_evaluacion_emprendimiento) {
			case '28':
				switch ($data['codigo_evaluacion_item_259']) {
					case 608: //ideacion
						Log::info("ideacion");
						$emprendedor = self::getUser($user_project->codigo_usuario);
						$info = [];
						$info['to_name'] = $emprendedor['nombre_usuario'] . ' 🧠⚡️';
						$info['to'] = $emprendedor['correo_electronico'];
						$info['subject'] = Lang::get('rutan.evaluation.notification.ideacion.subject');
						$info['template'] = 'Ideacion';
						$name_imail = 'Ideación';
						self::sendNotification($info);
						break;
					case 609: //preincubacion
						Log::info("preincubacion");
						$emprendedor = self::getUser($user_project->codigo_usuario);
						$info = [];
						$info['to_name'] = $emprendedor['nombre_usuario'] . ' 🧠⚡️';
						$info['to'] = $emprendedor['correo_electronico'];
						$info['subject'] = Lang::get('rutan.evaluation.notification.preincubacion.subject');
						$info['template'] = 'Preincubacion';
						self::sendNotification($info);
						$name_imail = 'Preincubación';
						break;
					case 611: //incubacion
						$emprendedor = self::getUser($user_project->codigo_usuario);
						$info = [];
						$info['to_name'] = $emprendedor['nombre_usuario'] . ' 🧠⚡️';
						$info['to'] = $emprendedor['correo_electronico'];
						$info['subject'] = Lang::get('rutan.evaluation.notification.incubacion.subject');
						$info['template'] = 'Incubacion';
						self::sendNotification($info);
						$name_imail = 'Incubación';
						break;
					case 612: //aceleracion
						$emprendedor = self::getUser($user_project->codigo_usuario);
						$info = [];
						$info['to_name'] = $emprendedor['nombre_usuario'] . ' 🧠⚡️';
						$info['to'] = $emprendedor['correo_electronico'];
						$info['subject'] = Lang::get('rutan.evaluation.notification.aceleracion.subject');
						$info['template'] = 'Aceleracion';
						self::sendNotification($info);
						$name_imail = 'Aceleración';
						break;
					case 613: //consolidacion
						$emprendedor = self::getUser($user_project->codigo_usuario);
						$info = [];
						$info['to_name'] = $emprendedor['nombre_usuario'] . ' 🧠⚡️';
						$info['to'] = $emprendedor['correo_electronico'];
						$info['subject'] = Lang::get('rutan.evaluation.notification.consolidacion.subject');
						$info['template'] = 'Consolidacion';
						self::sendNotification($info);
						$name_imail = 'Consolidación';
						break;
					case 619: //no aplica por edad
						$emprendedor = self::getUser($user_project->codigo_usuario);
						$info = [];
						$info['to_name'] = $emprendedor['nombre_usuario'] . ' 🧠⚡️';
						$info['to'] = $emprendedor['correo_electronico'];
						$info['subject'] = Lang::get('rutan.evaluation.notification.edad.subject');
						$info['template'] = 'Edad';
						self::sendNotification($info);
						$name_imail = 'No aplica por edad';
						break;
					case 620: //no aplica ciudad residencia
						$emprendedor = self::getUser($user_project->codigo_usuario);
						$info = [];
						$info['to_name'] = $emprendedor['nombre_usuario'] . ' 🧠⚡️';
						$info['to'] = $emprendedor['correo_electronico'];
						$info['subject'] = Lang::get('rutan.evaluation.notification.ciudad.subject');
						$info['template'] = 'Ciudad';
						self::sendNotification($info);
						$name_imail = 'No aplica por ciudad de residencia';
						break;
					case 621: //sin base tecnológica
						$emprendedor = self::getUser($user_project->codigo_usuario);
						$info = [];
						$info['to'] = $emprendedor['correo_electronico'];
						$info['subject'] = Lang::get('rutan.evaluation.notification.sin_base_tecnologica.subject');
						$info['template'] = 'BaseTecnologica';
						self::sendNotification($info);
						$name_imail = 'Sin base tecnológica';
						break;
					default:
						return;
				}
			break;
			default:
				return;
		}

		$user = Usuario::find(\Auth::user()->codigo_usuario);
		if(!$user instanceof Usuario) {
			throw new \Exception("Error recuperando reporte registros convocatoria ".\Auth::user()->codigo_usuario);
		}

		activity()
			->performedOn($user)
			->withProperties([
				'attributes' => [
					'name_email' => $name_imail,
					'project' => $user_project->nombre_usuario

				] ])
			->log('activitylog.assign.notification');
		return;
	}


	public static function sendNotification($info)
	{
		// User Mail Notification
		$data = [];
		$data['_subject'] = $info['subject'];
		$data['_template'] = 'emails.project.evaluation.notification'.$info['template'];
		$data['_to'] = $info['to'];
		$data['_to_name'] = $info['to_name'];
		SendEmail::notification($data);

		return;
	}

	private static function getUser(int $codigo_usuario)
	{
		$query = Usuario::select('usuario1.*')
			->join('core.entidad', 'entidad.codigo_usuario', '=', 'usuario.codigo_usuario')
			->join('core.persona', 'persona.codigo_usuario', '=', 'entidad.seg_codigo_usuario')
			->join('seguridad.usuario as usuario1', 'usuario1.codigo_usuario', '=', 'persona.codigo_usuario')
			->where('usuario.codigo_usuario', $codigo_usuario);
		return $data = $query->first();
	}

}
