<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Validator, TuProyecto, DB, Input, Auth;

class Discusion extends Model
{
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.discucion';

	protected $primaryKey = 'codigo_discucion';

	public $timestamps = false;

   	protected $fillable = ['texto_discucion'];

    public function isValid($data)
    {
        $rules = array(
            'texto_discucion' => 'required|string'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

    public static function getCourseDiscussions($course)
   	{
   		$discussions = [];
		$query = Discusion::query();
		$query->select('discucion.codigo_discucion', 'discucion.texto_discucion', 'discucion.codigo_usuario', 'usuario.nickname_usuario', 'usuario.imagen_usuario', DB::raw("(COALESCE(usuario.nombre_usuario, '') || ' ' || COALESCE(usuario.primer_apellido_usuario, '')) as nombre_usuario"), 'discucion_curso.fecha_discucion_curso', 'discucion_curso.hora_discucion_curso','discucion.contador_comentarios_discucion','discucion.likes_discucion');

		$query->join('aprende.discucion_curso', 'discucion.codigo_discucion', '=', 'discucion_curso.codigo_discucion');
		$query->join('aprende.curso', 'discucion_curso.codigo_curso', '=', 'curso.codigo_curso');
		$query->join('core.estado', 'discucion_curso.codigo_estado', '=', 'estado.codigo_estado');

		// User Discussion
		$query->join('seguridad.usuario', 'discucion.codigo_usuario', '=', 'usuario.codigo_usuario');

		$query->join('param.discucion_institucion', function($join) {
       		$join->on('discucion.codigo_discucion', '=', 'discucion_institucion.codigo_discucion')
				->where('discucion_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query-> where('discucion_curso.codigo_curso', $course);
		$query-> where('discucion_institucion.codigo_estado', Estado::getState('active'));

   		$query->orderBy('discucion_curso.fecha_discucion_curso','asc');
   		$query->orderBy('discucion_curso.hora_discucion_curso','asc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $discussion) {
				$discussions[] = Discusion::buildDiscussion($discussion);
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $discussions;
   		return $response;
   	}

   	public static function getDataDiscussion($discussion)
   	{
   		$query = Discusion::query();
		$query->select('discucion.codigo_discucion', 'discucion.texto_discucion', 'discucion.codigo_usuario', 'usuario.nickname_usuario', 'usuario.imagen_usuario', DB::raw("(COALESCE(usuario.nombre_usuario, '') || ' ' || COALESCE(usuario.primer_apellido_usuario, '')) as nombre_usuario"), 'discucion_curso.codigo_curso', 'discucion_curso.fecha_discucion_curso', 'discucion_curso.hora_discucion_curso','discucion.contador_comentarios_discucion','discucion.likes_discucion');
		$query->join('aprende.discucion_curso', 'discucion.codigo_discucion', '=', 'discucion_curso.codigo_discucion');
		// User Discussion
		$query->join('seguridad.usuario', 'discucion.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->join('param.discucion_institucion', function($join) {
       		$join->on('discucion.codigo_discucion', '=', 'discucion_institucion.codigo_discucion')
				->where('discucion_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
      	});
		$query->where('discucion.codigo_discucion', '=', $discussion);
		$query->where('discucion_institucion.codigo_estado', '=', Estado::getState('active'));
		$query->orderBy('discucion_curso.fecha_discucion_curso','asc');
   		$query->orderBy('discucion_curso.hora_discucion_curso','asc');
		return $query->first();
   	}

	/**
	* Build Discussion.
	*/
   	public static function buildDiscussion($post)
   	{
		$object = new \stdClass();
		$object->codigo_discucion = TuProyecto::encryptSrcParams([$post->codigo_discucion]);
		$object->codigo_usuario = $post->codigo_usuario;
		$object->texto_discucion = $post->texto_discucion;

		$object->nombre_usuario = $post->nombre_usuario;
		$object->imagen_usuario = $post->imagen_usuario;
		$object->nickname_usuario = $post->nickname_usuario;
		$object->fecha_discucion_curso = $post->fecha_discucion_curso;
		$object->hora_discucion_curso = $post->hora_discucion_curso;

		$object->contador_comentarios_discucion = $post->contador_comentarios_discucion;
		$object->likes_discucion = $post->likes_discucion;
		$object->owner = Auth::user()->codigo_usuario == $post->codigo_usuario ? true : false;

		$object->srcparams = TuProyecto::encryptSrcParams([$post->codigo_discucion, Recurso::getResource('discusion.gestion')]);
		return $object;
   	}

   	/**
	 * Get comments Discussion.
	 */
  	public function getComments($discussion)
   	{
   		$comments = [];
		$query = ComentarioDiscusion::query();
		$query->select('comentario.codigo_usuario','comentario_discucion.codigo_comentario', 'comentario_discucion.codigo_discucion', 'comentario.texto_comentario', 'comentario.fecha_comentario', 'comentario.hora_comentario', 'comentario.contador_like', 'usuario.imagen_usuario', 'usuario.nickname_usuario','usuario.nombre_usuario','usuario.primer_apellido_usuario','usuario.segundo_apellido_usuario');

		$query->join('core.comentario', 'comentario_discucion.codigo_comentario', '=', 'comentario.codigo_comentario');
		$query->join('seguridad.usuario', 'comentario.codigo_usuario', '=', 'usuario.codigo_usuario');

		$query-> where('comentario_discucion.codigo_estado', Estado::getState('active'));
		$query-> where('comentario_discucion.codigo_discucion', $discussion);

		if(Input::has('sort_by')){
   			$query->orderBy( Input::get('sort_by') == 'id_comentario' ? 'codigo_comentario' : Input::get('sort_by'), Input::has('order') ? Input::get('order'): 'asc');
		}
		$query->orderBy('comentario.fecha_comentario','asc');
		$query->orderBy('comentario.hora_comentario','asc');

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $comment) {
				$comments[] = ComentarioDiscusion::buildComment($comment);
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $comments;
   		return $response;
   	}

   	/**
	 * Get discussion user to session user
	*/
	public static function getDiscussionUser($user)
   	{
   		$query = Discusion::query();
		$query->join('core.discusion_usuario', 'discucion.codigo_discucion', '=', 'discusion_usuario.codigo_discucion');

      	$query->where(function ($query) use ($user) {
			$query->where('discucion.codigo_usuario', $user);
    		$query->where('discusion_usuario.codigo_usuario', Auth::user()->codigo_usuario);
		});
      	$query->orWhere(function ($query) use ($user) {
			$query->where('discusion_usuario.codigo_usuario', $user);
    		$query->where('discucion.codigo_usuario', Auth::user()->codigo_usuario);
		});
		return $query->first();
   	}

   	/**
	 * Defining Relations
	*/
	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

    public function estado()
    {
        return $this->hasOne('App\Estado','codigo_estado','codigo_estado');
    }

   	public function comentarios()
    {
        return $this->hasMany('App\ComentarioDiscusion','codigo_discucion','codigo_discucion');
    }
}
