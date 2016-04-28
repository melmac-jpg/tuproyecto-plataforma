<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use App\Models;

use Input, Auth, Lang, URL, DB, Request, Cache;

use TuProyecto;

class Convocatoria extends Model {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.convocatoria';

	protected $primaryKey = 'codigo_convocatoria';

	public static function getCallType($type) {
		switch ($type):
			case 'internal': return 1;
			case 'external': return 2;
			default: return 'Not type identified';
		endswitch;
	}

	public static function getOpenCalls()
	{
		$query = Convocatoria::query();
		$query->select('convocatoria.*', DB::raw('(CASE WHEN convocatoria.codigo_institucion != convocatoria_institucion.codigo_institucion THEN '.Convocatoria::getCallType('external').' ELSE convocatoria.tipo_convocatoria END) as tipo_convocatoria'));
		$query->join('core.convocatoria_institucion','convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria');
		$query->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
		$query->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'));
		$query->where('convocatoria.codigo_estado', '=', Estado::getState('active'));
		$query->whereRaw('convocatoria.fecha_cierre_convocatoria >= now()');
		$query->orderBy('convocatoria.fecha_creacion_convocatoria','desc');
		$query->orderBy('convocatoria.hora_creacion_convocatoria','desc');

		return $query->get();
	}

	public static function getCall($call)
	{
		return Convocatoria::join('core.convocatoria_institucion','convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria')
			->whereRaw('convocatoria_institucion.codigo_institucion = convocatoria.codigo_institucion')
			->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
			->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'))
			->where('convocatoria.codigo_estado', '=', Estado::getState('active'))
			->whereRaw("trim(lower(url_convocatoria)) != ''")
			->whereRaw("trim(lower(url_convocatoria)) = trim(lower('$call'))")->first();
	}

