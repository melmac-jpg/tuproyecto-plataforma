<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use TuProyecto;

use DB, Input, Auth, Cookie;

class Contenido extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.contenido';

	protected $primaryKey = 'codigo_contenido';

	public $timestamps = false;

	public static function getPrivacy($privacy)
	{
		switch ($privacy) :
			case 'public': return 1;
			case 'private': return 2;
			default: return 'Not privacy identified';
		endswitch;
	}

	public static function getArticle($article)
	{
		$query = Contenido::query();
		$query->select('contenido.*', 'tipo_contenido_insti.codigo_tipo_contenido','tipo_contenido.nombre_tipo_contenido', 'url_tipo_contenido', 'nickname_usuario', 'imagen_usuario', 
			DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario")
		);

		$query->join('core.contenido_institucion', function($join) {
       		$join->on('contenido.codigo_contenido', '=', 'contenido_institucion.codigo_contenido')
				->where('contenido_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('contenido_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query->join('param.tipo_contenido_insti', function($join) {
            $join->on('contenido_institucion.codigo_tipo_cont_institucion', '=', 'tipo_contenido_insti.codigo_tipo_cont_institucion')
                ->where('tipo_contenido_insti.codigo_institucion', '=', RegistroSesion::getInstitution())
                ->where('tipo_contenido_insti.codigo_estado', '=', Estado::getState('active'));
        });
    	$query->join('core.tipo_contenido', 'tipo_contenido_insti.codigo_tipo_contenido', '=', 'tipo_contenido.codigo_tipo_contenido');

		$query->join('seguridad.usuario', 'contenido.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');

		$query->whereRaw("trim(lower(url_contenido)) = trim(lower('$article'))");

		return $query->first();
	}

	public static function getLastArticles($landing = false, $limit = 6)
	{
		$query = Contenido::query();
		$query->select('contenido.codigo_contenido', 'nombre_contenido', 'imagen_contenido', 'resumen_contenido', 'url_contenido', 'tipo_contenido.nombre_tipo_contenido','url_tipo_contenido','fecha_contenido','texto_contenido','contador_like','contador_comentario','contenido.codigo_usuario');
		
		$query->join('core.contenido_institucion', function($join) {
       		$join->on('contenido.codigo_contenido', '=', 'contenido_institucion.codigo_contenido')
				->where('contenido_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('contenido_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query->join('param.tipo_contenido_insti', function($join) {
            $join->on('contenido_institucion.codigo_tipo_cont_institucion', '=', 'tipo_contenido_insti.codigo_tipo_cont_institucion')
                ->where('tipo_contenido_insti.codigo_institucion', '=', RegistroSesion::getInstitution())
                ->where('tipo_contenido_insti.codigo_estado', '=', Estado::getState('active'));
        });
    	$query->join('core.tipo_contenido', 'tipo_contenido_insti.codigo_tipo_contenido', '=', 'tipo_contenido.codigo_tipo_contenido');
		$query->where('contenido.codigo_estado', Estado::getState('active'));


		if($landing) {
			$query->where('contenido_institucion.landing_contenido', true);
		}
		$query->orderBy('contenido.fecha_contenido','desc');
		$query->orderBy('contenido.hora_contenido','desc');

		return $query->take($limit)->get();
	}

	public static function getLastFaq()
	{
		$query = Contenido::query();
		$query->select('nombre_contenido', 'url_contenido', 'url_tipo_contenido');
		
		$query->join('core.contenido_institucion', function($join) {
       		$join->on('contenido.codigo_contenido', '=', 'contenido_institucion.codigo_contenido')
				->where('contenido_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('contenido_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

      	$query->join('param.tipo_contenido_insti', function($join) {
            $join->on('contenido_institucion.codigo_tipo_cont_institucion', '=', 'tipo_contenido_insti.codigo_tipo_cont_institucion')
                ->where('tipo_contenido_insti.codigo_institucion', '=', RegistroSesion::getInstitution())
                ->where('tipo_contenido_insti.codigo_estado', '=', Estado::getState('active'));
        });
    	$query->join('core.tipo_contenido', 'tipo_contenido_insti.codigo_tipo_contenido', '=', 'tipo_contenido.codigo_tipo_contenido');

		$query->where('contenido.codigo_estado', Estado::getState('active'));
		$query->where('tipo_contenido_insti.codigo_tipo_contenido', TipoContenido::getType('platform'));

		$query->orderBy('contenido.fecha_contenido','desc');
		$query->orderBy('contenido.hora_contenido','desc');

		return $query->take(6)->get();	
	}

   	public static function getArticles()
   	{
   		$articles = [];
   		$total_entries = 0;

		$query = Contenido::query();
		$query->select('contenido.codigo_contenido', 'tipo_contenido.codigo_tipo_contenido', 'nombre_contenido','resumen_contenido', 'texto_contenido', 'imagen_contenido','contenido.codigo_usuario',
			'url_contenido','url_tipo_contenido','fecha_contenido', 'contador_like', 'contador_comentario', 'imagen_usuario', 'nickname_usuario',
			DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario"),
			DB::raw('(COALESCE(contenido.contador_like, 0) + ( COALESCE(contenido.contador_comentario,0)/5 )) as important')
		);

		$query->join('core.contenido_institucion', function($join) {
       		$join->on('contenido.codigo_contenido', '=', 'contenido_institucion.codigo_contenido')
				->where('contenido_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('contenido_institucion.codigo_estado', '=', Estado::getState('active'));
      	});
      	
    	$query->join('param.tipo_contenido_insti', function($join) {
            $join->on('contenido_institucion.codigo_tipo_cont_institucion', '=', 'tipo_contenido_insti.codigo_tipo_cont_institucion')
                ->where('tipo_contenido_insti.codigo_institucion', '=', RegistroSesion::getInstitution())
                ->where('tipo_contenido_insti.codigo_estado', '=', Estado::getState('active'));
        });
    	$query->join('core.tipo_contenido', 'tipo_contenido_insti.codigo_tipo_contenido', '=', 'tipo_contenido.codigo_tipo_contenido');
    	
		$query->join('seguridad.usuario', 'contenido.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');


		$query->where('contenido.codigo_estado', '=', Estado::getState('active'));

		if(Input::has('category')) {
			$category = Input::get('category');
 			$query->whereRaw("trim(lower(url_tipo_contenido)) = trim(lower('$category'))");
 		}

 		if(Input::has('article')) {
			$article = Input::get('article');
 			$query->whereRaw("trim(lower(url_contenido)) = trim(lower('$article'))");
 		}

 		$query->whereNotIn('contenido.imagen_contenido', [
			'https://lh6.googleusercontent.com/-NtJLiTZeioY/Uk8mE2BraXI/AAAAAAAABlc/0J7qX7azPUo/w370-h206-c/sinimagenproducto.png'
		]);

 		// Filters
		switch (Input::get('typeData')) {
		    case 'mostViewed':
     			$query->where(function($query)
		        {
		            $query->where('contenido.contador_like', '>', 0)
		                  ->orWhere('contenido.contador_comentario', '>', 0);
		        });
	        	$query->whereRaw('(contenido.contador_like + ( contenido.contador_comentario/5 )) > 0');        		
		    	break;
		}
        
        // Data
		switch (Input::get('typeData')) {
		    case 'mostViewed':
     			$data = $query->take(10)->get();

				$query->orderByRaw('important desc');
   		   		$query->orderBy('contenido.contador_like','desc');
   		   		$query->orderBy('contenido.contador_comentario','desc');
		    	break;
		   	default:
		   		// Get total posts
				$total_entries = $query->get()->count();
    			$query->skip(Input::get('offset'))->take(Input::get('limit'));
		    	break;
		}

		$query->orderBy('contenido.fecha_contenido','desc');
		$query->orderBy('contenido.hora_contenido','desc');
        
        // Get posts
		$data = $query->get();

		if(count($data) > 0) {
			foreach ($data as $article) {
				$contenido = new \stdClass();
				$contenido->codigo_contenido = $article->codigo_contenido;
				$contenido->imagen_contenido = $article->imagen_contenido;
				$contenido->url_contenido = $article->url_contenido;
				$contenido->url_tipo_contenido = $article->url_tipo_contenido;
				$contenido->fecha_contenido = $article->fecha_contenido;
				$contenido->contador_like = $article->contador_like;
				$contenido->contador_comentario = $article->contador_comentario;
				$contenido->nombre_contenido = $article->nombre_contenido;
				$contenido->nombre_corto_contenido = TuProyecto::cutFormatString($article->nombre_contenido, 60);

				$contenido->nombre_usuario = $article->nombre_usuario;
				$contenido->imagen_usuario = $article->imagen_usuario;
				$contenido->nickname_usuario = $article->nickname_usuario;
				$contenido->url_profile = $article->usuario->getProfileUrl();

				// Secure srcparams
				$contenido->srcparams = TuProyecto::encryptSrcParams([$article->codigo_contenido, Recurso::getResource('blog.gestion')]);
				$articles[] = $contenido;
			}
		}

		switch (Input::get('typeData')) {
		    case 'mostViewed':
     			return $articles;
		    default:
			  	$response = new \stdClass();
				$response->total_entries = $total_entries;
				$response->items = $articles;
		   		return $response;
		}
   	}

   	/**
	* Article Comments.
	*/

   	public function getComments()
   	{
   		$comments = $this->comentarios()
   			->select('comentario_contenido.codigo_contenido','comentario_contenido.codigo_comentario','comentario.texto_comentario','comentario.fecha_comentario','comentario.hora_comentario','comentario.contador_like','usuario.imagen_usuario','usuario.nickname_usuario','comentario.codigo_usuario',
				DB::raw("(CASE usuario.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE nombre_usuario END) as nombre_usuario")
			)
   			->join('core.comentario', 'comentario_contenido.codigo_comentario', '=', 'comentario.codigo_comentario')
			->join('seguridad.usuario', 'comentario.codigo_usuario', '=', 'usuario.codigo_usuario')
			->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario')
   			->where('comentario_contenido.codigo_estado', Estado::getState('active'))
   			->orderBy('comentario.fecha_comentario','asc')
   			->orderBy('comentario.hora_comentario','asc')
   			->get();
		$data = array();
		if(count($comments) > 0) {
			foreach ($comments as $comment) {
				$data[] = ComentarioContenido::buildComment($comment);
			}
		}
		return $data;
   	}

	/**
	 * Build Article.
	 */
   	public static function buildArticle($article)
   	{
		$object = new \stdClass();

		$object->codigo_contenido = TuProyecto::encryptSrcParams([$article->codigo_contenido]);
		$object->nombre_contenido = $article->nombre_contenido;
		$object->nombre_corto_contenido =  TuProyecto::cutStrictFormatString($article->nombre_contenido, 70);

		$object->codigo_tipo_contenido = $article->codigo_tipo_contenido;
		$object->imagen_contenido = $article->imagen_contenido;
		$object->resumen_contenido = $article->resumen_contenido;
		$object->url_contenido = $article->url_contenido;
		$object->texto_contenido = $article->texto_contenido;
		$object->fecha_contenido = $article->fecha_contenido;
		$object->url_tipo_contenido = $article->categoria->url_tipo_contenido;
		$object->nombre_tipo_contenido = $article->categoria->nombre_tipo_contenido;
		$object->time_ago = TuProyecto::timeAgo($article->fecha_contenido, $article->hora_contenido);

		$object->contador_like = $article->contador_like;
		$object->contador_comentario = $article->contador_comentario;

		// Get data User
		$object->nombre_usuario = $article->nombre_usuario;
		$object->imagen_usuario = $article->imagen_usuario;
		$object->nickname_usuario = $article->nickname_usuario;

		$object->url_profile = $article->usuario->getProfileUrl();

		// Secure srcparams
		$object->srcparams = TuProyecto::encryptSrcParams([$article->codigo_contenido, Recurso::getResource('blog.gestion')]);
		return $object;
   	}

   	/**
	 * Defining Relations
	*/

	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','codigo_usuario');
    }

    public function categoria()
    {
        return $this->hasOne('App\TipoContenido','codigo_tipo_contenido','codigo_tipo_contenido');
    }

    public function comentarios()
    {
        return $this->hasMany('App\ComentarioContenido','codigo_contenido','codigo_contenido');
    }
}