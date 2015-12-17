<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use TuProyecto, DB, Input, Auth, Lang, URL, SendEmail;

class RedUsuario extends Model {
	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.red_usuario';

	public $incrementing = false;

	public $timestamps = false;

	/**
	 * SQL used to validate the state of friendship between two users.
	 *
	 * @var string
	 */
	public static $raw_friendship = '(CASE 
			WHEN (COALESCE(invitation.codigo_estado, 0) = 8 and COALESCE(answer.codigo_estado, 0) = 8) THEN \'friend\'
			WHEN (COALESCE(invitation.codigo_estado, 0) = 8 and (answer.codigo_estado is null or COALESCE(answer.codigo_estado, 0) = 13)) THEN \'waiting_answer\'
			WHEN ((COALESCE(invitation.codigo_estado, 0) = 13 or invitation.codigo_estado is null) and COALESCE(answer.codigo_estado, 0) = 8) THEN \'pending_confirm\'
			WHEN ( (invitation.codigo_estado is null or COALESCE(invitation.codigo_estado, 0) = 13) and (answer.codigo_estado is null or COALESCE(answer.codigo_estado, 0) = 13) or (COALESCE(invitation.codigo_estado, 0) = 13 or COALESCE(answer.codigo_estado, 0) = 13) ) THEN \'invitation\' 
		END)';

	public static function getNetworkUsers($user)
   	{
		$networkUsers = [];
		$query = Usuario::query();
		$query->select('usuario.*', 'nombre_ciudad', 'nombre_pais','usuario_institucion.codigo_usuario_institucion', DB::raw('(CASE WHEN mentor.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS mentor'), DB::raw('(CASE WHEN entrepreneur.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS entrepreneur'), DB::raw('(CASE WHEN investor.codigo_rol_comunidad IS NOT NULL THEN true ELSE false END) AS investor'),
			(Auth::check() ? DB::raw(sprintf('%s %s', RedUsuario::$raw_friendship, 'as state_friendship')) : DB::raw('\'\' as state_friendship'))
		);	

		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		// Network Users 
		$query->leftjoin('core.red_usuario', function($join) use($user)  {
			$join->on('usuario.codigo_usuario', '=', 'red_usuario.seg_codigo_usuario')
				->where('red_usuario.codigo_usuario', '=', $user )
				->where('red_usuario.codigo_institucion', '=', RegistroSesion::getInstitution());
        });

        // Roles user
		$query->join('core.usuario_institucion', function($join)  use($user)  {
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
        $query->leftjoin('core.red_usuario as invitation', function($join)  use($user) {
			$join->on('usuario.codigo_usuario', '=', 'invitation.seg_codigo_usuario')
				->where('invitation.codigo_usuario', '=', $user)
				->where('invitation.codigo_institucion', '=', RegistroSesion::getInstitution());
        });

        $query->leftjoin('core.red_usuario as answer', function($join)  use($user) {
			$join->on('usuario.codigo_usuario', '=', 'answer.codigo_usuario')
				->where('answer.seg_codigo_usuario', '=', $user)
				->where('answer.codigo_institucion', '=', RegistroSesion::getInstitution());
        });
        
		$query-> where('usuario.codigo_usuario', '!=', $user);

		$friendship = Input::has('friendship') ? Input::get('friendship') : 'friend';

		if ($friendship) {	
			switch ($friendship) {

		        case 'friend':
		        	$query->whereRaw(sprintf('%s = \'friend\'', RedUsuario::$raw_friendship));
		        break;

		        case 'request_friendship':
			        $query->where(function ($query) {
               			$query->whereRaw(sprintf('%s = \'pending_confirm\'', RedUsuario::$raw_friendship ))
			        		->orwhereRaw(sprintf('%s = \'waiting_answer\'', RedUsuario::$raw_friendship ));
          			 });
			    break;    
			}
		}	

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

	    if(Input::has('username')) {
			$query->whereRaw("(COALESCE(trim(nombre_usuario), '') || ' ' || COALESCE(trim(primer_apellido_usuario), '') || ' ' || COALESCE(trim(segundo_apellido_usuario), '')) ilike '%".Input::get('username')."%'");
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
			foreach ($data as $userNetwork) {
				$networkUsers[] = RedUsuario::buildUserNetwork($userNetwork);
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $networkUsers;
   		return $response;
   	}

	 /**
	 * Build UserNetwork.
	 */
   	public static function buildUserNetwork($userNetwork)
   	{
		$object = new \stdClass();
		$object->seg_codigo_usuario = TuProyecto::encryptSrcParams([$userNetwork->seg_codigo_usuario]);
		$object->codigo_usuario = TuProyecto::encryptSrcParams([$userNetwork->codigo_usuario]);
		$object->codigo_estado = $userNetwork->codigo_estado;
		$object->codigo_institucion = $userNetwork->codigo_institucion;

		$object->nombre_usuario = $userNetwork->nombre_usuario;
		$object->primer_apellido_usuario = $userNetwork->primer_apellido_usuario;
		$object->segundo_apellido_usuario = $userNetwork->segundo_apellido_usuario;
		$object->imagen_usuario = $userNetwork->imagen_usuario;
		$object->nickname_usuario = $userNetwork->nickname_usuario;
		$object->profesion_usuario = $userNetwork->profesion_usuario;
		$object->nombre_ciudad = $userNetwork->nombre_ciudad;
		$object->nombre_pais = $userNetwork->nombre_pais;

		$object->mentor = $userNetwork->mentor;
		$object->entrepreneur = $userNetwork->entrepreneur;
		$object->investor = $userNetwork->investor;

		$object->state_friendship = $userNetwork->state_friendship;


		$object->owner = Auth::user()->codigo_usuario == $userNetwork->codigo_usuario ? true : false;

		$object->srcparams = TuProyecto::encryptSrcParams([$userNetwork->codigo_usuario]);

		return $object;
   	}

   	public static function invitationFriendship($user)
   	{
		// Verify User Network
		$dataUserNetwork = RedUsuario::where('seg_codigo_usuario', $user->codigo_usuario)->where('codigo_usuario', Auth::user()->codigo_usuario)->first();

		if ($dataUserNetwork instanceof RedUsuario ) {
			RedUsuario::where('seg_codigo_usuario', $dataUserNetwork->seg_codigo_usuario)->where('codigo_usuario', Auth::user()->codigo_usuario)
			->update(['codigo_estado' => Estado::getState('active')]);
		}else{

			$userNetwork = new RedUsuario;
			$userNetwork->seg_codigo_usuario = $user->codigo_usuario;
			$userNetwork->codigo_usuario = Auth::user()->codigo_usuario;
			$userNetwork->codigo_institucion = RegistroSesion::getInstitution();
			$userNetwork->codigo_estado = Estado::getState('active');
			$userNetwork->fecha_red_usuario = date('Y-m-d');
   			$userNetwork->hora_red_usuario = date('H:i:s');
   			$userNetwork->save();
		}

		// Mail notification
	    $data = [];
	    $data['_subject'] = Lang::get('user.mail.network.user.subject', ['user' => Auth::user()->getName()]);
	    $data['_template'] = 'emails.user.confirmusernetwork';

	    $data['confirm'] = Lang::get('user.mail.network.user.confirm');

	    $data['_url_user_action'] = URL::route('usuario.nickname', ['nickname' => Auth::user()->nickname_usuario], false);
	    $data['_name_user_action'] = Auth::user()->nombre_usuario;
	    $data['_image_user'] = Auth::user()->imagen_usuario;

	    $data['_to'] = $user->correo_electronico;
	    $data['_institution'] = $user->codigo_institucion;

    	$data['_url_confirm'] = URL::route('usuario.confirmacion.confirmar',['seg' => TuProyecto::encryptSrcParams([$user->codigo_usuario]),'u' => TuProyecto::encryptSrcParams([Auth::user()->codigo_usuario])], false);
    	$data['_to_name'] = $user->getName();

	   	SendEmail::notification($data);

   	}

   	public static function confirmFriendship($seg_usuario, $codigo_usuario)
   	{
   		$seg_user = Usuario::find($seg_usuario->codigo_usuario);
        if(!$seg_user instanceof Usuario) {
			App::abort(403);
		}
		
		$user = Usuario::find($codigo_usuario);
        if(!$user instanceof Usuario) {
			App::abort(403);
		}

		$invitation_user = RedUsuario::where('seg_codigo_usuario', $user->codigo_usuario)->where('codigo_usuario', $seg_user->codigo_usuario)->first();
		if($invitation_user instanceof RedUsuario) {

			$answer_user = RedUsuario::where('codigo_usuario', $user->codigo_usuario)->where('seg_codigo_usuario', $seg_user->codigo_usuario)->first();
			if($answer_user instanceof RedUsuario) {
				DB::statement("UPDATE core.red_usuario SET codigo_estado = ".Estado::getState('active')."
					WHERE (codigo_usuario = {$user->codigo_usuario} AND seg_codigo_usuario = {$seg_user->codigo_usuario}) OR 
					(codigo_usuario = {$seg_user->codigo_usuario} AND seg_codigo_usuario = {$user->codigo_usuario})");
			}else{

				$answer_user = new RedUsuario;
				$answer_user->seg_codigo_usuario = $seg_user->codigo_usuario;
				$answer_user->codigo_usuario = $user->codigo_usuario;
				$answer_user->codigo_institucion = RegistroSesion::getInstitution();
				$answer_user->codigo_estado = Estado::getState('active');
				$answer_user->fecha_red_usuario = date('Y-m-d');
				$answer_user->hora_red_usuario = date('H:i:s');
				$answer_user->save();

				DB::statement("UPDATE core.red_usuario SET codigo_estado = ".Estado::getState('active')."
					WHERE (codigo_usuario = {$seg_user->codigo_usuario} AND seg_codigo_usuario = {$user->codigo_usuario})");
			}
		}
   	}

   	public static function cancelFriendship($user){
   		// Set removed network
		DB::statement("UPDATE core.red_usuario SET codigo_estado = ".Estado::getState('removed')."
			WHERE (codigo_usuario = ".Auth::user()->codigo_usuario." AND seg_codigo_usuario = {$user->codigo_usuario}) OR 
					(codigo_usuario = {$user->codigo_usuario} AND seg_codigo_usuario = ".Auth::user()->codigo_usuario.")");
   	}
}
