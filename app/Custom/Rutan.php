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
	{//codigo_evaluacion_item_259
		switch ($codigo_evaluacion_emprendimiento) {
			case '28':
				switch ($data['codigo_evaluacion_item_259']) {
					case 608: //ideacion
						Log::info('ideacion');
						$name_imail = 'Ideación';
						break;
					case 609: //preincubacion
						$name_imail = 'Preincubación';
						break;
					case 611: //incubacion
						$name_imail = 'Incubación';
						break;
					case 612: //aceleracoin
						$name_imail = 'Aceleración';
						break;
					case 613: //consolidacion
						$name_imail = 'Consolidación';
						break;
					case 619: //no aplica por edad
						$name_imail = 'No aplica por edad';
						break;
					case 620: //no aplica ciudad residencia
						$name_imail = 'No aplica por ciudad de residencia';
						break;
					case 621: //sin base tecnológica
						$name_imail = 'Sin base tecnológica';
						break;
					default:
						return;
				}
				/*\Artisan::queue('reports:convocatoriarutan', [
					'user' => \Auth::user()->codigo_usuario,
					'institution' => session('institution')->codigo_institucion,
					'program' => 634
				  ]);
				break;
				*/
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
					//'user' 		 => $user->nombre_usuario,
					'name_imail' => $name_imail,
					'project' => $user_project

				] ])
			->log('activitylog.assign.notification');
		return;
	}

}
