<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use TuProyecto;

use Validator, DB, Input;

use App\Estado;

class GrupoProyecto extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.grupo_proyecto';

	public $timestamps = false;

	public $incrementing = false;

	public static function getUsersTeamProject()
   	{
   		$users = [];
   		if(Input::has('project')) {
			$query = GrupoProyecto::query();
			$query->select(DB::raw("(COALESCE(nombre_usuario, '') || ' ' || COALESCE(primer_apellido_usuario, '')) as nombre_usuario"),'grupo_proyecto.codigo_usuario',
				'grupo_proyecto.codigo_proyecto','proyecto.nombre_proyecto','usuario.imagen_usuario');
			$query->join('core.proyecto', 'grupo_proyecto.codigo_proyecto', '=', 'proyecto.codigo_proyecto');	
			$query->join('seguridad.usuario', 'grupo_proyecto.codigo_usuario', '=', 'usuario.codigo_usuario');

			$query->where('grupo_proyecto.codigo_proyecto', Input::get('project'));
			$query->where('grupo_proyecto.codigo_estado', Estado::getState('active'));
			$data = $query->get();

			if(count($data) > 0) {
				foreach ($data as $item) {
					$user = new \stdClass();
					$user->codigo_usuario = $item->codigo_usuario;
					$user->codigo_proyecto = TuProyecto::encryptSrcParams([$item->codigo_proyecto]);
					$user->nombre_usuario = $item->nombre_usuario;
					$user->nombre_proyecto = $item->nombre_proyecto;
					$user->imagen_usuario = $item->imagen_usuario;	
					$users[] = $user;				
				}
			}	
		}
		return $users;
   	}

   	public function isValid($data)
	{
		$rules = array(
			'nombre_usuario' => 'required|max:250',
			'apellido_usuario' => 'required|max:250',
			'correo_electronico' => 'required|email',
			'codigo_proyecto' => 'required'
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function removeUserGroup($user, $project){

        return GrupoProyecto::select('grupo_proyecto.*')
            ->where('codigo_usuario', '=', $user)
            ->where('codigo_proyecto', '=', $project)
            ->first();
    }
}
