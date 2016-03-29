<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use TuProyecto;

use Validator, DB, Input, Auth;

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
 
   	public function isValid($data)
	{
		$rules = array(
			'nombre_usuario' => 'required|max:250',
			'primer_apellido_persona' => 'required|max:250',
			'email' => 'required|email',
			'codigo_proyecto' => 'required'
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
			'codigo_proyecto' => 'required'
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function getUsersTeamProject()
   	{
   		$users = [];
   		if(Input::has('codigo_proyecto')) {
			$query = GrupoProyecto::query();
			$query->select('proyecto.codigo_usuario as owner','grupo_proyecto.codigo_usuario', 'nombre_ciudad', 'nombre_pais', 'nickname_usuario', 'nombre_rol_proyecto',
				'grupo_proyecto.codigo_proyecto','proyecto.nombre_proyecto','usuario.imagen_usuario', DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario"));

			$query->join('core.proyecto', 'grupo_proyecto.codigo_proyecto', '=', 'proyecto.codigo_proyecto');	
			$query->join('seguridad.usuario', 'grupo_proyecto.codigo_usuario', '=', 'usuario.codigo_usuario');
			$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');
			$query->leftjoin('core.rol_proyecto', 'grupo_proyecto.codigo_rol_proyecto', '=', 'rol_proyecto.codigo_rol_proyecto');

			// City / Country
			$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
			$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

			// Decrypt src-params
			list($codigo_proyecto) = TuProyecto::decryptSrcParams(Input::get('codigo_proyecto'));
			if(!$codigo_proyecto || !is_numeric($codigo_proyecto)) {
				App::abort(403);
			}

			$query->where('grupo_proyecto.codigo_proyecto', $codigo_proyecto);
			$query->where('grupo_proyecto.codigo_estado', Estado::getState('active'));

			// Get count posts 
			$total_entries = $query->count();

			// Get posts
			$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

			if(count($data) > 0) {
				foreach ($data as $usersTeams) {
					$users[] = GrupoProyecto::buildUserTeam($usersTeams);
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
		$object->nickname_usuario = $userTeam->nickname_usuario;
		$object->nombre_rol_proyecto = $userTeam->nombre_rol_proyecto;
		$object->nombre_ciudad = $userTeam->nombre_ciudad;
		$object->nombre_pais = $userTeam->nombre_pais;
		
		$object->codigo_proyecto = TuProyecto::encryptSrcParams([$userTeam->codigo_proyecto]);
		$object->codigo_usuario = $userTeam->codigo_usuario;
		$object->nombre_proyecto = $userTeam->nombre_proyecto;

		$object->owner = (Auth::check() && in_array(Auth::user()->codigo_usuario, [$userTeam->owner])) ? true : false;
		$object->ownerlist = (Auth::check() && in_array(Auth::user()->codigo_usuario, [$userTeam->codigo_usuario])) ? true : false;
		return $object;
   	}


	public static function removeUserGroup($user, $project) {
        return GrupoProyecto::select('grupo_proyecto.*')
            ->where('codigo_usuario', '=', $user)
            ->where('codigo_proyecto', '=', $project)
            ->first();
    }

    public static function addJoinGroup($project)
   	{
		// Verify User Group
		$userGroup = GrupoProyecto::where('codigo_proyecto', $project->codigo_proyecto)->where('codigo_usuario', Auth::user()->codigo_usuario)->first();
		if ($userGroup instanceof GrupoProyecto ) {
			GrupoProyecto::where('codigo_proyecto', $userGroup->codigo_proyecto)->where('codigo_usuario', Auth::user()->codigo_usuario)
			->update(['codigo_estado' => Estado::getState('active')]);
		}else{
			$groupProject = new GrupoProyecto;
			$groupProject->codigo_proyecto = $project->codigo_proyecto;
            $groupProject->codigo_usuario = Auth::user()->codigo_usuario;
            $groupProject->codigo_estado = Estado::getState('active');
            $groupProject->save();
		}
   	}

   	public static function cancelJoinGroup($project){
   		// Set removed grupo proyecto
		GrupoProyecto::where('codigo_usuario', Auth::user()->codigo_usuario)->where('codigo_proyecto', $project->codigo_proyecto)
			->update(['codigo_estado' => Estado::getState('removed')]);
   	}
}
