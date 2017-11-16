<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models;

use DB, Input, Auth, Validator, URL, Lang, Log;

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

	protected $fillable = ['metadatos_muro', 'texto_muro', 'codigo_modulo', 'codigo_recurso_modulo'];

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
			'texto_muro' => 'required',
			'codigo_modulo' => 'required'
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function store($data)
	{
		try
		{
			// Wall
			$muro = new self;
			if (!$muro->isValid($data)) {
				throw new \Exception($muro->errors);
			}
			$muro->fill($data);
			$muro->texto_muro = strip_tags(trim($muro->texto_muro),'<br><a>');
			$muro->visibilidad_muro = self::getVisibility('public');
			$muro->codigo_estado = Estado::getState('active');
			$muro->codigo_usuario = Auth::user()->codigo_usuario;

   			// Channel
			if(isset($data['url_canal']) && !empty($data['url_canal'])) {
   				$channel = Canal::where('url_canal', $data['url_canal'])->where('canal.codigo_institucion', RegistroSesion::getInstitution())->first();
   				if(!$channel instanceof Canal) {
   					throw new \Exception("No existe canal {$data['url_canal']}");
   				}
   				$muro->codigo_canal = $channel->codigo_canal;
   			}

			// if(Input::has('srcparams-user')) {
			// 	// Decrypt src-params
			// 	list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('srcparams-user'));
			// 	if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
			// 		App::abort(403);
			// 	}
			// 	if(Auth::user()->codigo_usuario !== $codigo_usuario) {
			// 		$muro->codigo_recurso_modulo = $codigo_usuario;
			// 	}
			// }

			$muro->fecha_muro = date('Y-m-d');
			$muro->hora_muro = date('H:i:s');
			$muro->save();

 			// Wall institution
   			$wallInstitution = new MuroInstitucion;
   			$wallInstitution->codigo_muro = $muro->codigo_muro;
   			$wallInstitution->codigo_institucion = RegistroSesion::getInstitution();
			$wallInstitution->codigo_estado = Estado::getState('active');
   			$wallInstitution->save();

			// Return
			return $muro;
		}catch(\Exception $e){
			throw new \Exception($e->getMessage());
		}
	}

	/**
	 * Search posts wall.
	 */
   	public static function search()
   	{
        $query = Muro::query();
		$query->select('muro.*', 'usuario.*', DB::raw("COALESCE(usuario.imagen_usuario, '') as imagen_usuario"), 'muro.codigo_usuario as owner', 'usuariom.nickname_usuario as nickname_reference', 'nombre_ciudad', 'nombre_pais', 'nombre_especialidad', 'nombre_nivel_educacion',
			DB::raw("usuario.nombre_usuario as nombre_usuario"), DB::raw("usuariom.nombre_usuario as nombre_reference")
		);
		$query->join('seguridad.usuario as usuario', 'muro.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		$query->leftjoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');
		$query->leftjoin('core.especialidad', 'persona.codigo_especialidad', '=', 'especialidad.codigo_especialidad');
		$query->leftjoin('core.nivel_educacion', 'persona.codigo_nivel_educacion', '=', 'nivel_educacion.codigo_nivel_educacion');

		// User wall
		$query->leftjoin('seguridad.usuario as usuariom', function($join) {
    		$join->on('muro.codigo_recurso_modulo', '=', 'usuariom.codigo_usuario');
    		$join->where('muro.codigo_modulo', '=', Modulo::getModule('users'));
		});

		// Dynamic Filters
     	// Get posts wall (all, institution, friends, important, user). Default option 'all'
		if (Input::has('wall')) {
			switch (Input::get('wall')) {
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

		// Filter channel
		if (Input::has('url_canal')) {
			$query->join('core.canal', 'muro.codigo_canal', '=', 'canal.codigo_canal');
			$query->where('canal.codigo_institucion', RegistroSesion::getInstitution());
			$query->where('canal.url_canal', Input::get('url_canal'));
		}else{
			$query->whereNull('muro.codigo_canal');
		}

		$query->where('muro.visibilidad_muro', Muro::getVisibility('public'));
		$query->where('muro.codigo_estado', Estado::getState('active'));

		// Validate privacy wall institucion
		$query->join('core.muro_institucion', function($join) {
        	$join->on('muro.codigo_muro', '=', 'muro_institucion.codigo_muro')
    			->where('muro_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('muro_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		// Get total posts
   		$total_entries = $query->count();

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
        $query->select('muro.*','usuario.*', DB::raw("COALESCE(usuario.imagen_usuario, '') as imagen_usuario"), 'muro.codigo_usuario as owner', 'usuariom.nickname_usuario as nickname_reference', 'nombre_ciudad', 'nombre_pais', 'nombre_especialidad', 'nombre_nivel_educacion',
			DB::raw("usuario.nombre_usuario as nombre_usuario"), DB::raw("usuariom.nombre_usuario as nombre_reference")
        );
		$query->join('seguridad.usuario', 'muro.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		$query->leftjoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');
		$query->leftjoin('core.especialidad', 'persona.codigo_especialidad', '=', 'especialidad.codigo_especialidad');
		$query->leftjoin('core.nivel_educacion', 'persona.codigo_nivel_educacion', '=', 'nivel_educacion.codigo_nivel_educacion');

		// User wall
		$query->leftjoin('seguridad.usuario as usuariom', function($join) {
    		$join->on('muro.codigo_recurso_modulo', '=', 'usuariom.codigo_usuario');
    		$join->where('muro.codigo_modulo', '=', Modulo::getModule('users'));
		});

		$query->where('muro.codigo_muro', $codigo_muro);
		return $query->first();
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
		$object->nombre_ciudad = $post->nombre_ciudad;
		$object->nombre_pais = $post->nombre_pais;
		$object->profesion_usuario = $post->profesion_usuario;
		$object->nombre_especialidad = $post->nombre_especialidad;
		$object->nombre_nivel_educacion = $post->nombre_nivel_educacion;

		$object->nombre_reference = $post->nombre_reference;
		$object->nickname_reference = $post->nickname_reference;

		$object->contador_comentario = $post->contador_comentario;
		$object->contador_like = $post->contador_like;
		// $object->owner = Auth::user()->codigo_usuario == $post->owner ? true : false;

		$object->url_profile = $post->usuario->getProfileUrl();
		// Secure srcparams
		$object->srcparams = TuProyecto::encryptSrcParams([$post->codigo_muro, Recurso::getResource('muro.gestion')]);
		return $object;
   	}

   	/**
	 * Job Queue notification mail.
	 */
   	public function notification($job, $parameters)
   	{
   		try
   		{
			$wall = Muro::find($parameters['codigo_muro']);
			if(!$wall instanceof Muro) {
				throw new Exception("Muro not found");
			}

			if($wall->codigo_modulo === Modulo::getModule('users')) {
				// Mail notification
				$data = [];
				$data['_template'] = 'emails.wall.individual';
				$data['_inst'] = $parameters['codigo_institucion'];

				$user = Usuario::find($wall->codigo_recurso_modulo);
				if(!$user instanceof Usuario) {
					throw new Exception("Usuario not found");
				}

				$data['_url_user_action'] = $wall->usuario->getProfileUrl();

				$data['_subject'] = Lang::get('wall.mail.individual.subject', array('user' => $wall->usuario->nombre_usuario));
				$data['_to'] = $user->correo_electronico;
				$data['_to_name'] = $user->nombre_usuario;

				$data['comment'] = $wall->texto_muro;
				$data['url_wall'] = URL::route('usuario.nickname', array('nickname' => $user->nickname_usuario), false);
				SendEmail::notification($data);
			}

			// Delete Job
			$job->delete();

		}catch(\Exception $e){
			Log::error(sprintf('%s:%s', 'Muro notification', $e->getMessage()));
        }
	}

   	/**
	 * Get comments wall.
	 */
  	public function getComments()
   	{
   		$comments = $this->comentarios()
   			->join('core.comentario', 'comentario_muro.codigo_comentario', '=', 'comentario.codigo_comentario')
			->join('seguridad.usuario', 'comentario.codigo_usuario', '=', 'usuario.codigo_usuario')
			->join('core.usuario_institucion', function($join) {
	       		$join->on('usuario.codigo_usuario', '=', 'usuario_institucion.codigo_usuario')
					->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
					->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
	      	})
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
