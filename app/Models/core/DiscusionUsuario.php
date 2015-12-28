<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator, TuProyecto, DB, Input, Auth, Config;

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
		$query->select('discucion.codigo_discucion', 'discucion.texto_discucion', 'discucion.codigo_usuario', 'discusion_usuario.fecha_discusion_usuario', 'discusion_usuario.hora_discusion_usuario','discucion.contador_comentarios_discucion',

			DB::raw("emisor.codigo_usuario as emisor"),
			DB::raw("COALESCE(emisor.imagen_usuario, '".Config::get('tuproyecto.avatar_image')."') as imagen_usuario_emisor"),
			DB::raw("emisor.nombre_usuario as nombre_usuario_emisor"),
			DB::raw("emisor.primer_apellido_usuario as primer_apellido_emisor"),
			DB::raw("emisor.segundo_apellido_usuario as segundo_apellido_emisor"),
			DB::raw("emisor.nickname_usuario as nickname_usuario_emisor"),
			DB::raw("emisor.profesion_usuario as profesion_usuario_emisor"),
			DB::raw("emisor_institucion.rol_usuario_institucion as rol_emisor"),
			DB::raw("ciudad_emisor.nombre_ciudad as nombre_ciudad_emisor"),
			DB::raw("pais_emisor.nombre_pais as nombre_pais_emisor"),

			// Receptor data
			DB::raw("receptor.codigo_usuario as receptor"),
			DB::raw("COALESCE(receptor.imagen_usuario, '".Config::get('tuproyecto.avatar_image')."') as imagen_usuario_receptor"),
			DB::raw("receptor.nombre_usuario as nombre_usuario_receptor"),
			DB::raw("receptor.primer_apellido_usuario as primer_apellido_receptor"),
			DB::raw("receptor.segundo_apellido_usuario as segundo_apellido_receptor"),
			DB::raw("receptor.nickname_usuario as nickname_usuario_receptor"),
			DB::raw("receptor.profesion_usuario as profesion_usuario_receptor"),
			DB::raw("receptor_institucion.rol_usuario_institucion as rol_receptor"),
			DB::raw("ciudad_receptor.nombre_ciudad as nombre_ciudad_receptor"),
			DB::raw("pais_receptor.nombre_pais as nombre_pais_receptor")

			);

		$query->join('core.discusion_usuario', 'discucion.codigo_discucion', '=', 'discusion_usuario.codigo_discucion');
		$query->join('core.estado', 'discusion_usuario.codigo_estado', '=', 'estado.codigo_estado');

		// User Discussion
		$query->join('seguridad.usuario as emisor', 'discucion.codigo_usuario', '=', 'emisor.codigo_usuario');
		$query->join('seguridad.usuario as receptor', 'discusion_usuario.codigo_usuario', '=', 'receptor.codigo_usuario');	

		// City / Country
		$query->leftjoin('core.ciudad as ciudad_emisor', 'emisor.codigo_ciudad', '=', 'ciudad_emisor.codigo_ciudad');
		$query->leftjoin('core.pais as pais_emisor', 'ciudad_emisor.codigo_pais', '=', 'pais_emisor.codigo_pais');

		$query->leftjoin('core.ciudad as ciudad_receptor', 'receptor.codigo_ciudad', '=', 'ciudad_receptor.codigo_ciudad');
		$query->leftjoin('core.pais as pais_receptor', 'ciudad_receptor.codigo_pais', '=', 'pais_receptor.codigo_pais');

		// User institution

        $query->join('core.usuario_institucion as emisor_institucion', function($join) {
			$join->on('emisor_institucion.codigo_usuario', '=', 'emisor.codigo_usuario')
				->where('emisor_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
        });

		$query->join('core.usuario_institucion as receptor_institucion', function($join) {
			$join->on('receptor_institucion.codigo_usuario', '=', 'receptor.codigo_usuario')
				->where('receptor_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
        });

		$query->join('param.discucion_institucion', function($join) {
       		$join->on('discucion.codigo_discucion', '=', 'discucion_institucion.codigo_discucion')
				->where('discucion_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query->where(function ($query) {
			$query->where('discusion_usuario.codigo_usuario', Auth::user()->codigo_usuario)
    		->orwhere('discucion.codigo_usuario', Auth::user()->codigo_usuario);
		 });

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
		$query->select('discucion.codigo_discucion', 'nombre_ciudad', 'nombre_pais', 'discucion.texto_discucion', 'discucion.codigo_usuario', 'usuario.nickname_usuario', 'usuario.imagen_usuario', DB::raw("(COALESCE(usuario.nombre_usuario, '') || ' ' || COALESCE(usuario.primer_apellido_usuario, '')) as nombre_usuario"), 'discusion_usuario.codigo_usuario', 'discusion_usuario.fecha_discusion_usuario', 'discusion_usuario.hora_discusion_usuario','discucion.contador_comentarios_discucion','discucion.likes_discucion','usuario.primer_apellido_usuario', 'usuario.segundo_apellido_usuario','usuario.profesion_usuario');
		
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

   	public static function getDiscussionUser($seguser)
   	{
   		$query = DiscusionUsuario::query();
		$query->join('core.discucion', 'discucion.codigo_discucion', '=', 'discusion_usuario.codigo_discucion');

      	$query->where(function ($query) use ($seguser) {
			$query->where('discucion.codigo_usuario', $seguser);
    		$query->where('discusion_usuario.codigo_usuario', Auth::user()->codigo_usuario);
		 });
      	$query->orWhere(function ($query) use ($seguser) {
			$query->where('discusion_usuario.codigo_usuario', $seguser);
    		$query->where('discucion.codigo_usuario', Auth::user()->codigo_usuario);
		 });
		return $query->first();
   	}


   	/**
	* Build  User Discussion.
	*/
   	public static function buildDiscussionUser($post)
   	{
		$object = new \stdClass();
		$object->codigo_discucion = TuProyecto::encryptSrcParams([$post->codigo_discucion]);
		$object->texto_discucion = $post->texto_discucion;
		$object->fecha_discusion_usuario = $post->fecha_discusion_usuario;
		$object->hora_discusion_usuario = $post->hora_discusion_usuario;

		$object->emisor = Auth::user()->codigo_usuario == $post->emisor ? true : false;

		$object->nombre_usuario_emisor = $post->nombre_usuario_emisor;
		$object->primer_apellido_emisor = $post->primer_apellido_emisor;
		$object->segundo_apellido_emisor = $post->segundo_apellido_emisor;
		$object->imagen_usuario_emisor = $post->imagen_usuario_emisor;
		$object->nickname_usuario_emisor = $post->nickname_usuario_emisor;
		$object->profesion_usuario_emisor = $post->profesion_usuario_emisor;
		$object->nombre_ciudad_emisor = $post->nombre_ciudad_emisor;
		$object->nombre_pais_emisor = $post->nombre_pais_emisor;
		$object->rol_emisor = $post->rol_emisor;

		$object->nombre_usuario_receptor = $post->nombre_usuario_receptor;
		$object->primer_apellido_receptor = $post->primer_apellido_receptor;
		$object->segundo_apellido_receptor = $post->segundo_apellido_receptor;
		$object->imagen_usuario_receptor = $post->imagen_usuario_receptor;
		$object->nickname_usuario_receptor = $post->nickname_usuario_receptor;
		$object->profesion_usuario_receptor = $post->profesion_usuario_receptor;
		$object->nombre_ciudad_receptor = $post->nombre_ciudad_receptor;
		$object->nombre_pais_receptor = $post->nombre_pais_receptor;
		$object->rol_receptor = $post->rol_receptor;

		$object->owner = Auth::user()->codigo_usuario == $post->codigo_usuario ? true : false;

		return $object;
   	}

}

