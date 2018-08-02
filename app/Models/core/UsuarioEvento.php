<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use TuProyecto, DB;

class UsuarioEvento extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.usuario_evento';

   	protected $primaryKey = 'codigo_usuario_evento';

	public $timestamps = false;

	public static function usuariosEventoList(array $filters = [])
	{
		$query = UsuarioEvento::query();
		$query->select('codigo_usuario_evento', 'imagen_usuario', 'nivel_educacion_usuario.nombre_nivel_educacion', 'fecha_usuario_evento',
			DB::raw("initcap(usuario.nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '')) as nombre_usuario")
		);
		$query->join('core.usuario_institucion', 'usuario_evento.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion');
		$query->join('seguridad.usuario', 'usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');
		$query->leftJoin('core.nivel_educacion_usuario', 'persona.codigo_persona', '=', 'nivel_educacion_usuario.codigo_persona');
		$query->leftJoin('core.nivel_educacion', 'nivel_educacion_usuario.codigo_nivel_educacion', '=', 'nivel_educacion.codigo_nivel_educacion');

		$query->where('nivel_educacion_usuario.codigo_estado', '=', Estado::getState('active'));

		if(isset($filters['codigo_evento']) && !empty($filters['codigo_evento'])){
			list($codigo_evento) = TuProyecto::decryptSrcParams($filters['codigo_evento']);
			if(!$codigo_evento || !is_numeric($codigo_evento)) {
				abort(403);
			}
			$query->where('codigo_evento', $codigo_evento);
		}

		// Get posts
		$total_entries = $query->count();

		$query->orderBy('fecha_usuario_evento','desc');
		$query->skip($filters['offset'])->take($filters['limit']);
		$usersEvents = $query->get();

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $usersEvents;
		return $response;
	}
}
