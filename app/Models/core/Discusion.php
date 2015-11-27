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
            'texto_discucion' => 'required|string|words:1,200'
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
				$course_discussion = new \stdClass();
				$course_discussion->codigo_discucion = TuProyecto::encryptSrcParams([$discussion->codigo_discucion]);
				$course_discussion->codigo_usuario = $discussion->codigo_usuario;
				$course_discussion->texto_discucion = $discussion->texto_discucion;

				$course_discussion->nombre_usuario = $discussion->nombre_usuario;
				$course_discussion->imagen_usuario = $discussion->imagen_usuario;
				$course_discussion->nickname_usuario = $discussion->nickname_usuario;
				$course_discussion->time_ago = TuProyecto::timeAgo($discussion->fecha_discucion_curso, $discussion->hora_discucion_curso);
				$course_discussion->contador_comentarios_discucion = $discussion->contador_comentarios_discucion;
				$course_discussion->likes_discucion = $discussion->likes_discucion;
				$course_discussion->owner = Auth::user()->codigo_usuario == $discussion->codigo_usuario ? true : false;

				$discussions[] = $course_discussion;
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
		$object->codigo_usuario = $post->codigo_usuario;
		$object->codigo_discucion = TuProyecto::encryptSrcParams([$post->codigo_discucion]);
		$object->texto_discucion = $post->texto_discucion;

		$object->nombre_usuario = $post->nombre_usuario;
		$object->imagen_usuario = $post->imagen_usuario;
		$object->nickname_usuario = $post->nickname_usuario;
		$object->time_ago = TuProyecto::timeAgo($post->fecha_discucion_curso, $post->hora_discucion_curso);

		$object->contador_comentarios_discucion = $post->contador_comentarios_discucion;
		$object->likes_discucion = $post->likes_discucion;
		$object->owner = Auth::user()->codigo_usuario == $post->codigo_usuario ? true : false;

		return $object;
   	}

   	/**
	 * Get comments Discussion.
	 */
  	public function getComments($discussion)
   	{

   		$query = Discusion::query();
		$query->select('discucion.*','comentario_discucion.codigo_comentario_discucion', 'comentario_discucion.texto_comentario_discucion', 'comentario_discucion.clase_comentario_discucion', 'comentario_discucion.like_respuesta_comentario', DB::raw("(COALESCE(usuario.nombre_usuario, '') || ' ' || COALESCE(usuario.primer_apellido_usuario, '')) as nombre_usuario"), 'usuario.imagen_usuario', 'usuario.nickname_usuario','comentario_discucion.contador_respuesta_comentario','comentario_discucion.fecha_comentario_discucion', 'comentario_discucion.hora_comentario_discucion');

		$query->join('core.comentario_discucion', 'discucion.codigo_discucion', '=', 'comentario_discucion.codigo_discucion');
		$query->join('seguridad.usuario', 'comentario_discucion.codigo_usuario', '=', 'usuario.codigo_usuario');

		$query->where('discucion.codigo_estado', '=', Estado::getState('active'));
		$query->where('discucion.codigo_discucion', '=', $discussion);
		$comments = $query->get();

		$data = [];
		if(count($comments) > 0) {
			foreach ($comments as $comment) {
				$data[] = ComentarioDiscusion::buildComment($comment);
			}
		}
		return $data;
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

}