	public static function applySteps()
	{
		$query = RequisitoFase::query();
		$query->select('requisito_fase.*', 'url_encuesta', 'url_convocatoria');

		// Convocatoria
		$query->join('core.fase', 'requisito_fase.codigo_fase', '=', 'fase.codigo_fase');
		$query->join('core.convocatoria','fase.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria');
		$query->join('core.convocatoria_institucion', function($join) {
       		$join->on('convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria')
				->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		// Registro fase usuario
		$query->join('core.registro_fase_usuario', function($join) {
       		$join->on('registro_fase_usuario.codigo_fase', '=', 'fase.codigo_fase')
                ->where('registro_fase_usuario.codigo_usuario', '=', Auth::user()->codigo_usuario);
      	});

		// Encuesta
		$query->join('core.encuesta', 'requisito_fase.codigo_registro_modulo', '=', 'encuesta.codigo_encuesta');
		$query->join('core.encuesta_institucion', function($join) {
       		$join->on('encuesta.codigo_encuesta', '=', 'encuesta_institucion.codigo_encuesta')
				->where('encuesta_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('encuesta_institucion.codigo_estado', '=', Estado::getState('active'));
      	});

		// Usuario encuesta
        $query->leftJoin('core.usuario_encuesta', function($join) {
            $join->on('encuesta.codigo_encuesta', '=', 'usuario_encuesta.codigo_encuesta')
                ->where('usuario_encuesta.codigo_usuario', '=', Auth::user()->codigo_usuario);
        });

		$query->where('convocatoria.tipo_convocatoria', '=', Convocatoria::getCallType('internal'));
		$query->whereRaw('convocatoria.fecha_cierre_convocatoria >= now()');
		$query->whereRaw('CURRENT_DATE between fase.fecha_inicio_fase and fase.fecha_fin_fase');
		$query->where('requisito_fase.codigo_modulo', '=', Modulo::getModule('surveys'));
        $query->whereNull('usuario_encuesta.hora_usuario_encuesta');

		return $query->first();
	}

	public static function getCalls()
	{
		$calls = array();
		$query = Convocatoria::query();
		$query->select('convocatoria.*', DB::raw('(CASE WHEN convocatoria.codigo_institucion != convocatoria_institucion.codigo_institucion THEN '.Convocatoria::getCallType('external').' ELSE convocatoria.tipo_convocatoria END) as tipo_convocatoria'));
		$query->join('core.convocatoria_institucion','convocatoria.codigo_convocatoria', '=', 'convocatoria_institucion.codigo_convocatoria');
		
		
		$query->where('convocatoria_institucion.codigo_institucion', '=', RegistroSesion::getInstitution());
		$query->where('convocatoria.codigo_estado', '=', Estado::getState('active'));
		$query->where('convocatoria_institucion.codigo_estado', '=', Estado::getState('active'));
		// $query->whereRaw('convocatoria.fecha_cierre_convocatoria >= now()');

		switch (Input::get('type')) {
		    case Convocatoria::getCallType('internal'):
					$query->where('convocatoria.tipo_convocatoria', '=', Convocatoria::getCallType('internal'));
	        break;

		    case Convocatoria::getCallType('external'):
     				$query->where('convocatoria.tipo_convocatoria', '=', Convocatoria::getCallType('external'));
    		break;
		}

		if(Input::has('category')){
			$query->where('convocatoria_institucion.codigo_cat_proceso_insti', Input::get('category'));
		}

		// Get total posts
		$total_entries = $query->get()->count();

		// Get posts
		$query->orderBy('codigo_convocatoria');
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $call) {
				$calls[] = Convocatoria::buildCall($call);
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $calls;
		return $response;
	}

	/**
	 * Build Call.
	*/
	public static function buildCall($call)
	{
		$object = new \stdClass();
		$object->codigo_convocatoria = TuProyecto::encryptSrcParams([$call->codigo_convocatoria]);
		$object->nombre_convocatoria = $call->nombre_convocatoria;
		$object->imagen_convocatoria = $call->imagen_convocatoria;
		$object->descripcion_convocatoria = $call->descripcion_convocatoria;
		$object->politicas_convocatoria = $call->politicas_convocatoria;
		$object->terminos_convocatoria = $call->terminos_convocatoria;
		$object->codigo_orientacion_convocatoria = $call->codigo_orientacion_convocatoria;
		$object->codigo_estado = $call->codigo_estado;
		$object->url_convocatoria = $call->url_convocatoria;
		$object->contador_like = $call->contador_like;
		$object->contador_inscritos = $call->contador_inscritos;
		$object->resumen_convocatoria = $call->resumen_convocatoria;
		$object->fecha_cierre_convocatoria = $call->fecha_cierre_convocatoria;
		$object->tipo_convocatoria = $call->tipo_convocatoria;
		$object->url_externa_convocatoria = $call->url_externa_convocatoria;

		// Attributes only available whit internal program
		if($object->tipo_convocatoria == Convocatoria::getCallType('internal')) {
			// Documents
			$docs = $call->documentos()->get();
			$documents = array();
			if(count($docs) > 0) {
				foreach ($docs as $doc) {
					$item = new \stdClass();
					$item->nombre_adjunto = $doc->adjunto->nombre_adjunto;
					$item->direccion_adjunto = $doc->adjunto->direccion_adjunto;
					$documents[] = $item;
				}
			}
			$object->documentos = $documents;

			// Open program
			$object->opened = false;

			// Phases
			$data = $call->fases()->orderBy('fecha_fin_fase','asc')->get();
			$phases = [];
			if(count($data) > 0) {
				foreach ($data as $phase) {
					$item = new  \stdClass();
					$item->nombre_fase = $phase->nombre_fase;
					$item->descripcion_fase = $phase->descripcion_fase;
					$item->fecha_inicio_fase = $phase->fecha_inicio_fase;
					$item->fecha_fin_fase = $phase->fecha_fin_fase;
					$phases[] = $item;
				}

				// Open program
				if(in_array($call->codigo_estado, [Estado::getState('active')])) {
					$phaseRegister = $call->fase_registro();
					if($phaseRegister instanceof Fase) {
						$object->fecha_cierre_registro = $phaseRegister->fecha_fin_fase;
						$object->opened = true;
					}
				}
			}
			$object->fases = $phases;

			// Check register
			$object->registered = false;
			$object->registered_entity = false;
			$object->requirements = [];
			if(Auth::check()) {
				$object->type_user = Auth::user()->tipo_usuario;

				switch ($object->codigo_orientacion_convocatoria) {

					// Case 1 (Entity)
					case OrientacionConvocatoria::getOrientation('entity'):

						$registerEntity = RegistroFaseUsuario::verifyRegisterUser($call->codigo_convocatoria);
						if(count($registerEntity) > 0 && $registerEntity != 0) {
							$object->registered_entity = true;
						}
						$fase = RegistroFaseUsuario::join('core.fase', 'registro_fase_usuario.codigo_fase', '=', 'fase.codigo_fase')
								->where('fase.codigo_convocatoria', $call->codigo_convocatoria)
								->where('registro_fase_usuario.codigo_estado', Estado::getState('active'))
								->where('registro_fase_usuario.codigo_usuario', Auth::user()->codigo_usuario)
								->first();

						if($fase instanceof RegistroFaseUsuario){
							$object->registered = true;
							$object->requirements = Convocatoria::validateRequirements($object->codigo_orientacion_convocatoria, $fase->codigo_fase, $call->codigo_convocatoria);
						}

						$entitysUser = Entidad::getUserEntitys($call->codigo_convocatoria);
						if(is_array($entitysUser) && count($entitysUser)){
							$object->userentitys = $entitysUser;
						}

					break;

					// Case 2 (User)
					case OrientacionConvocatoria::getOrientation('user'):
						$fase = RegistroFaseUsuario::join('core.fase', 'registro_fase_usuario.codigo_fase', '=', 'fase.codigo_fase')
								->where('fase.codigo_convocatoria', $call->codigo_convocatoria)
								->where('registro_fase_usuario.codigo_estado', Estado::getState('active'))
								->where('registro_fase_usuario.codigo_usuario', Auth::user()->codigo_usuario)
								->first();
						if($fase instanceof RegistroFaseUsuario){
							$object->registered = true;
							$object->requirements = Convocatoria::validateRequirements($object->codigo_orientacion_convocatoria, $fase->codigo_fase, $call->codigo_convocatoria);
						}
					break;
				}
			}

			// Secure srcparams
			$object->srcparams = TuProyecto::encryptSrcParams([$call->codigo_convocatoria, Recurso::getResource('convocatoria.gestion')]);
		}
		return $object;
	}

	public static function validateRequirements($codigo_orientacion_convocatoria, $codigo_fase, $codigo_convocatoria)
	{
		$response = new \stdClass();
		$response->success = true;

		$query = RequisitoFase::query();
		$query->join('core.requisito_convocatoria', 'requisito_fase.codigo_requisito_convocatoria', '=', 'requisito_convocatoria.codigo_requisito_convocatoria');
		$query->select('nombre_requisito_convocatoria',  'codigo_modulo', 'codigo_registro_modulo');
		$query->where('requisito_fase.codigo_fase', '=', $codigo_fase);
		$requirements = $query->get();

		$datas = [];
		switch ($codigo_orientacion_convocatoria) {
			
			// Case 2 (User)
			case OrientacionConvocatoria::getOrientation('user'):
				foreach ($requirements as $requirement) {
					$data = new \stdClass();
					$data->name = $requirement->nombre_requisito_convocatoria;
					$data->success = true;

					switch ($requirement->codigo_modulo) {
						// Survey
						case Modulo::getModule('surveys'):
							$survey = UsuarioEncuesta::where('usuario_encuesta.codigo_encuesta', '=', $requirement->codigo_registro_modulo)
								->where('usuario_encuesta.codigo_estado', '=', Estado::getState('complete'))
								->where('usuario_encuesta.codigo_usuario', '=', Auth::user()->codigo_usuario)->first();

							$source = Encuesta::find($requirement->codigo_registro_modulo);
							$data->name = sprintf('%s - %s', $requirement->nombre_requisito_convocatoria, $source->nombre_encuesta);
							if(!$survey instanceof UsuarioEncuesta){
								$data->msg = Lang::get('validation.survey');
								$data->redirect = '#';
								$data->success = false;
								// Global validation requirements
								$response->success = false;
							}
						break;

						// User
						case Modulo::getModule('users'):
							$user = ObligatorioUsuario::validate(Auth::user()->codigo_usuario, $codigo_fase);
							if(!$user->success){
								$data->redirect = '#';
								$data->msg = $user->errors;
								$data->success = false;
								// Global validation requirements
								$response->success = false;
							}
						break;
					}

					$datas[] = $data;
				}
			break;
		}
		$response->data = $datas;
		return $response;
	}

	public function metatitle()
	{
		$meta_title = "%s / %s";
		return sprintf($meta_title, Lang::choice('call.call',1), $this->attributes['nombre_convocatoria']);
	}

	public function fase_registro()
	{
		return $this->fases()->where('fase.codigo_estado', Estado::getState('active'))
			->whereRaw('CURRENT_DATE between fase.fecha_inicio_fase and fase.fecha_fin_fase')
			->where('fase.fase_registro', true)->first();
	}

	/**
	 * Defining Relations
	*/
	public function fases()
	{
		return $this->hasMany('App\Fase','codigo_convocatoria','codigo_convocatoria');
	}

	public function documentos()
	{
		return $this->hasMany('App\AdjuntoConvocatoria','codigo_convocatoria','codigo_convocatoria');
	}
}
