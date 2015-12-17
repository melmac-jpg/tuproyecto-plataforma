<?php

namespace App;

use Illuminate\Auth\UserTrait;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;

use TuProyecto, SendEmail;

use Cookie, Config, DB, Auth, Lang, Input, App, Validator, Hash, URL;

use App\Models;

class Usuario extends Model implements AuthenticatableContract, CanResetPasswordContract {
	use Authenticatable, CanResetPassword;

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'seguridad.usuario';

	protected $primaryKey = 'codigo_usuario';

	public $timestamps = false;

	public $errors;

	/**
	 * The attributes excluded from the model's JSON form.
	 *
	 * @var array
	 */
	protected $hidden = ['password', 'remember_token'];

	protected $fillable = ['correo_electronico', 'nombre_usuario', 'primer_apellido_usuario', 'segundo_apellido_usuario', 'nickname_usuario', 'codigo_estado', 'codigo_ciudad', 'codigo_institucion', 'password', 'biografia_usuario', 'imagen_usuario', 'fecha_nacimiento_usuario', 'codigo_canal_registro', 'profesion_usuario', 'codigo_ciudad', 'telefono_usuario', 'movil_usuario', 'genero_usuario', 'estado_civil', 'barrio_usuario', 'direccion_usuario', 'pagina_web_usuario', 'experiencia_usuario', 'twitter_usuario', 'facebook_usuario', 'linkedin_usuario', 'identificacion_usuario'];

 	/**
	 * Marital status
	 *
	 * @var array
	 */
 	public static $maritalStatus = [1 => 'Soltero', 2 => 'Casado', 3 => 'Divorciado', 4 => 'Viudo', 5 => 'Union Libre'];

 	/**
	 * Marital status
	 *
	 * @var array
	 */
 	public static $gender = [1 => 'Masculino', 2  => 'Femenino'];

