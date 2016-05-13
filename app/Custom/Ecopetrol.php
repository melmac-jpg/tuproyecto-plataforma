<?php

namespace Custom;

use TuProyecto;

use Auth, Log, DB, URL;

use App\Usuario, App\Encuesta, App\UsuarioInstitucion, App\RegistroSesion, App\UsuarioEncuesta, App\RespuestaEncuesta, App\Entidad, App\Estado, App\Rol, App\ClaseEmprendimiento, App\DatoEntidad, App\PrivacidadContenido, App\OpcionPreguntaEncuesta, App\Tag, App\PreguntaEncuesta;

class Ecopetrol
{
	public static $formulario_32 = 32;
	public static $formulario_33 = 33;
	public static $formulario_34 = 34;
	public static $formulario_37 = 37;
	public static $formulario_38 = 38;
	public static $formulario_39 = 39;
	public static $formulario_40 = 40;
	public static $formulario_41 = 41;
	public static $formulario_42 = 42;
	public static $formulario_43 = 43;
	public static $formulario_44 = 44;
	public static $formulario_45 = 45;

   	/**
	 * Custom actions create project ecopetrol.
	 * 
 	 * @var Array request $request 
 	 * @var Encuesta $survey data 
	 */
	public static function project(Encuesta $survey, $request) 
	{
		// Recuperar codigo de usuario (Proyecto)
		$user = self::entity($survey);

		// Minimum validate questions
		$questions = $survey->questions()->where('codigo_estado', Estado::getState('active'))->where('requisito_creacion_encuesta', true)->get();
		foreach ($questions as $questions) {
			if( !isset($request["pregunta_$questions->codigo_pregunta_encuesta"]) || trim($request["pregunta_$questions->codigo_pregunta_encuesta"]) == '') {
				return "Falta ingresar una respuesta para la pregunta ($questions->texto_pregunta_encuesta)";
			}
		}

		// Prepare data entity
		$data = [];
		$data['imagen_usuario'] = config('tuproyecto.no_image');

		if($survey->codigo_encuesta == Ecopetrol::$formulario_32){
		    $data['nombre_usuario'] =  isset($request['pregunta_662']) ? $request['pregunta_662'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_663']) ? $request['pregunta_663'] :'';

		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_33){
		    $data['nombre_usuario'] =  isset($request['pregunta_692']) ? $request['pregunta_692'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_694']) ? $request['pregunta_694'] :'';

		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_34){
		    $data['nombre_usuario'] =  isset($request['pregunta_729']) ? $request['pregunta_729'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_735']) ? $request['pregunta_735'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_37){
		    $data['nombre_usuario'] =  isset($request['pregunta_794']) ? $request['pregunta_794'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_799']) ? $request['pregunta_799'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_38){
		    $data['nombre_usuario'] =  isset($request['pregunta_832']) ? $request['pregunta_832'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_837']) ? $request['pregunta_837'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_39){
		    $data['nombre_usuario'] =  isset($request['pregunta_870']) ? $request['pregunta_870'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_875']) ? $request['pregunta_875'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_40){
		    $data['nombre_usuario'] =  isset($request['pregunta_908']) ? $request['pregunta_908'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_913']) ? $request['pregunta_913'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_41){
		    $data['nombre_usuario'] =  isset($request['pregunta_947']) ? $request['pregunta_947'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_952']) ? $request['pregunta_952'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_42){
		    $data['nombre_usuario'] =  isset($request['pregunta_1017']) ? $request['pregunta_1017'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_1018']) ? $request['pregunta_1018'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_43){
		    $data['nombre_usuario'] =  isset($request['pregunta_1047']) ? $request['pregunta_1047'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_1048']) ? $request['pregunta_1048'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_44){
		    $data['nombre_usuario'] =  isset($request['pregunta_1077']) ? $request['pregunta_1077'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_1078']) ? $request['pregunta_1078'] :'';
		
		}elseif($survey->codigo_encuesta == Ecopetrol::$formulario_45){
		    $data['nombre_usuario'] =  isset($request['pregunta_1107']) ? $request['pregunta_1107'] :'';
		    $data['biografia_usuario'] =  isset($request['pregunta_1108']) ? $request['pregunta_1108'] :'';
		}

		if(!$user instanceof Usuario) {
			// Create entity
	   		// Validate unique url
			$seo_url = TuProyecto::seoUrl($data['nombre_usuario']);
			$objEntity = Entidad::getEntityUrl($seo_url);
			if($objEntity instanceof Entidad) {
				$project_url = URL::route('proyecto.proyecto', ['project' => $objEntity->url_entidad]);
				return trans('project.error.title', ['url' => $project_url]);
			}
			// Create entity
			$entity = new Entidad;
			if ($entity->isValid($data)) {
				
				DB::beginTransaction();
				try {
					// User
	        		$user = new Usuario;
	        		$user->nombre_usuario = $data['nombre_usuario'];
	        		$user->biografia_usuario = $data['biografia_usuario'];
	        		$user->codigo_estado = Estado::getState('active');
	        		$user->tipo_usuario = Usuario::typeUser('entity');
	        		$user->imagen_usuario = $data['imagen_usuario'];
	        		$user->nickname_usuario = strtolower(substr(uniqid(), 0, 15));
	        		$user->save();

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
		   			$entity->codigo_clase_emprendimiento = ClaseEmprendimiento::getClass('entrepreneurship');
		   			$entity->url_entidad = $seo_url;
		   			$entity->save();
			   		
		   			// Data Entity
		   			$dataEntity = new DatoEntidad;
		            $dataEntity->codigo_usuario_institucion = $userInstitution->codigo_usuario_institucion;
					$dataEntity->codigo_privacidad_contenido = PrivacidadContenido::getPrivacy('private');	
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
	    		$user->save();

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
	public static function entity(Encuesta $survey) 
	{
		$query = Usuario::query();
		$query->join('core.entidad', 'usuario.codigo_usuario', '=', 'entidad.codigo_usuario');
		$query->join('core.usuario_institucion', function($join) {
       		$join->on('entidad.codigo_usuario', '=', 'usuario_institucion.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
      	});
		
		$query->join('core.usuario_encuesta', function($join) use($survey) {
       		$join->on('usuario.codigo_usuario', '=', 'usuario_encuesta.codigo_usuario')
				->where('codigo_encuesta', '=', $survey->codigo_encuesta);
      	});

		$query->where('entidad.seg_codigo_usuario', Auth::user()->codigo_usuario);
		return $query->first();
	}	
}