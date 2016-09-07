<?php

namespace Custom;

use TuProyecto;

use Auth, Log, DB, URL;

use App\Usuario, App\Encuesta, App\UsuarioInstitucion, App\RegistroSesion, App\UsuarioEncuesta, App\RespuestaEncuesta, App\Entidad, App\Estado, App\Rol, App\ClaseEmprendimiento, App\DatoEntidad, App\PrivacidadContenido, App\OpcionPreguntaEncuesta, App\Tag, App\PreguntaEncuesta;

class Terpel
{
	public static $register = 31;

	public static $project = 29;

	public static $siente = 22;

	public static $imagina = 23;

	public static $haz = 24;

	public static $comparte = 25;

    public static function getClassEntrepreneurship($class) {
        switch ($class) :
            case 'entrepreneurship': return 3;
            default: return 'Not class identified';
        endswitch;
    }

   	/**
	 * Custom actions insert register terpel.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function register(Encuesta $survey, $request)
	{
		// Valid survey
		if(isset($request['pregunta_561'])) {
			$answer = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', 561)->where('respuesta_encuesta.texto_respuesta_encuesta', $request['pregunta_561'])->first();
			if($answer instanceof RespuestaEncuesta) {
				return "Ya se encuentra registrado una institución con este código DANE.";
			}
		}

		if( (!isset($request['pregunta_570']) && !isset($request['pregunta_571'])) || ($request['pregunta_570'] == 0 && $request['pregunta_571'] == 0) ) {
			return "Debe ingresar el número total de estudiantes de primaria y/o secundaria de la institución.";
		}

		// prepare data user
		$data = [];
		$data['correo_electronico'] =  isset($request['pregunta_576']) ? trim($request['pregunta_576']) :'';
		$data['nombre_usuario'] =  isset($request['pregunta_578']) ? trim($request['pregunta_578']) :'';
		$data['primer_apellido_persona'] =  isset($request['pregunta_580']) ? trim($request['pregunta_580']) :'';
		$data['segundo_apellido_persona'] =  isset($request['pregunta_581']) ? trim($request['pregunta_581']) :'';
		$data['password'] =  isset($request['pregunta_577']) ? $request['pregunta_577'] :'';

		$user = Usuario::getUserMail($data['correo_electronico']);
		if($user instanceof Usuario) {
			$userSurvey = UsuarioEncuesta::where('codigo_encuesta', '=', $survey->codigo_encuesta)->where('codigo_usuario', '=', $user->codigo_usuario)->first();
			if($userSurvey instanceof UsuarioEncuesta) {
				return "Ya se encuentra registrado un docente líder con este correo electrónico.";
			}
		}else{
			$user = Usuario::store($data);
			if(RegistroSesion::getConfirmEmail()) {
				Usuario::sendConfirmacionEmail($user);
			}
			UsuarioInstitucion::getUserInstitution($user->codigo_usuario);
		}

		return $user;
	}

   	/**
	 * Custom actions create project terpel.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function project(Encuesta $survey, $request)
	{
		// Valid survey
		// Validar maximo 2 tematicas por proyecto
		$query = OpcionPreguntaEncuesta::query();
		$query->select('opcion_encuesta.codigo_pregunta_encuesta', 'codigo_opcion_encuesta', 'texto_opcion_encuesta');
		$query->join('core.pregunta_encuesta', 'opcion_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
		$query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
		$query->where('pregunta_encuesta.codigo_encuesta', $survey->codigo_encuesta);
		$query->where('pregunta_encuesta.codigo_grupo_pregunta_encuesta', 12);
		$thematics = $query->get();

		$ctrThematics = 0;
		foreach ($thematics as $thematic) {
			if(isset($request["pregunta_{$thematic->codigo_pregunta_encuesta}_opcion_{$thematic->codigo_opcion_encuesta}"])) {
				$ctrThematics ++;
			}
		}
		if($ctrThematics == 0) {
			return "Seleccione dos temáticas y/o subtemáticas abordar por el proyecto.";
		}
		if($ctrThematics > 2) {
			return "No puede seleccionar más de dos temáticas y/o subtemáticas abordar por el proyecto, por favor seleccione únicamente las dos principales.";
		}

		// Validate Numbers students for grade
		$query = PreguntaEncuesta::query();
		$query->select('pregunta_encuesta.codigo_pregunta_encuesta');
		$query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
		$query->where('pregunta_encuesta.codigo_encuesta', $survey->codigo_encuesta);
		$query->where('pregunta_encuesta.codigo_grupo_pregunta_encuesta', 10);
		$questions = $query->get();

		$sumanswers = 0;
		foreach ($questions as $question) {
			if(isset($request["pregunta_{$question->codigo_pregunta_encuesta}"])) {
				$sumanswers += $request["pregunta_{$question->codigo_pregunta_encuesta}"];
			}
		}
		if($sumanswers == 0) {
			return 'El número de estudiantes líderes del proyecto por grado debe ser mayor a cero en al menos un grado.';
		}


		// Recuperar codigo de usuario (Proyecto)
		$user = self::entity();

		// Prepare data entity
		$data = [];
		$data['nombre_usuario'] =  isset($request['pregunta_559']) ? $request['pregunta_559'] :'';
		$data['biografia_usuario'] =  isset($request['pregunta_587']) ? $request['pregunta_587'] :'';
		$data['imagen_usuario'] =  isset($request['pregunta_614']) ? $request['pregunta_614'] : config('tuproyecto.no_image');

		if(!$user instanceof Usuario) {
			// Create entity
			$entity = new Entidad;
			if ($entity->isValid($data)) {

				DB::beginTransaction();
				try {

					// Valid answers survey
					$nameInstitution = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', 560)->where('respuesta_encuesta.codigo_usuario',Auth::user()->codigo_usuario)->first();

					$cityInstitution = RespuestaEncuesta::where('respuesta_encuesta.codigo_pregunta_encuesta', 562)->where('respuesta_encuesta.codigo_usuario',Auth::user()->codigo_usuario)->first();

					// User
	        		$user = new Usuario;
	        		$user->nombre_usuario = $data['nombre_usuario'];
	        		$user->biografia_usuario = $data['biografia_usuario'];
	        		$user->codigo_estado = Estado::getState('active');
	        		$user->tipo_usuario = Usuario::typeUser('entity');
	        		$user->imagen_usuario = $data['imagen_usuario'];
	        		$username = TuProyecto::unwantedCharacters($data['nombre_usuario']);
					// Validate unique nickname
					$usernickname= Usuario::validateNinckname(str_slug(str_limit($username, 16), ""));
	        		$user->nickname_usuario = $usernickname;
	        		if($nameInstitution instanceof RespuestaEncuesta) {
	        			$user->cargo_entidad = $nameInstitution->texto_respuesta_encuesta;
	        		}
	        		if($cityInstitution instanceof RespuestaEncuesta) {
	        			$user->codigo_ciudad = $cityInstitution->texto_respuesta_encuesta;
	        		}
	        		$user->save();

					// Tags user tematicas
					$tags = $user->tags()->get();
	        		foreach ($thematics as $thematic) {
						if(isset($request["pregunta_{$thematic->codigo_pregunta_encuesta}_opcion_{$thematic->codigo_opcion_encuesta}"])) {
							if(!$tags->contains('texto_tag', $thematic->texto_opcion_encuesta)){
								$tag = Tag::firstOrCreate(['texto_tag' => $thematic->texto_opcion_encuesta]);
								if(!$tag instanceof Tag) {
									throw new \Exception('tag not found');
								}
								$user->tags()->attach($tag);
							}
						}
					}

	        		// User Institution
		   			$userInstitution = new UsuarioInstitucion;
		            $userInstitution->codigo_usuario = $user->codigo_usuario;
		            $userInstitution->codigo_institucion = RegistroSesion::getInstitution();
					$userInstitution->codigo_estado = Estado::getState('active');
					$userInstitution->fecha_registro_usuario = date('Y-m-d');
		   			$userInstitution->hora_registro_usuario = date('H:i:s');
					$userInstitution->codigo_rol = Rol::getRole('user');
		   			$userInstitution->save();

		   			// Entity
		   			$entity->codigo_usuario = $user->codigo_usuario;
		   			$entity->seg_codigo_usuario = Auth::user()->codigo_usuario;
		   			$entity->codigo_clase_empre_insti = self::getClassEntrepreneurship('entrepreneurship');
		   			$entity->save();

		   			// Data Entity
		   			$dataEntity = new DatoEntidad;
		            $dataEntity->codigo_usuario_institucion = $userInstitution->codigo_usuario_institucion;
					$dataEntity->codigo_privacidad_contenido = PrivacidadContenido::getPrivacy('public');
					$dataEntity->codigo_estado = Estado::getState('active');
					$dataEntity->save();

	   				DB::commit();
	   				return $user;

			   	}catch(\Exception $e){
				    DB::rollback();
					Log::error($e->getMessage());
					return trans('app.exception');
				}
			}
			return $entity->errors;

		}else{
			DB::beginTransaction();
			try {

				// Update entity
	    		$user->nombre_usuario = $data['nombre_usuario'];
	    		$user->biografia_usuario = $data['biografia_usuario'];
	    		$user->imagen_usuario = $data['imagen_usuario'];
	    		$user->save();

	    		// Elimino respuestas encuesta para tematicas
				$sql = "DELETE FROM core.respuesta_encuesta USING core.pregunta_encuesta WHERE respuesta_encuesta.codigo_pregunta_encuesta = pregunta_encuesta.codigo_pregunta_encuesta AND pregunta_encuesta.codigo_encuesta = ? AND pregunta_encuesta.codigo_estado = ? AND pregunta_encuesta.codigo_grupo_pregunta_encuesta = ? AND respuesta_encuesta.codigo_usuario = ?";
				$status = DB::delete($sql, [$survey->codigo_encuesta, Estado::getState('active'), 12, Auth::user()->codigo_usuario]);

				// Tags user tematicas
				$tags = $user->tags()->get();
				foreach ($thematics as $thematic) {
					if(isset($request["pregunta_{$thematic->codigo_pregunta_encuesta}_opcion_{$thematic->codigo_opcion_encuesta}"])) {
						if(!$tags->contains('texto_tag', $thematic->texto_opcion_encuesta)){
							$tag = Tag::firstOrCreate(['texto_tag' => $thematic->texto_opcion_encuesta]);
							if(!$tag instanceof Tag) {
								throw new \Exception('tag not found');
							}
							$user->tags()->attach($tag);
						}
					}else{
						if($tags->contains('texto_tag', $thematic->texto_opcion_encuesta)){
							$tag = $tags->where('texto_tag', $thematic->texto_opcion_encuesta)->first();
							$user->tags()->detach($tag);
						}
					}
				}

				DB::commit();
				return $user;
			}catch(\Exception $e){
			    DB::rollback();
				Log::error($e->getMessage());
				return trans('app.exception');
			}
		}
	}

	/**
	 * Get project user terpel.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function entity()
	{
		$query = Usuario::query();
		$query->join('core.entidad', 'usuario.codigo_usuario', '=', 'entidad.codigo_usuario');

		$query->join('core.usuario_institucion', function($join) {
       		$join->on('entidad.codigo_usuario', '=', 'usuario_institucion.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		$query->where('entidad.seg_codigo_usuario', Auth::user()->codigo_usuario);
		return $query->first();
	}

   	/**
	 * Custom actions create survey haz terpel.
	 *
 	 * @var Array request $request
 	 * @var Encuesta $survey data
	 */
	public static function haz(Encuesta $survey, $request)
	{
		$response = new \stdClass();
		$response->success = true;

		$query = PreguntaEncuesta::query();
		$query->select('pregunta_encuesta.codigo_pregunta_encuesta');
		$query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
		$query->where('pregunta_encuesta.codigo_encuesta', $survey->codigo_encuesta);
		$query->where('pregunta_encuesta.codigo_grupo_pregunta_encuesta', 11);
		$questions = $query->get();

		$sumanswers = 0;
		foreach ($questions as $question) {
			if(isset($request["pregunta_{$question->codigo_pregunta_encuesta}"])) {
				$sumanswers += $request["pregunta_{$question->codigo_pregunta_encuesta}"];
			}
		}
		if($sumanswers == 0) {
			$response->success = false;
			$response->data = 'El número de docentes por asignatura que participan o apoyan el proyecto debe ser mayor a cero en al menos una asignatura.';
		}

		return $response;
	}
}
