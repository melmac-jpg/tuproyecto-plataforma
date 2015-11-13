<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use DB, Input, Auth, Validator, URL, Lang;

use TuProyecto, SendEmail;

use App\Usuario, App\Contenido, App\RegistroSesion;

class Muro extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.muro';

	protected $primaryKey = 'codigo_muro';

	public $timestamps = false;

	protected $fillable = array('metadatos_muro', 'texto_muro');

    public static function getVisibility($visibility)
    {
    	switch ($visibility) :
		    case 'private': return 0;
		    case 'public': return 1;
			default: return 'Not visibility identified';
		endswitch;
    }

	public function isValid($data)
	{
		$rules = array(
			'metadatos_muro' => 'required',
			'texto_muro' => 'required',
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	/**
	 * Search posts wall.
	 */
   	public static function search()
   	{
        $query = Muro::query(); 
		$query->select('muro.*', 'institucion.*', 'usuario.*', 'muro.codigo_usuario as owner', 'usuariom.nickname_usuario as nickname_reference', 
			DB::raw('(COALESCE(muro.contador_like, 0) + ( COALESCE(muro.contador_comentario,0)/5 )) as important'),	
			DB::raw("(usuario.nombre_usuario || ' ' || usuario.primer_apellido_usuario) as nombre_usuario"), 
        	DB::raw("(usuariom.nombre_usuario || ' ' || usuariom.primer_apellido_usuario) as nombre_reference")
		);
		$query->join('seguridad.usuario as usuario', 'muro.codigo_usuario', '=', 'usuario.codigo_usuario');

		// User wall
		$query->leftjoin('seguridad.usuario as usuariom', function($join) {
    		$join->on('muro.codigo_recurso_modulo', '=', 'usuariom.codigo_usuario');
    		$join->where('muro.codigo_modulo', '=', Modulo::getModule('users'));
		});

		// Dynamic Filters
     	// Get posts wall (all, institution, friends, important, user). Default option 'all'
		if (Input::has('wall')) {
			switch (Input::get('wall')) {
			    case 'institution':
         			$query->where('usuario.codigo_institucion', '=', Auth::user()->codigo_institucion);
			        break;
			    case 'friends':
		    		$query->join('core.red_usuario', function($join) {
	            		$join->on('red_usuario.seg_codigo_usuario', '=', 'muro.codigo_usuario');
	            		$join->where('red_usuario.codigo_usuario', '=', Auth::user()->codigo_usuario);
	            		$join->where('red_usuario.codigo_estado', '=', Estado::getState('active'));
					});
					break;
				case 'important':
					$query->where(function($query)
		            {
		                $query->where('muro.contador_like', '>', 0)
		                      ->orWhere('muro.contador_comentario', '>', 0);
		            });
                    $query->whereRaw('(muro.contador_like + ( muro.contador_comentario/5 )) > 0');
					break;
				case 'user':
					// Decrypt src-params
					if(!Input::has('srcparams-user')){
						App::abort(403);
					}

					list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('srcparams-user'));
					if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
						App::abort(403);
					}
         			$query->whereRaw('(muro.codigo_usuario = '.$codigo_usuario.' OR ((muro.codigo_modulo = '.Modulo::getModule('users').'  AND muro.codigo_recurso_modulo = '.$codigo_usuario.')))');
			        break;
			}
        }

        // Get filter posts wall
		if (Input::has('filter')) {
         	$query->where('muro.texto_muro', 'ilike', '%'.Input::get('filter').'%');
		}

		$query->where('muro.visibilidad_muro', Muro::getVisibility('public'));
		$query->where('muro.codigo_estado', Estado::getState('active'));

		// Validate privacy wall institucion
		$query->join('core.muro_institucion', function($join) {
        	$join->on('muro.codigo_muro', '=', 'muro_institucion.codigo_muro')
    			->where('muro_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('muro_institucion.codigo_estado', '=', Estado::getState('active'));
      	});	
		$query->join('param.institucion', 'muro_institucion.codigo_institucion', '=', 'institucion.codigo_institucion');
		
		// Get total posts
   		$total_entries = $query->count();

   		// Dynamic Orders
		if (Input::has('wall')) {
			switch (Input::get('wall')) {
			    case 'important':
               		$query->orderByRaw('important desc');
       		   		$query->orderBy('muro.contador_like','desc');
       		   		$query->orderBy('muro.contador_comentario','desc');
			        break;
			}
		}

   		$query->orderBy('muro.fecha_muro','desc');
   		$query->orderBy('muro.hora_muro','desc');

   		// Get posts
   		$posts = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		$data = array();
		if(count($posts) > 0) {
			foreach ($posts as $post) {
				$data[] = Muro::buildPosts($post);
			}
   		}

   		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $data;
   		return $response;
   	}

   	public static function getPosts($codigo_muro)
   	{
   		$query = Muro::query();
        $query->select('muro.*','usuario.*','institucion.*', 'muro.codigo_usuario as owner', 'usuariom.nickname_usuario as nickname_reference',
        	DB::raw("(usuario.nombre_usuario || ' ' || usuario.primer_apellido_usuario) as nombre_usuario"), 
        	DB::raw("(usuariom.nombre_usuario || ' ' || usuariom.primer_apellido_usuario) as nombre_reference"));
		$query->join('seguridad.usuario', 'muro.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->join('param.institucion', 'usuario.codigo_institucion', '=', 'institucion.codigo_institucion');
		// User wall
		$query->leftjoin('seguridad.usuario as usuariom', function($join) {
    		$join->on('muro.codigo_recurso_modulo', '=', 'usuariom.codigo_usuario');
    		$join->where('muro.codigo_modulo', '=', Modulo::getModule('users'));
		});
		$query->where('muro.codigo_muro', $codigo_muro);
		return $query->first();
   	}

	/**
	 * Global data Wall.
	 */
	public static function getGlobalData()
    {    	
		$lastUsers = Usuario::getLastUsers();
		$lastArticles = Contenido::getLastArticlesWall();
    	return array(
    			'lastUsers' => $lastUsers,
    			'lastArticles' => $lastArticles    			
    		);
    }

   	/**
	 * Build forum.
	 */
   	public static function buildPosts($post)
   	{
		$object = new \stdClass();
		$object->codigo_muro = $post->codigo_muro;
		$object->texto_muro = $post->texto_muro;
		$object->metadatos_muro = $post->metadatos_muro;
		$object->time_ago = TuProyecto::timeAgo($post->fecha_muro, $post->hora_muro);

		$object->puntos_usuario = $post->contador_gamification;
		$object->medallas_usuario = 0;
		$object->ranking_usuario = $post->posicion_gamification;
		$object->imagen_usuario = $post->imagen_usuario;
		$object->nombre_usuario = $post->nombre_usuario;
		$object->nickname_usuario = $post->nickname_usuario;
		$object->nombre_institucion = $post->sigla_institucion;
		$object->background_body = Institucion::color($post->codigo_institucion);

		$object->nombre_reference = $post->nombre_reference;
		$object->nickname_reference = $post->nickname_reference;

		$object->contador_comentario = $post->contador_comentario;
		$object->contador_like = $post->contador_like;
		$object->owner = Auth::user()->codigo_usuario == $post->owner ? true : false;

		// Secure srcparams
		$object->srcparams = TuProyecto::encryptSrcParams([$post->codigo_muro, Recurso::getResource('muro.gestion')]);
		return $object;
   	}

   	/**
	 * Job Queue notification mail.
	 */
   	public function notification($job, $data)
   	{
		$wall = Muro::find($data['codigo_muro']);
		if(!$wall instanceof Muro) {
			throw new Exception("Muro not found");
		}

		if($wall->codigo_modulo === Modulo::getModule('users')) {
			// Mail notification
			$data = [];
			$data['_template'] = 'emails.wall.individual';
	
			$user = Usuario::find($wall->codigo_recurso_modulo);
			if(!$user instanceof Usuario) {
				throw new Exception("Usuario not found");
			}
			
			$data['_url_user_action'] = URL::route('usuario.nickname', array('nickname' => $wall->usuario->nickname_usuario), false);

			$data['_subject'] = Lang::get('wall.mail.individual.subject', array('user' => $wall->usuario->getName()));
			$data['_to'] = $user->correo_electronico;
			$data['_to_name'] = $user->getName();
			$data['_institution'] = $user->codigo_institucion;

			$data['comment'] = $wall->texto_muro;
			$data['url_wall'] = URL::route('usuario.nickname', array('nickname' => $user->nickname_usuario), false);
			SendEmail::notification($data);	
		}

		// Delete Job
		$job->delete();
	}

   	/**
	 * Get comments wall.
	 */
  	public function getComments()
   	{
   		$comments = $this->comentarios()
   			->join('core.comentario', 'comentario_muro.codigo_comentario', '=', 'comentario.codigo_comentario')
			->join('seguridad.usuario', 'comentario.codigo_usuario', '=', 'usuario.codigo_usuario')
			->join('param.institucion', 'institucion.codigo_institucion', '=', 'usuario.codigo_institucion')
   			->where('core.comentario_muro.codigo_estado', Estado::getState('active'))
   			->orderBy('comentario.fecha_comentario','asc')
   			->orderBy('comentario.hora_comentario','asc')
   			->get();
		$data = array();
		if(count($comments) > 0) {
			foreach ($comments as $comment) {
				$data[] = ComentarioMuro::buildComment($comment);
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

   	public function comentarios()
    {
        return $this->hasMany('App\ComentarioMuro','codigo_muro','codigo_muro');
    }

}
