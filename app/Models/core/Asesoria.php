<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use TuProyecto;

use DB, Input, Auth, Validator, Config;

class Asesoria extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
    protected $table = 'core.asesoria';

   	protected $primaryKey = 'codigo_asesoria';

   	public $timestamps = false;

   	protected $fillable = array('descripcion_asesoria', 'codigo_tipo_asesoria');

   	public function isValid($data)
    {
        $rules = array(
            'descripcion_asesoria' => 'required',
            'codigo_proyecto' => 'required'
        );

     	$validator = Validator::make($data, $rules);
        if ($validator->passes()) {
     		return true;
        }
        $this->errors = $validator->errors();
        return false;
    }

	/**
	* Mentoring data detail from url.
	*/
   	public static function getMentoring($codigo_asesoria)
   	{
		return Asesoria::select('asesoria.*', 'pregunta_modelo_negocio as titulo_asesoria',
			DB::raw("COALESCE(pja.imagen_proyecto, pjmn.imagen_proyecto, '".Config::get('tuproyecto.project_image')."') as imagen_proyecto"),
			DB::raw('COALESCE(pja.codigo_proyecto, pjmn.codigo_proyecto) AS codigo_proyecto'),
			DB::raw('COALESCE(pja.descripcion_proyecto, pjmn.descripcion_proyecto) AS descripcion_proyecto'),
			DB::raw('COALESCE(pja.url_proyecto, pjmn.url_proyecto) AS url_proyecto'),
			DB::raw('COALESCE(pja.nombre_proyecto, pjmn.nombre_proyecto) AS nombre_proyecto'))
			// Get project data (Mentoring business model)
			->leftJoin('core.asesoria_modelo_negocio', 'asesoria.codigo_asesoria', '=', 'asesoria_modelo_negocio.codigo_asesoria')
			->leftJoin('core.respuesta_modelo_negocio', 'asesoria_modelo_negocio.codigo_respuesta_modelo_negocio', '=', 'respuesta_modelo_negocio.codigo_respuesta_modelo_negocio')
			->leftJoin('core.pregunta_modelo_negocio', 'respuesta_modelo_negocio.codigo_pregunta_modelo_negocio', '=', 'pregunta_modelo_negocio.codigo_pregunta_modelo_negocio')
			->leftJoin('core.proyecto AS pjmn', 'respuesta_modelo_negocio.codigo_proyecto', '=', 'pjmn.codigo_proyecto')

			// Get project data (Mentoring project)
			->leftJoin('core.asesoria_proyecto', 'asesoria.codigo_asesoria', '=', 'asesoria_proyecto.codigo_asesoria')
			->leftJoin('core.proyecto AS pja', 'asesoria_proyecto.codigo_proyecto', '=', 'pja.codigo_proyecto')
			->where('asesoria.codigo_asesoria', '=', $codigo_asesoria)
			->first();
   	}

	/**
	* Mentoring data posts.
	*/
	public static function getPostsMentoring()
	{
		$mentoring = array();
		$query = Asesoria::query();
		$query->select('asesoria.*', 'nombre_tipo_asesoria', 'url_tipo_asesoria', 'asesoria.codigo_estado', 'nombre_ciudad', 'nombre_pais',
			DB::raw("(COALESCE(nombre_usuario, '') || ' ' || COALESCE(primer_apellido_usuario, '')) as nombre_usuario"), 'nickname_usuario',
			DB::raw("COALESCE(imagen_usuario, '".Config::get('tuproyecto.avatar_image')."') as imagen_usuario"),

			DB::raw("COALESCE(pja.imagen_proyecto, pjmn.imagen_proyecto, '".Config::get('tuproyecto.project_image')."') as imagen_proyecto"),
			DB::raw('COALESCE(pja.codigo_proyecto, pjmn.codigo_proyecto) AS codigo_proyecto'),
			DB::raw('COALESCE(pja.resumen_proyecto, pjmn.resumen_proyecto) AS resumen_proyecto'),
			DB::raw('COALESCE(pja.url_proyecto, pjmn.url_proyecto) AS url_proyecto'),
			DB::raw('COALESCE(pja.nombre_proyecto, pjmn.nombre_proyecto) AS nombre_proyecto'));
		$query->join('core.tipo_asesoria', 'asesoria.codigo_tipo_asesoria', '=', 'tipo_asesoria.codigo_tipo_asesoria');
		$query->join('seguridad.usuario', 'asesoria.codigo_usuario', '=', 'usuario.codigo_usuario');
		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		// Filter institution
		$query->join('aprende.asesoria_institucion', function($join) {
       		$join->on('asesoria.codigo_asesoria', '=', 'asesoria_institucion.codigo_asesoria')
				->where('asesoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('asesoria_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		// Get project data (Mentoring project)
		$query->leftJoin('core.asesoria_proyecto', 'asesoria.codigo_asesoria', '=', 'asesoria_proyecto.codigo_asesoria');
		$query->leftJoin('core.proyecto AS pja', 'asesoria_proyecto.codigo_proyecto', '=', 'pja.codigo_proyecto');
		$query->leftJoin('core.proyecto_institucion as pipja', function($join) {
       		$join->on('pja.codigo_proyecto', '=', 'pipja.codigo_proyecto')
				->where('pipja.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('pipja.codigo_estado', '=', Estado::getState('active'));
      	});

		// Get project data (Mentoring business model)
		$query->leftJoin('core.asesoria_modelo_negocio', 'asesoria.codigo_asesoria', '=', 'asesoria_modelo_negocio.codigo_asesoria');
		$query->leftJoin('core.respuesta_modelo_negocio', 'asesoria_modelo_negocio.codigo_respuesta_modelo_negocio', '=', 'respuesta_modelo_negocio.codigo_respuesta_modelo_negocio');
		$query->leftJoin('core.proyecto AS pjmn', 'respuesta_modelo_negocio.codigo_proyecto', '=', 'pjmn.codigo_proyecto');
		$query->leftJoin('core.proyecto_institucion as pipjmn', function($join) {
       		$join->on('pjmn.codigo_proyecto', '=', 'pipjmn.codigo_proyecto')
				->where('pipjmn.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('pipjmn.codigo_estado', '=', Estado::getState('active'));
      	});

		// Filters
		$active[] = Estado::getState('active');
		switch (Input::get('rol')) {
			case 'mentor':
				// Mentor view all questions actives or interactions actives and closed
				if(Input::has('active') && Input::get('active') == 'interactions') {
					$active[] = Estado::getState('closed');
					$query->whereRaw('
					 	'.Auth::user()->codigo_usuario.' IN (SELECT DISTINCT(retroalimentacion.codigo_usuario) FROM core.retroalimentacion
							WHERE retroalimentacion.codigo_asesoria = asesoria.codigo_asesoria AND retroalimentacion.codigo_estado = '.Estado::getState('active').')'
					);
				}
				break;
			default:
				// Entrepreneur view your questions actives and closed
				if(Input::has('active') && Input::get('active') == 'all') {
					$active[] = Estado::getState('closed');
				}
				$query->where('asesoria.codigo_usuario', Auth::user()->codigo_usuario);
				break;
		}
		$query->whereIn('asesoria.codigo_estado', $active);

		if(Input::has('theme')) {
			$query->where('asesoria.codigo_tipo_asesoria', Input::get('theme'));
		}

 		if(Input::has('project')) {
			$query->where(function ($query) {
				$query->where('pja.codigo_proyecto', '=', Input::get('project'))
					->orWhere('pjmn.codigo_proyecto', '=', Input::get('project'));
			});
		}

 		if(Input::has('city')) {
			$query->where(function ($query) {
				$query->where('pja.codigo_ciudad', '=', Input::get('city'))
					->orWhere('pjmn.codigo_ciudad', '=', Input::get('city'));
			});
		}

		if(Input::has('stage')) {
			$query->where(function ($query) {
				$query->where('pipja.codigo_etapa_proyecto', '=', Input::get('stage'))
					->orWhere('pipjmn.codigo_etapa_proyecto', '=', Input::get('stage'));
			});
		}

		// Get total posts
		$total_entries = $query->count();

		$query->orderBy('core.asesoria.fecha_asesoria','desc');
		$query->orderBy('core.asesoria.hora_asesoria','desc');
   		$posts = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($posts) > 0) {
			foreach ($posts as $post) {
				$mentoria = new \stdClass();
				$mentoria->codigo_asesoria = $post->codigo_asesoria;
				$mentoria->url_asesoria = sprintf("%s-%s", 'pregunta', $post->codigo_asesoria);
				$mentoria->descripcion_asesoria = $post->descripcion_asesoria;
				$mentoria->fecha_asesoria = $post->fecha_asesoria;
				$mentoria->hora_asesoria = $post->hora_asesoria;
				$mentoria->nombre_tipo_asesoria = $post->nombre_tipo_asesoria;
				$mentoria->contador_comentario = $post->contador_comentario;

				$mentoria->imagen_usuario = $post->imagen_usuario;
				$mentoria->nickname_usuario = $post->nickname_usuario;
				$mentoria->nombre_usuario = $post->nombre_usuario;
				$mentoria->primer_apellido_usuario = $post->primer_apellido_usuario;
				$mentoria->nombre_ciudad = $post->nombre_ciudad;
				$mentoria->nombre_pais = $post->nombre_pais;

				$mentoria->nombre_proyecto = $post->nombre_proyecto;
				$mentoria->imagen_proyecto = $post->imagen_proyecto;
				$mentoria->resumen_proyecto = $post->resumen_proyecto;
				$mentoria->url_proyecto = $post->url_proyecto;

				$mentoria->is_open = $post->codigo_estado === Estado::getState('active') ? true : false;
				$mentoring[] = $mentoria;
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $mentoring;
   		return $response;
	}

	public function getComments(Proyecto $project)
   	{
   		$answers = $this->respuestas()->where('core.retroalimentacion.codigo_estado', Estado::getState('active'))
   			->select('retroalimentacion.*', 'mentor_emprendimiento.codigo_estado as estado_solicitud'
   				// DB::raw('(CASE WHEN rol_usuario_institucion.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS mentor')
   			)

   			// Mentor entrepreneurship
   			->leftjoin('aprende.mentor_emprendimiento', function($join) use ($project) {
				$join->on('mentor_emprendimiento.codigo_usuario', '=', 'retroalimentacion.codigo_usuario')
					  ->where('mentor_emprendimiento.codigo_proyecto', '=', $project->codigo_proyecto);
	        })

			// Mentors users rol
			// ->leftjoin('core.usuario_institucion', function($join) {
			// 	$join->on('usuario_institucion.codigo_usuario', '=', 'retroalimentacion.codigo_usuario')
			// 		  ->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
	  //       })
	        
			// ->leftjoin('core.rol_usuario_institucion', function($join) {
			// 	$join->on('rol_usuario_institucion.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
			// 		  ->where('rol_usuario_institucion.codigo_rol_comunidad', '=', RolInstitucion::getRole('mentor'))
			// 		  ->where('rol_usuario_institucion.codigo_estado', '=', Estado::getState('active'));
	  //       })

   			->orderBy('retroalimentacion.fecha_retroalimentacion','asc')
   			->orderBy('retroalimentacion.hora_retroalimentacion','asc')
   			->get();
		$comments = [];
		if(count($answers) > 0) {
			foreach ($answers as $answer) {
				$comments[] = Retroalimentacion::buildComment($answer);
			}
		}
		return $comments;
   	}


	/**
	 * Build mentoring.
	*/
   	public static function buildMentoring($question)
   	{
		$object = new \stdClass();
		$object->codigo_asesoria = TuProyecto::encryptSrcParams([$question->codigo_asesoria]);
		$object->titulo_asesoria = $question->titulo_asesoria;
		$object->fecha_asesoria = $question->fecha_asesoria;
		$object->hora_asesoria = $question->hora_asesoria;
		$object->propuesta_asesoria = $question->propuesta_asesoria;
		$object->descripcion_asesoria = $question->descripcion_asesoria;
		$object->url_asesoria = sprintf("%s-%s", 'pregunta', $question->codigo_asesoria);

		$object->contador_comentario = $question->contador_comentario;
		$object->contador_like = $question->contador_like;

		$object->nombre_usuario = $question->usuario->getName();
		$object->imagen_usuario = $question->usuario->imagen_usuario;
		$object->nickname_usuario = $question->usuario->nickname_usuario;
		$object->nombre_institucion = $question->usuario->institucion->nombre_institucion;
		$object->background_body = Institucion::color($question->usuario->codigo_institucion);

		$object->nombre_proyecto = $question->nombre_proyecto;
		$object->imagen_proyecto = $question->imagen_proyecto;
		$object->url_proyecto = $question->url_proyecto;
		$object->codigo_proyecto = TuProyecto::encryptSrcParams([$question->codigo_proyecto]);

		$labels = $question->tags()->get();
		$tags = array();
		if(count($labels) > 0) {
			foreach ($labels as $label) {
				$tag = new \stdClass();
				$tag->codigo_tag = $label->codigo_tag;
				$tag->texto_tag = $label->tag->texto_tag;
				$tags[] = $tag;
			}
		}
		$object->tags = $tags;

		$object->is_open = $question->codigo_estado === Estado::getState('active') ? true : false;
		$object->owner = $question->codigo_usuario === Auth::user()->codigo_usuario ? true : false;
		$object->codigo_usuario = $question->codigo_usuario;

		// Secure srcparams
		$object->srcparams = TuProyecto::encryptSrcParams([$question->codigo_asesoria, Recurso::getResource('mentoria.gestion')]);
		return $object;
   	}

   	/**
	 * Defining Relations
	*/

	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

   	public function tipo()
    {
        return $this->hasOne('App\TipoAsesoria', 'codigo_tipo_asesoria', 'codigo_tipo_asesoria');
   	}

    public function tags()
    {
        return $this->hasMany('App\TagAsesoria','codigo_asesoria','codigo_asesoria');
    }

    public function respuestas()
    {
        return $this->hasMany('App\Retroalimentacion','codigo_asesoria','codigo_asesoria');
    }
}
