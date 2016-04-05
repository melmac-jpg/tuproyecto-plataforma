<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use TuProyecto;

use Validator, DB, Input, Auth;

use App\Estado;

class GrupoUsuario extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.grupo_usuario';

	public $timestamps = false;

	public $incrementing = false;
 
   	public function isValid($data)
	{
		$rules = array(
			'nombre_usuario' => 'required|max:250',
			'primer_apellido_persona' => 'required|max:250',
			'email' => 'required|email',
			'codigo_usuario' => 'required'
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public function isValidTeam($data)
	{
		$rules = array(
			'codigo_usuario' => 'required'
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function getUsersTeamGroup()
   	{
   		$users = [];
   		if(Input::has('codigo_usuario')) {
			$query = GrupoUsuario::query();
			$query->select('grupo_usuario.codigo_usuario as owner','grupo_usuario.codigo_usuario as codigo_usuario','grupo_usuario.codigo_rol_usuario_grupo_insti','administracion_grupo_usuario','fecha_hora_grupo_usuario','imagen_usuario','nombre_usuario','nombre_rol_usuario_grupo','nombre_ciudad','nombre_pais','url_entidad', 'grupo_usuario.seg_codigo_usuario');

			$query->join('core.entidad', 'grupo_usuario.codigo_usuario', '=', 'entidad.codigo_usuario');	
			$query->join('seguridad.usuario', 'grupo_usuario.seg_codigo_usuario', '=', 'usuario.codigo_usuario');
			$query->leftjoin('core.rol_usuario_grupo_insti', 'grupo_usuario.codigo_rol_usuario_grupo_insti', '=', 'rol_usuario_grupo_insti.codigo_rol_usuario_grupo_insti');
			$query->leftjoin('core.rol_usuario_grupo', 'rol_usuario_grupo_insti.codigo_rol_usuario_grupo', '=', 'rol_usuario_grupo.codigo_rol_usuario_grupo');

			// City / Country
			$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
			$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

			// Decrypt src-params
			list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('codigo_usuario'));
			if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
				App::abort(403);
			}

			$query->where('grupo_usuario.codigo_usuario', $codigo_usuario);
			$query->where('grupo_usuario.codigo_estado', Estado::getState('active'));

			// Get count posts 
			$total_entries = $query->count();

			// Get posts
			$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

			if(count($data) > 0) {
				foreach ($data as $usersTeams) {
					$users[] = GrupoUsuario::buildUserTeam($usersTeams);
				}
			}

			$response = new \stdClass();
			$response->total_entries = $total_entries;
			$response->items = $users;
	   		return $response;
		}
		return $users;
   	}

	/**
	 * Build UserTeam.
	 */
   	public static function buildUserTeam($userTeam)
   	{
		$object = new \stdClass();
		$object->nombre_usuario = $userTeam->nombre_usuario;
		$object->imagen_usuario = $userTeam->imagen_usuario;
		$object->nombre_rol_usuario_grupo = $userTeam->nombre_rol_usuario_grupo;
		$object->nombre_ciudad = $userTeam->nombre_ciudad;
		$object->nombre_pais = $userTeam->nombre_pais;
		$object->url_entidad = $userTeam->url_entidad;
		
		$object->codigo_usuario = TuProyecto::encryptSrcParams([$userTeam->codigo_usuario]);
		$object->seg_codigo_usuario = $userTeam->seg_codigo_usuario;

		$object->owner = (Auth::check() && in_array(Auth::user()->codigo_usuario, [$userTeam->owner])) ? true : false;
		return $object;
   	}


	public static function removeUserGroup($user, $userTeam) {
        return GrupoUsuario::select('grupo_usuario.*')
            ->where('codigo_usuario', '=', $user)
            ->where('seg_codigo_usuario', '=', $userTeam)
            ->first();
    }

  //   public static function addJoinGroup($project)
  //  	{
		// // Verify User Group
		// $userGroup = GrupoUsuario::where('codigo_proyecto', $project->codigo_proyecto)->where('codigo_usuario', Auth::user()->codigo_usuario)->first();
		// if ($userGroup instanceof GrupoUsuario ) {
		// 	GrupoUsuario::where('codigo_proyecto', $userGroup->codigo_proyecto)->where('codigo_usuario', Auth::user()->codigo_usuario)
		// 	->update(['codigo_estado' => Estado::getState('active')]);
		// }else{
		// 	$groupProject = new GrupoUsuario;
		// 	$groupProject->codigo_proyecto = $project->codigo_proyecto;
  //           $groupProject->codigo_usuario = Auth::user()->codigo_usuario;
  //           $groupProject->codigo_estado = Estado::getState('active');
  //           $groupProject->save();
		// }
  //  	}

  //  	public static function cancelJoinGroup($project){
  //  		// Set removed grupo proyecto
		// GrupoUsuario::where('codigo_usuario', Auth::user()->codigo_usuario)->where('codigo_proyecto', $project->codigo_proyecto)
		// 	->update(['codigo_estado' => Estado::getState('removed')]);
  //  	}
}
