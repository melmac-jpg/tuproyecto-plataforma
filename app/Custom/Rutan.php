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

}
