<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Input, Auth, DB;

use TuProyecto;

class AsignacionJurado extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.asignacion_jurado';

	public $timestamps = false;

	public $incrementing = false;

	public static function getProjectsEvaluation()
   	{
   		$projects = [];
		$query = AsignacionJurado::query();
		$query->select('asignacion_jurado.codigo_usuario', 'asignacion_jurado.seg_codigo_usuario', 'fecha_asignacion_jurado', 'imagen_usuario',DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario"));

		// User project
		$query->join('seguridad.usuario', 'asignacion_jurado.seg_codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');

		// User institution
		$query->join('core.usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
				// ->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
        });

		$query->where('asignacion_jurado.codigo_usuario', Auth::user()->codigo_usuario);
		$query->where('asignacion_jurado.codigo_estado', Estado::getState('active'));

   		$query->orderBy('asignacion_jurado.seg_codigo_usuario','desc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $project) {
				$projects[] = AsignacionJurado::buildProjectsEvaluation($project);
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $projects;
   		return $response;
   	}

   	/**
	* Build Projects Evaluation.
	*/
   	public static function buildProjectsEvaluation($project)
   	{
		$object = new \stdClass();
		$object->codigo_usuario = TuProyecto::encryptSrcParams([$project->codigo_usuario]);
		$object->seg_codigo_usuario = TuProyecto::encryptSrcParams([$project->seg_codigo_usuario]);
		$object->fecha_asignacion_jurado = $project->fecha_asignacion_jurado;
		$object->imagen_usuario = $project->imagen_usuario;
		$object->nombre_usuario = $project->nombre_usuario;

		return $object;
   	}
}