	public function isValid($data)
	{
		$rules = [
			'nombre_usuario' => 'required|max:250',
			'primer_apellido_usuario' => 'required|max:250',
			'correo_electronico' => 'email|unique:pgsql.seguridad.usuario'
		];

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public static function getDataUsers()
   	{
   		$dataUsers = [];
		$query = Usuario::query();
		$query->select('usuario.*', 'nombre_ciudad', 'nombre_pais','usuario_institucion.codigo_usuario_institucion', DB::raw('(CASE WHEN mentor.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS mentor'), DB::raw('(CASE WHEN entrepreneur.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS entrepreneur'), DB::raw('(CASE WHEN investor.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS investor'),
			(Auth::check() ? DB::raw(sprintf('%s %s', RedUsuario::$raw_friendship, 'as state_friendship')) : DB::raw('\'\' as state_friendship'))
		);
		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');
		// Network Users 
		$query->leftjoin('core.red_usuario', function($join) {
			$join->on('usuario.codigo_usuario', '=', 'red_usuario.seg_codigo_usuario')
				->where('red_usuario.codigo_usuario', '=', Auth::user()->codigo_usuario )
				->where('red_usuario.codigo_institucion', '=', RegistroSesion::getInstitution());
        });
		// Roles user
		$query->join('core.usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('usuario_institucion.codigo_estado', '!=', Estado::getState('removed'));
        });
        // Mentor
		$query->leftjoin('core.rol_usuario_institucion as mentor', function($join) {
			$join->on('mentor.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('mentor.codigo_rol_comunidad', '=', RolInstitucion::getRole('mentor'))
				->where('mentor.codigo_estado', '=', Estado::getState('active'));
        });
        // Entrepreneur
        $query->leftjoin('core.rol_usuario_institucion as entrepreneur', function($join) {
			$join->on('entrepreneur.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('entrepreneur.codigo_rol_comunidad', '=', RolInstitucion::getRole('entrepreneur'))
				->where('entrepreneur.codigo_estado', '=', Estado::getState('active'));
        });
        // Investor
        $query->leftjoin('core.rol_usuario_institucion as investor', function($join) {
			$join->on('investor.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('investor.codigo_rol_comunidad', '=', RolInstitucion::getRole('investor'))
				->where('investor.codigo_estado', '=', Estado::getState('active'));
        });  
        // State friendship
        $query->leftjoin('core.red_usuario as invitation', function($join) {
			$join->on('usuario.codigo_usuario', '=', 'invitation.seg_codigo_usuario')
				->where('invitation.codigo_usuario', '=', Auth::user()->codigo_usuario)
				->where('invitation.codigo_institucion', '=', RegistroSesion::getInstitution());
        });
        $query->leftjoin('core.red_usuario as answer', function($join) {
			$join->on('usuario.codigo_usuario', '=', 'answer.codigo_usuario')
				->where('answer.seg_codigo_usuario', '=', Auth::user()->codigo_usuario)
				->where('answer.codigo_institucion', '=', RegistroSesion::getInstitution());
        });
        
		$query-> where('usuario.codigo_estado', Estado::getState('active'));
		$query-> where('usuario.codigo_usuario', '!=', Auth::user()->codigo_usuario);
		$query->whereRaw('(usuario.nombre_usuario IS NOT NULL and usuario.nombre_usuario != \'\')');
		$query->whereRaw('(usuario.nickname_usuario IS NOT NULL and usuario.nickname_usuario != \'\')');
		$query->whereRaw(sprintf('%s != \'friend\'', RedUsuario::$raw_friendship));
		// Filters
		if(Input::has('city')) {
	 		$query->where('usuario.codigo_ciudad', Input::get('city'));
 		}
 		if(Input::has('rol')) {
	      	$query->leftjoin('core.rol_usuario_institucion', function($join) {
				$join->on('rol_usuario_institucion.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
					  ->where('rol_usuario_institucion.codigo_rol_comunidad', '=', Input::get('rol'))
					  ->where('rol_usuario_institucion.codigo_estado', '=', Estado::getState('active'));
	        });	
	      	$query->join('core.rol_institucion', 'rol_usuario_institucion.codigo_rol_comunidad', '=', 'rol_institucion.codigo_rol_comunidad');
	    } 
	    if(Input::has('user')) {
			$query->whereRaw("(COALESCE(trim(nombre_usuario), '') || ' ' || COALESCE(trim(primer_apellido_usuario), '') || ' ' || COALESCE(trim(segundo_apellido_usuario), '')) ilike '%".Input::get('user')."%'");
 		}

 		if(Input::has('nickname')) {
			$query->whereRaw("trim(lower(nickname_usuario)) ilike trim(lower('%".Input::get('nickname')."%'))");
 		}
		
		// Get count posts 
		$total_entries = $query->count();
		// Orders
		$query->orderByRaw('COALESCE(answer.codigo_usuario, invitation.codigo_usuario, 0) desc');
		$query->orderBy('usuario.nombre_usuario', 'asc');
		$query->orderBy('usuario.primer_apellido_usuario', 'asc');
		$query->orderBy('usuario.segundo_apellido_usuario', 'asc');
		// Get posts
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();
		if(count($data) > 0) {
			foreach ($data as $user) {
				$dataUsers[] = Usuario::buildUser($user);
			}
		}
		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $dataUsers;
   		return $response;
   	}

	public static function getMaritalStatus($status)
	{
		if(in_array($status, array_keys(Usuario::$maritalStatus))) {
			return Usuario::$maritalStatus[$status];
		}
		return '';
	}

	public static function getGender($gender)
	{
		if(in_array($gender, array_keys(Usuario::$gender))) {
			return Usuario::$gender[$gender];
		}
		return '';
	}

	public function isValidUpdate($data)
	{
		$rules = array(
			'correo_electronico' => 'email|unique:pgsql.seguridad.usuario,correo_electronico,'.$this->codigo_usuario.',codigo_usuario',
			'nickname_usuario' => 'max:15|unique:pgsql.seguridad.usuario,nickname_usuario,'.$this->codigo_usuario.',codigo_usuario',
			'fecha_nacimiento_usuario' => 'date_format:Y-m-d'
		);

		$validator = Validator::make($data, $rules);
		if ($validator->passes()) {
			return true;
		}
		$this->errors = $validator->errors();
		return false;
	}

	public function setNicknameUsuarioAttribute($nickname)
	{
		if (!empty($nickname)) {
			$this->attributes['nickname_usuario'] = trim(strtolower($nickname));
		}
	}

	public function setPasswordAttribute($pass)
	{
    	if (!empty($pass)) {
            $this->attributes['password'] = Hash::make($pass);
        }
	}

	public function getImagenUsuarioAttribute()
	{
		return $this->attributes['imagen_usuario'] ? $this->attributes['imagen_usuario'] : Config::get('tuproyecto.avatar_image');
	}

	public function getDateBirth()
	{
		$date['year'] = ''; $date['month'] = '';  $date['day'] = '';
		if( $this->attributes['fecha_nacimiento_usuario'] ) {
			list($date['year'], $date['month'], $date['day']) = explode('-', $this->attributes['fecha_nacimiento_usuario']);
		}
		return (object) $date; 
	}

	public function getRolInstitution()
	{
		$query = Usuario::query();
		$query->select( DB::raw('(CASE WHEN mentor.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS mentor'), DB::raw('(CASE WHEN entrepreneur.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS entrepreneur'), DB::raw('(CASE WHEN investor.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS investor'));

		// Roles user
		$query->leftjoin('core.usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
        });
        // Mentor
		$query->leftjoin('core.rol_usuario_institucion as mentor', function($join) {
			$join->on('mentor.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('mentor.codigo_rol_comunidad', '=', RolInstitucion::getRole('mentor'))
				->where('mentor.codigo_estado', '=', Estado::getState('active'));
        });
        // Entrepreneur
        $query->leftjoin('core.rol_usuario_institucion as entrepreneur', function($join) {
			$join->on('entrepreneur.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('entrepreneur.codigo_rol_comunidad', '=', RolInstitucion::getRole('entrepreneur'))
				->where('entrepreneur.codigo_estado', '=', Estado::getState('active'));
        });
        // Investor
        $query->leftjoin('core.rol_usuario_institucion as investor', function($join) {
			$join->on('investor.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('investor.codigo_rol_comunidad', '=', RolInstitucion::getRole('investor'))
				->where('investor.codigo_estado', '=', Estado::getState('active'));
        });
        $query->where('usuario.codigo_usuario', '=', $this->attributes['codigo_usuario']);
		return $query->first();
	}

	public function getName() {
		return ucwords(strtolower("{$this->attributes['nombre_usuario']} {$this->attributes['primer_apellido_usuario']}"));
	}

	public function getFullName() {
		return ucwords(strtolower("{$this->attributes['nombre_usuario']} {$this->attributes['primer_apellido_usuario']} {$this->attributes['segundo_apellido_usuario']}"));
	}

	public function nickname(){
		return substr("@{$this->attributes['nickname_usuario']}", 0, 16);
	}

	public static function getUser($nickname)
   	{
		return Usuario::whereRaw("trim(lower(nickname_usuario)) = trim(lower('$nickname'))")
			->whereRaw("trim(lower(nickname_usuario)) != ''")
			->whereNotNull('nickname_usuario')->first();
   	}

   	public static function getDataUser($nickname)
   	{
   		$query = Usuario::query();
		$query->select('usuario.*', 'nombre_ciudad', 'nombre_pais', 'usuario_institucion.codigo_usuario_institucion', DB::raw('(CASE WHEN mentor.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS mentor'), DB::raw('(CASE WHEN entrepreneur.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS entrepreneur'), DB::raw('(CASE WHEN investor.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS investor'),
			(Auth::check() ? DB::raw(RedUsuario::$raw_friendship) : DB::raw('\'\' as state_friendship'))
		);

		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		// Roles user
		$query->join('core.usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('usuario_institucion.codigo_estado', '!=', Estado::getState('removed'));
        });

        // Mentor
		$query->leftjoin('core.rol_usuario_institucion as mentor', function($join) {
			$join->on('mentor.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('mentor.codigo_rol_comunidad', '=', RolInstitucion::getRole('mentor'))
				->where('mentor.codigo_estado', '=', Estado::getState('active'));
        });
        // Entrepreneur
        $query->leftjoin('core.rol_usuario_institucion as entrepreneur', function($join) {
			$join->on('entrepreneur.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('entrepreneur.codigo_rol_comunidad', '=', RolInstitucion::getRole('entrepreneur'))
				->where('entrepreneur.codigo_estado', '=', Estado::getState('active'));
        });
        // Investor
        $query->leftjoin('core.rol_usuario_institucion as investor', function($join) {
			$join->on('investor.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
				->where('investor.codigo_rol_comunidad', '=', RolInstitucion::getRole('investor'))
				->where('investor.codigo_estado', '=', Estado::getState('active'));
        });  

        // State friendship
        if(Auth::check()) {
	        $query->leftjoin('core.red_usuario as invitation', function($join) {
				$join->on('usuario.codigo_usuario', '=', 'invitation.seg_codigo_usuario')
					->where('invitation.codigo_usuario', '=', Auth::user()->codigo_usuario)
					->where('invitation.codigo_institucion', '=', RegistroSesion::getInstitution());
	        });

	        $query->leftjoin('core.red_usuario as answer', function($join) {
				$join->on('usuario.codigo_usuario', '=', 'answer.codigo_usuario')
					->where('answer.seg_codigo_usuario', '=', Auth::user()->codigo_usuario)
					->where('answer.codigo_institucion', '=', RegistroSesion::getInstitution());
	        });
        }

		$query->whereRaw("trim(lower(nickname_usuario)) = trim(lower('$nickname'))");
		$query->whereRaw("trim(lower(nickname_usuario)) != ''");
		$query->whereNotNull('nickname_usuario');

		// echo $query->toSql();
		// die();
		// var_dump('hola mundo');
		return $query->first();
   	}

   	public static function getUserMail($email)
   	{
		return Usuario::whereRaw("trim(lower(correo_electronico)) = trim(lower('$email'))")
			->whereRaw("trim(lower(correo_electronico)) != ''")
			->whereNotNull('correo_electronico')->first();
   	}

   	public static function validateUserNickName($nickname)
   	{
   		$user = Usuario::getUser($nickname);
		if(!$user instanceof Usuario) {
			return true;
		}
		return false;
   	}

	public static function getNickName($nombre_usuario, $primer_apellido_usuario)
	{
		if(isset($nombre_usuario) && !empty($nombre_usuario) && !empty($primer_apellido_usuario) && isset($primer_apellido_usuario))
		{
			$letters = 1;
			$nickname = strtolower(substr($nombre_usuario, 0, $letters).$primer_apellido_usuario);
			$existeusuario = Usuario::validateUserNickName($nickname);
			$letters++;
			while($existeusuario != true && $letters <= strlen(trim($nombre_usuario))) {
				$nickname = strtolower(substr($nombre_usuario, 0, $letters).$primer_apellido_usuario);
				$existeusuario = Usuario::validateUserNickName($nickname);
				$letters++;
			}
			if($existeusuario) {
				return $nickname;
			}
		}
		return strtolower(substr(uniqid(), 0, 15));
	}

	public static function getLastUsers()
	{
		$codigo_institucion = Cookie::get('_inst_key',Config::get('tuproyecto.key'));
		$privacidad_institucion = Cookie::get('_inst_privacy', Config::get('tuproyecto.privacy'));
		$query = Usuario::query();
		$query->select('usuario.codigo_usuario', 'nombre_usuario', 'imagen_usuario', 'nickname_usuario');

		$query->join('core.usuario_institucion', function($join) use($codigo_institucion, $privacidad_institucion) {
        $join->on('usuario.codigo_usuario', '=', 'usuario_institucion.codigo_usuario')
			->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
			if($privacidad_institucion) {
    			$join->where('usuario_institucion.codigo_institucion', '=', $codigo_institucion);
			}
      	});
		$query->join('param.institucion', 'usuario_institucion.codigo_institucion', '=', 'institucion.codigo_institucion');
		$query->where('institucion.privacidad_institucion', '=', $privacidad_institucion);

		$query->groupBy('usuario.codigo_usuario');
		$query->orderBy('usuario.codigo_usuario','desc');

		return $query->take(12)->get();
	}

	public function getReminderEmail()
	{
		return $this->correo_electronico;
	}

	public static function store($data)
	{
		DB::beginTransaction();
		try {
			$user = new Usuario;
			// Basic data validate
			if (!$user->isValid($data)) {
				throw new \Exception($user->errors);
			}

			// User
			$user->fill($data);
			$user->codigo_institucion = RegistroSesion::getInstitution();
			$user->codigo_estado = Estado::getState('confirm');
			// Valid requiere validation confirm email
			if(!RegistroSesion::getConfirmEmail()) {
				$user->codigo_estado = Estado::getState('active');
			}
			$user->nickname_usuario = Usuario::getNickName($user->nombre_usuario, $user->primer_apellido_usuario);
			$user->save();

			// User institution
	      	$userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario);
			// Role user institution
			if(isset($data['entrepreneur'])) {
				RolUsuarioInstitucion::addRolUsuarioInstitucion($userInstitution->codigo_usuario_institucion, RolInstitucion::getRole('entrepreneur'));
			}
			if(isset($data['mentor'])) {
				RolUsuarioInstitucion::addRolUsuarioInstitucion($userInstitution->codigo_usuario_institucion, RolInstitucion::getRole('mentor'));
			}
			if(isset($data['investor'])) {
				RolUsuarioInstitucion::addRolUsuarioInstitucion($userInstitution->codigo_usuario_institucion, RolInstitucion::getRole('investor'));
				// Survey investor by default
				$userSurvey = new UsuarioEncuesta();
				$userSurvey->codigo_encuesta = Encuesta::getSurvey('angels');
				$userSurvey->codigo_usuario = $user->codigo_usuario;
				$userSurvey->codigo_estado = Estado::getState('active');
				$userSurvey->fecha_usuario_encuesta = date('Y-m-d');
				$userSurvey->hora_usuario_encuesta = date('H:i:s');
				$userSurvey->save();
			}

			// Commit Transaction
			DB::commit();
			// Return
			return $user;
		}catch(\Exception $e){
		    DB::rollback();
			throw new \Exception($e->getMessage());
		}
	}

	public static function prepareAcl()
	{
		// if(!Cache::has('actions' . Auth::user()->id)) {
  //           foreach (Auth::user()->perfil->acoes as $acao) {
  //               $actions[] = $acao->metodo;
  //           }
  //           Cache::put('actions' . Auth::user()->id, $actions, 120);
  //       }
		// var_dump('Hola mundo');
		// die();
	}

	/**
	 * Build User.
	*/
   	public static function buildUser($user)
   	{

		$object = new \stdClass();
		$object->id = $user->codigo_usuario;
		$object->codigo_usuario = TuProyecto::encryptSrcParams([$user->codigo_usuario]);
		$object->nombre_usuario = $user->nombre_usuario;
		$object->primer_apellido_usuario = $user->primer_apellido_usuario;
		$object->segundo_apellido_usuario = $user->segundo_apellido_usuario;
		$object->nickname_usuario = $user->nickname_usuario;
		$object->imagen_usuario = $user->imagen_usuario;
		$object->biografia_usuario = $user->biografia_usuario;
		$object->experiencia_usuario = $user->experiencia_usuario;
		$object->fecha_nacimiento_usuario = $user->fecha_nacimiento_usuario;
		$object->pagina_web_usuario = $user->pagina_web_usuario;
		$object->profesion_usuario = $user->profesion_usuario;
		$object->codigo_ciudad = $user->codigo_ciudad;
		$object->nombre_ciudad = $user->nombre_ciudad;
		$object->nombre_pais = $user->nombre_pais;
		$object->codigo_usuario_institucion = $user->codigo_usuario_institucion;

		$object->twitter_usuario = $user->twitter_usuario;
		$object->facebook_usuario = $user->facebook_usuario;
		$object->linkedin_usuario = $user->linkedin_usuario;

		$object->mentor = $user->mentor;
		$object->entrepreneur = $user->entrepreneur;
		$object->investor = $user->investor;
		
		$object->owner = false;
		if(Auth::check()) {
			$object->state_friendship = $user->state_friendship;
			$object->owner = Auth::user()->codigo_usuario == $user->codigo_usuario ? true : false;
			if($object->owner) {
				$object->identificacion_usuario = $user->identificacion_usuario;
				$object->correo_electronico = $user->correo_electronico;
				$object->direccion_usuario = $user->direccion_usuario;
				$object->barrio_usuario = $user->barrio_usuario;
				$object->telefono_usuario = $user->telefono_usuario;
				$object->movil_usuario = $user->movil_usuario;

				$object->estado_civil = $user->estado_civil;
				$object->nombre_estado_civil = Usuario::getMaritalStatus($user->estado_civil);
				$object->genero_usuario = $user->genero_usuario;
				$object->nombre_genero = Usuario::getGender($user->genero_usuario);
			}
		}

		$object->contador_gamification = $user->contador_gamification;
		$object->posicion_gamification = $user->posicion_gamification;

		$object->srcparams = TuProyecto::encryptSrcParams([$user->codigo_usuario]);
		return $object;
   	}

	public static function getTeams()
   	{
		// Decrypt src-params
		list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('srcparams-user'));
		if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
			App::abort(403);
		}

   		$teams = array();
		$query = Grupo::query();
		$query->select('codigo_grupo','nombre_grupo','imagen_grupo');
		$query->where('grupo.codigo_usuario', '=', $codigo_usuario);
   		$query->orderBy('grupo.codigo_grupo','desc');

		// Get total posts
		$total_entries = $query->get()->count();

		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $team) {
				$grupo = new \stdClass();
				$grupo->codigo_grupo = $team->codigo_grupo;
				$grupo->nombre_grupo = $team->nombre_grupo;
				$grupo->imagen_grupo = $team->imagen_grupo;
				$teams[] = $grupo;
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $teams;

   		return $response;
   	}


   	public static function getSurveys()
   	{
		// Decrypt src-params
		list($codigo_usuario) = TuProyecto::decryptSrcParams(Input::get('srcparams-user'));
		if(!$codigo_usuario || !is_numeric($codigo_usuario)) {
			App::abort(403);
		}

   		$query = DB::table('core.usuario_encuesta')
		    ->select('usuario_encuesta.codigo_encuesta', 'encuesta.nombre_encuesta', 'fecha_usuario_encuesta as fecha_encuesta',
		    	'estado.nombre_estado', 'icono_orientacion_encuesta', 'encuesta.codigo_orientacion_encuesta', DB::raw("'' as reference_encuesta"), DB::raw("0 as reference_codigo"))
		    ->join('core.encuesta', 'encuesta.codigo_encuesta', '=', 'usuario_encuesta.codigo_encuesta')
		    ->join('core.orientacion_encuesta', 'encuesta.codigo_orientacion_encuesta', '=', 'orientacion_encuesta.codigo_orientacion_encuesta')
		    ->join('core.estado', 'encuesta.codigo_estado', '=', 'estado.codigo_estado')
		    ->where('usuario_encuesta.codigo_usuario', '=', $codigo_usuario)
		    ->whereIn('encuesta.codigo_estado',[Estado::getState('active'), Estado::getState('complete'), Estado::getState('qualified')]);

	    $queryproject = DB::table('core.proyecto_encuesta')
		    ->select('encuesta.codigo_encuesta','encuesta.nombre_encuesta', 'fecha_proyecto_encuesta as fecha_encuesta',
		    	'estado.nombre_estado', 'icono_orientacion_encuesta', 'encuesta.codigo_orientacion_encuesta', DB::raw("nombre_proyecto as reference_encuesta"), DB::raw("proyecto.codigo_proyecto as reference_codigo"))
		    ->join('core.encuesta', 'core.encuesta.codigo_encuesta', '=', 'core.proyecto_encuesta.codigo_encuesta')
		    ->join('core.orientacion_encuesta', 'encuesta.codigo_orientacion_encuesta', '=', 'orientacion_encuesta.codigo_orientacion_encuesta')
		    ->join('core.estado', 'encuesta.codigo_estado', '=', 'estado.codigo_estado')
		    ->join('core.proyecto', 'core.proyecto.codigo_proyecto', '=', 'core.proyecto_encuesta.codigo_proyecto')
		    ->join('seguridad.usuario', 'seguridad.usuario.codigo_usuario', '=', 'core.proyecto.codigo_usuario')
		    ->where('seguridad.usuario.codigo_usuario', '=', $codigo_usuario)
		    ->where('core.proyecto_encuesta.codigo_estado','!=',Estado::getState('inactive'))
		    ->whereIn('encuesta.codigo_estado',[Estado::getState('active'), Estado::getState('complete'), Estado::getState('qualified')]);

	    $queryteam = DB::table('core.grupo_encuesta')
		    ->select('encuesta.codigo_encuesta','encuesta.nombre_encuesta', 'fecha_grupo_encuesta as fecha_encuesta',
		    	'estado.nombre_estado', 'icono_orientacion_encuesta', 'encuesta.codigo_orientacion_encuesta', DB::raw("nombre_grupo as reference_encuesta"), DB::raw("grupo.codigo_grupo as reference_codigo"))
		    ->join('core.encuesta', 'core.encuesta.codigo_encuesta', '=', 'core.grupo_encuesta.codigo_encuesta')
		    ->join('core.orientacion_encuesta', 'encuesta.codigo_orientacion_encuesta', '=', 'orientacion_encuesta.codigo_orientacion_encuesta')
		    ->join('core.estado', 'encuesta.codigo_estado', '=', 'estado.codigo_estado')
		    ->join('core.grupo', 'core.grupo.codigo_grupo', '=', 'core.grupo_encuesta.codigo_grupo')
		    ->join('seguridad.usuario', 'seguridad.usuario.codigo_usuario', '=', 'core.grupo.codigo_usuario')
		    ->where('seguridad.usuario.codigo_usuario', '=', $codigo_usuario)
		    ->where('core.grupo_encuesta.codigo_estado','!=',Estado::getState('inactive'))
		    ->whereIn('encuesta.codigo_estado',[Estado::getState('active'), Estado::getState('complete'), Estado::getState('qualified')]);

		$querys = $query->unionall($queryproject)->unionall($queryteam);

		// Get total posts
		$total_entries = count($querys->get());
		$data = $querys->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		$surveys = array();
		if(count($data) > 0) {
			foreach ($data as $key => $survey) {
				$encuesta = new \stdClass();
				$encuesta->codigo_encuesta = $key;
				$encuesta->nombre_encuesta = $survey->nombre_encuesta;
				$encuesta->fecha_encuesta = $survey->fecha_encuesta;
				$encuesta->nombre_estado = $survey->nombre_estado;
				$encuesta->icono_orientacion_encuesta = $survey->icono_orientacion_encuesta;
				$encuesta->reference_encuesta = $survey->reference_encuesta;

				$encuesta->redirect = '';
				switch ($survey->codigo_orientacion_encuesta) {
					case OrientacionEncuesta::getOrientation('projects'):
                    	$encuesta->redirect = 'http://red.'.Institucion::getDomainIntegrateHost().'/redirectintegrate?codigo_usuario='.Auth::user()->codigo_usuario.'&action_integrate='.$survey->codigo_encuesta.'/'.Auth::user()->codigo_usuario_mysql.'/'.$survey->reference_codigo.'/0/showSurvey';
						break;
					case OrientacionEncuesta::getOrientation('users'):
                        $encuesta->redirect = 'http://red.'.Institucion::getDomainIntegrateHost().'/redirectintegrate?codigo_usuario='.Auth::user()->codigo_usuario.'&action_integrate='.$survey->codigo_encuesta.'/'.Auth::user()->codigo_usuario_mysql.'/0/0/showSurvey';
						break;
					case OrientacionEncuesta::getOrientation('teams'):
                        $encuesta->redirect = 'http://red.'.Institucion::getDomainIntegrateHost().'/redirectintegrate?codigo_usuario='.Auth::user()->codigo_usuario.'&action_integrate='.$survey->codigo_encuesta.'/'.Auth::user()->codigo_usuario_mysql.'/0/'.$survey->reference_codigo.'/showSurvey';
						break;
				}

				$surveys[] = $encuesta;
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $surveys;

   		return $response;
   	}

   	public static function newGuestUser(Usuario $user)
   	{
   		// Set temporal password
   		$password = TuProyecto::randomPassword();

		$user->password = $password;
		$user->save();

		// Mail notification
		$data = [];
		$data['_template'] = 'emails.user.acceptinvitation';

		$data['_subject'] = Lang::get('user.mail.acceptinvitation.subject');
		$data['_to'] = $user->correo_electronico;
		$data['_to_name'] = $user->getName();
		$data['_institution'] = $user->codigo_institucion;

		$data['change_password'] = Lang::get('user.mail.acceptinvitation.password', ['password' => $password]);
		SendEmail::notification($data);
   	}

   	public static function sendConfirmacionEmail(Usuario $user)
   	{
   		$userInstitution = UsuarioInstitucion::getUserInstitution($user->codigo_usuario);

   		// Mail notification
		$data = [];
		$data['_template'] = 'emails.user.confirmmail';

		$data['_subject'] = Lang::get('app.confirm.mail.subject', ['user' => $user->getName()]);
		$data['_to'] = $user->correo_electronico;
		$data['_to_name'] = $user->getName();
		$data['_institution'] = $user->codigo_institucion;
		$data['_url_action'] = URL::route('usuario.confirmacion',['m' => $user->correo_electronico, 'i' => $userInstitution->codigo_usuario_institucion], false);

		$data['body'] = Lang::get('app.confirm.mail.body');
		SendEmail::notification($data);
   	}

	/**
	 * Defining Relations
	*/

	public function institucion()
    {
        return $this->hasOne('App\Institucion', 'codigo_institucion', 'codigo_institucion');
   	}

   	public function ciudad()
    {
        return $this->hasOne('App\Ciudad', 'codigo_ciudad', 'codigo_ciudad');
   	}

   	public function especialidades()
    {
        return $this->hasMany('App\EspecialidadUsuario','codigo_usuario','codigo_usuario');
    }

    public function razones()
    {
        return $this->hasMany('App\RazonRegistroUsuario','codigo_usuario','codigo_usuario');
    }

    public function intereses()
    {
        return $this->hasMany('App\SectorInteresUsuario','codigo_usuario','codigo_usuario');
    }
}
