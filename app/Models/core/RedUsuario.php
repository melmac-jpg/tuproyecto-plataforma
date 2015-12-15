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
		END) AS state_friendship';

	public static function getNetworkUsers($user)
   	{
   		$networkUsers = [];
		$query = RedUsuario::query();
		$query->select('red_usuario.seg_codigo_usuario', 'red_usuario.codigo_usuario', 'usuario.nickname_usuario', 'usuario.profesion_usuario', 'usuario.imagen_usuario', 'red_usuario.codigo_institucion', 'red_usuario.codigo_estado', DB::raw("(COALESCE(usuario.nombre_usuario, '') || ' ' || COALESCE(usuario.primer_apellido_usuario, '')) as nombre_usuario"), 'nombre_ciudad', 'nombre_pais');

		$query->join('core.estado', 'red_usuario.codigo_estado', '=', 'estado.codigo_estado');

		// User Network
		$query->join('seguridad.usuario', 'red_usuario.seg_codigo_usuario', '=', 'usuario.codigo_usuario');
		
		// City / Country
		$query->leftjoin('core.ciudad', 'usuario.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');


		$query->join('core.usuario_institucion', function($join) {
       		$join->on('red_usuario.seg_codigo_usuario', '=', 'usuario_institucion.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		if(Input::has('rol')) {
	      	$query->leftjoin('core.rol_usuario_institucion', function($join) {
					$join->on('rol_usuario_institucion.codigo_usuario_institucion', '=', 'usuario_institucion.codigo_usuario_institucion')
						  ->where('rol_usuario_institucion.codigo_rol_comunidad', '=', Input::get('rol'))
						  ->where('rol_usuario_institucion.codigo_estado', '=', Estado::getState('active'));
		        });	
	      	$query->join('core.rol_institucion', 'rol_usuario_institucion.codigo_rol_comunidad', '=', 'rol_institucion.codigo_rol_comunidad');
	    }  

		if(Input::has('city')) {
	 		$query->where('usuario.codigo_ciudad', Input::get('city'));
 		}

 		if(Input::has('nombre_usuario')) {
 			$query->where('usuario.nombre_usuario', 'ilike', '%'.Input::get('nombre_usuario').'%');
 		}	

		$query-> where('red_usuario.codigo_usuario', $user);
		$query-> where('red_usuario.codigo_estado', Estado::getState('active'));

   		$query->orderBy('red_usuario.fecha_red_usuario','desc');
   		$query->orderBy('red_usuario.hora_red_usuario','desc');

		// Get total posts
		$total_entries = $query->get()->count();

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
		$object->imagen_usuario = $userNetwork->imagen_usuario;
		$object->nickname_usuario = $userNetwork->nickname_usuario;
		$object->profesion_usuario = $userNetwork->profesion_usuario;
		$object->nombre_ciudad = $userNetwork->nombre_ciudad;
		$object->nombre_pais = $userNetwork->nombre_pais;

		$object->owner = Auth::user()->codigo_usuario == $userNetwork->codigo_usuario ? true : false;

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
