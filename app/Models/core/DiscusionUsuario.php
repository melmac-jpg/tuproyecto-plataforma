<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator, TuProyecto, DB, Input, Auth;

class DiscusionUsuario extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.discusion_usuario';

	public $incrementing = false;

	public $timestamps = false;


	public static function getUserDiscussions()
   	{
   		$discussions = [];
		$query = Discusion::query();
		$query->select('discucion.codigo_discucion', 'nombre_ciudad', 'nombre_pais', 'discucion.texto_discucion', 'discucion.codigo_usuario', 'usuario.nickname_usuario', 'usuario.imagen_usuario', DB::raw("(COALESCE(usuario.nombre_usuario, '') || ' ' || COALESCE(usuario.primer_apellido_usuario, '')) as nombre_usuario"), 'discusion_usuario.fecha_discusion_usuario', 'discusion_usuario.hora_discusion_usuario','discucion.contador_comentarios_discucion','discucion.likes_discucion', 'usuario.primer_apellido_usuario', 'usuario.segundo_apellido_usuario','discusion_usuario.asunto_discusion','usuario.profesion_usuario','rol_usuario_institucion');

		$query->join('core.discusion_usuario', 'discucion.codigo_discucion', '=', 'discusion_usuario.codigo_discucion');
		$query->join('core.estado', 'discusion_usuario.codigo_estado', '=', 'estado.codigo_estado');

		// User Discussion
		$query->join('seguridad.usuario', 'discucion.codigo_usuario', '=', 'usuario.codigo_usuario');

		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		// User institution
		$query->join('core.usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
        });

		$query->join('param.discucion_institucion', function($join) {
       		$join->on('discucion.codigo_discucion', '=', 'discucion_institucion.codigo_discucion')
				->where('discucion_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query-> where('discusion_usuario.codigo_usuario', Auth::user()->codigo_usuario);
		$query-> where('discucion_institucion.codigo_estado', Estado::getState('active'));

   		$query->orderBy('discusion_usuario.fecha_discusion_usuario','asc');
   		$query->orderBy('discusion_usuario.hora_discusion_usuario','asc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $discussion) {
				$discussions[] = DiscusionUsuario::buildDiscussionUser($discussion);
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $discussions;
   		return $response;
   	}

	public static function getDataDiscussionUser($discussion)
   	{
   		$query = Discusion::query();
		$query->select('discucion.codigo_discucion', 'nombre_ciudad', 'nombre_pais', 'discucion.texto_discucion', 'discucion.codigo_usuario', 'usuario.nickname_usuario', 'usuario.imagen_usuario', DB::raw("(COALESCE(usuario.nombre_usuario, '') || ' ' || COALESCE(usuario.primer_apellido_usuario, '')) as nombre_usuario"), 'discusion_usuario.codigo_usuario', 'discusion_usuario.fecha_discusion_usuario', 'discusion_usuario.hora_discusion_usuario','discucion.contador_comentarios_discucion','discucion.likes_discucion', 'discusion_usuario.asunto_discusion', 'usuario.primer_apellido_usuario', 'usuario.segundo_apellido_usuario','usuario.profesion_usuario');
		
		$query->join('core.discusion_usuario', 'discucion.codigo_discucion', '=', 'discusion_usuario.codigo_discucion');

		// User Discussion
		$query->join('seguridad.usuario', 'discucion.codigo_usuario', '=', 'usuario.codigo_usuario');

		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		$query->join('param.discucion_institucion', function($join) {
       		$join->on('discucion.codigo_discucion', '=', 'discucion_institucion.codigo_discucion')
				->where('discucion_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
      	});
		$query->where('discucion.codigo_discucion', '=', $discussion);
		$query->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
		$query->orderBy('discusion_usuario.fecha_discusion_usuario','asc');
   		$query->orderBy('discusion_usuario.hora_discusion_usuario','asc');
		return $query->first();
   	}


   	/**
	* Build  User Discussion.
	*/
   	public static function buildDiscussionUser($post)
   	{
		$object = new \stdClass();
		$object->codigo_discucion = TuProyecto::encryptSrcParams([$post->codigo_discucion]);
		$object->codigo_usuario = $post->codigo_usuario;
		$object->texto_discucion = $post->texto_discucion;
		$object->asunto_discusion = $post->asunto_discusion;

		$object->nombre_usuario = $post->nombre_usuario;
		$object->primer_apellido_usuario = $post->primer_apellido_usuario;
		$object->segundo_apellido_usuario = $post->segundo_apellido_usuario;
		$object->imagen_usuario = $post->imagen_usuario;
		$object->nickname_usuario = $post->nickname_usuario;
		$object->fecha_discusion_usuario = $post->fecha_discusion_usuario;
		$object->hora_discusion_usuario = $post->hora_discusion_usuario;

		$object->profesion_usuario = $post->profesion_usuario;
		$object->nombre_ciudad = $post->nombre_ciudad;
		$object->nombre_pais = $post->nombre_pais;

		$object->rol_usuario_institucion = $post->rol_usuario_institucion;

		$object->contador_comentarios_discucion = $post->contador_comentarios_discucion;
		$object->likes_discucion = $post->likes_discucion;
		$object->owner = Auth::user()->codigo_usuario == $post->codigo_usuario ? true : false;

		$object->srcparams = TuProyecto::encryptSrcParams([$post->codigo_discucion, Recurso::getResource('discusion.gestion')]);
		return $object;
   	}

}

