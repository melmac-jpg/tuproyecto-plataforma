<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

use Input, Auth, DB, URL;

use TuProyecto, Custom\Innpulsa;

class AsignacionJurado extends Model
{
    /**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'core.asignacion_jurado';

	public $timestamps = false;

	public $incrementing = false;

	public static function getProjectsEvaluation()
   	{
   		$projects = [];
		$query = AsignacionJurado::query();
		$query->select('registro_convocatoria.numero_registro_convocatoria as id_aplication','asignacion_jurado.codigo_asignacion_jurado', 'asignacion_jurado.lugar_evaluacion_jurado', 'asignacion_jurado.fecha_evaluacion_jurado', 'asignacion_jurado.codigo_usuario as owner','asignacion_jurado.codigo_convocatoria', 'convocatoria.url_convocatoria', 'asignacion_jurado.codigo_usuario', 'fecha_asignacion_jurado', 'imagen_usuario', 'nombre_usuario', 'nickname_usuario', 'convocatoria.nombre_convocatoria', DB::raw('(CASE  WHEN codigo_resultado_evaluacion IS NULL THEN false ELSE true END) as evaluation'), 'registro_fase_usuario.codigo_fase', 'fase.codigo_evaluacion_emprendimiento', 'registro_fase_usuario.fecha_registro_fase_usuario', 'registro_fase_usuario.hora_registro_fase_usuario', 'asignacion_jurado.codigo_registro_fase_usuario', 'fase.url_fase', 'fase.nombre_fase',
			DB::raw('current_date - fecha_registro_fase_usuario as postulation_days'));

		// User project
		$query->join('core.registro_fase_usuario', 'asignacion_jurado.codigo_registro_fase_usuario', '=', 'registro_fase_usuario.codigo_registro_fase_usuario');

		$query->join('core.fase', 'registro_fase_usuario.codigo_fase', '=', 'fase.codigo_fase');
		$query->join('seguridad.usuario', 'registro_fase_usuario.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');
		$query->join('core.convocatoria', 'fase.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria');
		$query->join('core.encuesta', 'convocatoria.codigo_encuesta', '=', 'encuesta.codigo_encuesta');

		// User institution
		$query->join('core.usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
        });
        $query->join('core.dato_entidad', 'usuario_institucion.codigo_usuario_institucion', '=', 'dato_entidad.codigo_usuario_institucion');

		// Get Results Evaluation
		$query->leftjoin('core.resultado_evaluacion_emprendimiento', function($join) {
			$join->on('resultado_evaluacion_emprendimiento.codigo_evaluacion_emprendimiento', '=', 'fase.codigo_evaluacion_emprendimiento')
				->on('resultado_evaluacion_emprendimiento.codigo_asignacion_jurado', '=', 'asignacion_jurado.codigo_asignacion_jurado')
				->where('resultado_evaluacion_emprendimiento.codigo_usuario', '=', Auth::user()->codigo_usuario);
        });

        $query->join('core.registro_convocatoria', 'registro_fase_usuario.codigo_registro_convocatoria', '=', 'registro_convocatoria.codigo_registro_convocatoria');

        // Filters
        if(Input::has('state')) {
			$query->where('asignacion_jurado.codigo_estado', Input::get('state'));

		}else{
			$query->where('asignacion_jurado.codigo_estado', Estado::getState('active'));
		}

		if(Input::has('industry')){
			$query->where('dato_entidad.codigo_categoria_proyecto', Input::get('industry'));
		}

		if(Input::has('program')){
			$query->where('convocatoria.codigo_convocatoria', Input::get('program'));
		}

		if(Input::has('entrepreneurship')) {
            $query->whereRaw("usuario.nombre_usuario ilike '%".Input::get('entrepreneurship')."%'");
        }

       	if(Input::has('code')){
			$query->where('registro_convocatoria.numero_registro_convocatoria', Input::get('code'));
		}
		$query->where('asignacion_jurado.codigo_usuario', Auth::user()->codigo_usuario);

		// Get total posts
		$total_entries = $query->count();

		// Get posts
   		$query->orderBy('registro_fase_usuario.fecha_registro_fase_usuario', 'asc');
   		$query->orderBy('registro_fase_usuario.hora_registro_fase_usuario', 'asc');
		$data = $query->skip(Input::get('offset'))->take(Input::get('limit'))->get();

		if(count($data) > 0) {
			foreach ($data as $project) {

				$entrepreneurship = new \stdClass();
				$entrepreneurship->id_aplication = $project->id_aplication;
				$entrepreneurship->codigo_fase = $project->codigo_fase;
				$entrepreneurship->codigo_asignacion_jurado = $project->codigo_asignacion_jurado;
				$entrepreneurship->nombre_fase = $project->nombre_fase;
				$entrepreneurship->lugar_evaluacion_jurado = $project->lugar_evaluacion_jurado;
				$entrepreneurship->fecha_evaluacion_jurado = $project->fecha_evaluacion_jurado;
				$entrepreneurship->url_fase = $project->url_fase;
				$entrepreneurship->nickname_usuario_proyecto = $project->nickname_usuario;
				$entrepreneurship->imagen_usuario_proyecto = $project->imagen_usuario;
				$entrepreneurship->nombre_usuario_proyecto = $project->nombre_usuario;
				$entrepreneurship->url_convocatoria = $project->url_convocatoria;
				$entrepreneurship->nombre_convocatoria = $project->nombre_convocatoria;
				$entrepreneurship->fecha_asignacion_jurado = $project->fecha_asignacion_jurado;
				$entrepreneurship->fecha_registro_fase_usuario = $project->fecha_registro_fase_usuario;
				$entrepreneurship->hora_registro_fase_usuario = $project->hora_registro_fase_usuario;
				$entrepreneurship->evaluation = $project->evaluation;
				$entrepreneurship->codigo_evaluacion_emprendimiento = $project->codigo_evaluacion_emprendimiento;
				$entrepreneurship->postulation_days = $project->postulation_days;

				$projects[] = $entrepreneurship;
			}
		}

		$response = new \stdClass();
		$response->total_entries = $total_entries;
		$response->items = $projects;
   		return $response;
   	}

   	public static function getDataEvaluation(Usuario $user, $phase)
   	{
   		$query = AsignacionJurado::query();
		$query->select('asignacion_jurado.codigo_asignacion_jurado', 'evaluacion_emprendimiento.sugerencias_marketplace', 'evaluacion_emprendimiento.observaciones_fase', 'evaluacion_emprendimiento.subgrupos_evaluacion_emprendimiento', 'evaluacion_emprendimiento.promedio_acumulado_evaluacion_emprendimiento', 'asignacion_jurado.lugar_evaluacion_jurado', 'asignacion_jurado.fecha_evaluacion_jurado', 'fase.codigo_evaluacion_emprendimiento','asignacion_jurado.codigo_convocatoria','convocatoria.url_convocatoria','asignacion_jurado.codigo_usuario', 'registro_fase_usuario.codigo_usuario as seg_codigo_usuario', 'fecha_asignacion_jurado',DB::raw("(CASE person.tipo_usuario WHEN ".Usuario::typeUser('person')." THEN person.nombre_usuario || ' ' || COALESCE(persona.primer_apellido_persona, '') || ' ' || COALESCE(persona.segundo_apellido_persona, '') ELSE person.nombre_usuario END) as nombre_usuario"), 'ciudad.nombre_ciudad', 'pais.nombre_pais', 'cityproject.nombre_ciudad as nombre_ciudad_proyecto', 'countryproject.nombre_pais as nombre_pais_proyecto', 'convocatoria.codigo_encuesta', 'comentario_resultado_evaluacion', 'codigo_resultado_evaluacion', DB::raw('(CASE  WHEN codigo_resultado_evaluacion IS NULL THEN false ELSE true END) as evaluation'), 'person.imagen_usuario as imagen_usuario', 'person.imagen_usuario as imagen_usuario', 'person.codigo_usuario as owner', 'encuesta.url_encuesta', 'asignacion_jurado.codigo_registro_fase_usuario', 'fase.nombre_fase', 'fase.url_fase', 'nombre_categoria_proyecto', 'fase_cancelacion', 'fase_entidad_editable',

		// Project data
			DB::raw("usuario.nombre_usuario as nombre_usuario_proyecto"),
			DB::raw("usuario.imagen_usuario as imagen_usuario_proyecto"),
			DB::raw("usuario.nickname_usuario as nickname_usuario_proyecto"),
			DB::raw("usuario.biografia_usuario as biografia_usuario_proyecto"));

		// User project
		$query->join('core.registro_fase_usuario', 'asignacion_jurado.codigo_registro_fase_usuario', '=', 'registro_fase_usuario.codigo_registro_fase_usuario');
		$query->join('core.fase', 'registro_fase_usuario.codigo_fase', '=', 'fase.codigo_fase');
		$query->join('core.evaluacion_emprendimiento', 'evaluacion_emprendimiento.codigo_evaluacion_emprendimiento', '=', 'fase.codigo_evaluacion_emprendimiento');

		$query->join('seguridad.usuario', 'registro_fase_usuario.codigo_usuario', '=', 'usuario.codigo_usuario');
		$query->leftJoin('core.persona', 'usuario.codigo_usuario', '=', 'persona.codigo_usuario');

		$query->join('core.entidad', 'registro_fase_usuario.codigo_usuario', '=', 'entidad.codigo_usuario');
		$query->join('seguridad.usuario as person', 'entidad.seg_codigo_usuario', '=', 'person.codigo_usuario');

		// User institution
		$query->join('core.usuario_institucion', function($join) {
			$join->on('usuario_institucion.codigo_usuario', '=', 'usuario.codigo_usuario')
				->where('usuario_institucion.codigo_institucion', '=', RegistroSesion::getInstitution())
				->where('usuario_institucion.codigo_estado', '=', Estado::getState('active'));
        });
        $query->join('core.dato_entidad', 'usuario_institucion.codigo_usuario_institucion', '=', 'dato_entidad.codigo_usuario_institucion');
		$query->leftjoin('core.categoria_proyecto', 'dato_entidad.codigo_categoria_proyecto', '=', 'categoria_proyecto.codigo_categoria_proyecto');

        $query->join('core.convocatoria', 'fase.codigo_convocatoria', '=', 'convocatoria.codigo_convocatoria');
		$query->join('core.encuesta', 'convocatoria.codigo_encuesta', '=', 'encuesta.codigo_encuesta');

        // City / Country
		$query->leftjoin('core.ciudad', 'person.codigo_ciudad', '=', 'ciudad.codigo_ciudad');
		$query->leftjoin('core.pais', 'ciudad.codigo_pais', '=', 'pais.codigo_pais');

		// City / Country / Project
		$query->leftjoin('core.ciudad as cityproject', 'usuario.codigo_ciudad', '=', 'cityproject.codigo_ciudad');
		$query->leftjoin('core.pais as countryproject', 'cityproject.codigo_pais', '=', 'countryproject.codigo_pais');

		// Get Results Evaluation
		$query->leftjoin('core.resultado_evaluacion_emprendimiento', function($join) use($user){
			$join->on('resultado_evaluacion_emprendimiento.codigo_evaluacion_emprendimiento', '=', 'fase.codigo_evaluacion_emprendimiento')
				->where('resultado_evaluacion_emprendimiento.codigo_usuario', '=', Auth::user()->codigo_usuario)
				->where('resultado_evaluacion_emprendimiento.seg_codigo_usuario', '=', $user->codigo_usuario);
        });

		$query->where('usuario.nickname_usuario', $user->nickname_usuario);
		$query->where('asignacion_jurado.codigo_usuario', Auth::user()->codigo_usuario);
		$query->where('fase.url_fase', $phase);
		$query->whereIn('asignacion_jurado.codigo_estado', [Estado::getState('active'), Estado::getState('evaluated')]);
   		$query->orderBy('registro_fase_usuario.codigo_usuario','desc');

   		// dd('Inst: ', RegistroSesion::getInstitution(), 'Usuario: ', Auth::user()->codigo_usuario, 'Seg Usuario: ', $user->codigo_usuario, 'Nick: ', $user->nickname_usuario);

		return $query->first();
   	}

   	/**
	* Build Projects Evaluation.
	*/
   	public static function buildEvaluation($evaluation)
   	{
		$object = new \stdClass();
		$object->codigo_usuario = TuProyecto::encryptSrcParams([$evaluation->codigo_usuario]);
		$object->seg_codigo_usuario = TuProyecto::encryptSrcParams([$evaluation->seg_codigo_usuario]);
		$object->id_proyecto = $evaluation->seg_codigo_usuario;
		$object->fecha_asignacion_jurado = $evaluation->fecha_asignacion_jurado;
		$object->lugar_evaluacion_jurado = $evaluation->lugar_evaluacion_jurado;
		$object->fecha_evaluacion_jurado = $evaluation->fecha_evaluacion_jurado;
		$object->nombre_usuario = $evaluation->nombre_usuario;
		$object->url_profile = $evaluation->usuario->getProfileUrl();
		$object->imagen_usuario = $evaluation->imagen_usuario;
		$object->nombre_ciudad = $evaluation->nombre_ciudad;
		$object->nombre_pais = $evaluation->nombre_pais;
		$object->url_convocatoria = $evaluation->url_convocatoria;
		$object->url_encuesta = $evaluation->url_encuesta;
		$object->codigo_convocatoria = $evaluation->codigo_convocatoria;
		$object->nombre_convocatoria = $evaluation->nombre_convocatoria;

		$object->nombre_usuario_proyecto = $evaluation->nombre_usuario_proyecto;
		$object->url_profile_proyecto = URL::route('proyecto.proyecto', ['proyecto' => $evaluation->nickname_usuario_proyecto], false);
		$object->biografia_usuario_proyecto = $evaluation->biografia_usuario_proyecto;
		$object->imagen_usuario_proyecto = $evaluation->imagen_usuario_proyecto;
		$object->nickname_usuario_proyecto = $evaluation->nickname_usuario_proyecto;
		$object->nombre_categoria_proyecto = $evaluation->nombre_categoria_proyecto;
		$object->nombre_ciudad_proyecto = $evaluation->nombre_ciudad_proyecto;
		$object->nombre_pais_proyecto = $evaluation->nombre_pais_proyecto;
		$object->codigo_tipo_evaluacion_item = $evaluation->codigo_tipo_evaluacion_item;

		$object->codigo_evaluacion_emprendimiento = $evaluation->codigo_evaluacion_emprendimiento;
		$object->codigo_registro_fase_usuario = $evaluation->codigo_registro_fase_usuario;
		$object->nombre_fase = $evaluation->nombre_fase;
		$object->fase_cancelacion = $evaluation->fase_cancelacion;
		$object->fase_entidad_editable = $evaluation->fase_entidad_editable;
		$object->codigo_asignacion_jurado = $evaluation->codigo_asignacion_jurado;
		$object->url_fase = $evaluation->url_fase;
		$object->subgrupos_evaluacion_emprendimiento = $evaluation->subgrupos_evaluacion_emprendimiento;
		$object->promedio_acumulado_evaluacion_emprendimiento = $evaluation->promedio_acumulado_evaluacion_emprendimiento;

		// Categorias producto
		$object->categorias_producto = $evaluation->sugerencias_marketplace ? CategoriaProducto::getCategories(): null;

		// Get Items Evatualition
		$query = $evaluation->questions();
		$query->select('item_evaluacion_emprendimiento.codigo_grupo_item_eval','grupo_item_eval.nombre_grupo_item_eval', 'item_evaluacion_emprendimiento.codigo_item_evaluacion', 'item_evaluacion_emprendimiento.codigo_tipo_evaluacion_item','item_evaluacion_emprendimiento.codigo_grup_opc_eval_pregunta', 'item_evaluacion_emprendimiento.nombre_item_evaluacion', 'nombre_grup_opc_eval_pregunta');
		$query->leftJoin('core.grup_opc_eval_pregunta', 'item_evaluacion_emprendimiento.codigo_grup_opc_eval_pregunta', '=', 'grup_opc_eval_pregunta.codigo_grup_opc_eval_pregunta');
		$query->leftJoin('core.grupo_item_eval', 'item_evaluacion_emprendimiento.codigo_grupo_item_eval', '=', 'grupo_item_eval.codigo_grupo_item_eval');
		$query->where('item_evaluacion_emprendimiento.codigo_estado', '=', Estado::getState('active'));
		$query->orderBy('item_evaluacion_emprendimiento.orden_item_eval_emprendi','asc');
		$arItems = $query->get();

		// Get Results Evaluation
		$object->evaluation = $evaluation->evaluation;
		$object->comentario_evaluacion = $evaluation->comentario_resultado_evaluacion;

		$califications = [];
		if($evaluation->evaluation && $evaluation->codigo_resultado_evaluacion != null) {
			// Get Califications
			$query = EvaluacionItemEmprendimiento::query();
			$query->select('evaluacion_item_emprendimiento.codigo_item_evaluacion', 'valor_evaluacion_item', 'item_evaluacion_emprendimiento.codigo_grupo_item_eval', DB::raw('COALESCE(opc_eval_pregunta.valor_opc_eval_pregunta, 0) AS valor_opc_eval_pregunta'));
			$query->join('core.item_evaluacion_emprendimiento', 'item_evaluacion_emprendimiento.codigo_item_evaluacion', '=', 'evaluacion_item_emprendimiento.codigo_item_evaluacion');
			$query->leftJoin('core.opc_eval_pregunta', function($join) {
	       		$join->on('evaluacion_item_emprendimiento.valor_evaluacion_item', '=', 'opc_eval_pregunta.codigo_opc_eval_pregunta');
			});
			$query->where('codigo_resultado_evaluacion', $evaluation->codigo_resultado_evaluacion);
			$califications = $query->get();
		}

		// Get Answers
		$query = RespuestaEncuesta::query();
		$query->select('pregunta_encuesta.codigo_pregunta_encuesta', 'respuesta_encuesta.texto_respuesta_encuesta', 'respuesta_encuesta.codigo_opcion_encuesta', 'respuesta_encuesta.cor_codigo_opcion_encuesta');
		$query->join('core.pregunta_encuesta', 'respuesta_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
		$query->where('pregunta_encuesta.codigo_encuesta', $evaluation->codigo_encuesta);
		$query->where('respuesta_encuesta.codigo_usuario', $evaluation->seg_codigo_usuario);
		$query->where('respuesta_encuesta.codigo_estado', Estado::getState('active'));
		$answers = $query->get();

		// Groups Item Evaluation
		$query = GrupoItemEval::query();
		$query->select('item_evaluacion_emprendimiento.codigo_grupo_item_eval','nombre_grupo_item_eval', 'promedio_conmutado', 'sigla_grupo_item_eval');
		$query->join('core.item_evaluacion_emprendimiento', 'grupo_item_eval.codigo_grupo_item_eval', '=', 'item_evaluacion_emprendimiento.codigo_grupo_item_eval');
		$query->where('codigo_evaluacion_emprendimiento', $evaluation->codigo_evaluacion_emprendimiento);
		$query->where('item_evaluacion_emprendimiento.codigo_estado', Estado::getState('active'));
		$query->orderBy('grupo_item_eval.orden_grupo_item_eval','asc');
		$query->groupBy('grupo_item_eval.codigo_grupo_item_eval','item_evaluacion_emprendimiento.codigo_grupo_item_eval','nombre_grupo_item_eval');
		$groups = $query->get();

		// Recomendaciones fase anterior
		$object->recomendacion_fase = null;
		if($evaluation->observaciones_fase) {
			if ($evaluation->codigo_evaluacion_emprendimiento == 10) {
				$query = ResultadoEvaluacionEmprendimiento::query();
				$query->join('core.asignacion_jurado', 'asignacion_jurado.codigo_asignacion_jurado', '=', 'resultado_evaluacion_emprendimiento.codigo_asignacion_jurado');
				$query->join('core.registro_fase_usuario', 'registro_fase_usuario.codigo_registro_fase_usuario', '=', 'asignacion_jurado.codigo_registro_fase_usuario');
				$query->where('codigo_evaluacion_emprendimiento', 9);
				$query->where('registro_fase_usuario.codigo_usuario', $evaluation->seg_codigo_usuario);
				$query->orderBy('resultado_evaluacion_emprendimiento.codigo_resultado_evaluacion', 'desc');
				$evaluacion_anterior = $query->first();
				$object->recomendacion_fase = $evaluacion_anterior->comentario_resultado_evaluacion;
			}
		}

		// Promedio general evaluaciones
		if($evaluation->promedio_acumulado_evaluacion_emprendimiento)
		{
			$object->promedio_acumulado = null;
			$object->promedio_total_acumulado = null;
			if ($evaluation->codigo_evaluacion_emprendimiento == 10) {
				$promedio_total_acumulado = 0;
				foreach ($groups as $group) {
					$item = new \stdClass();
					$item->nombre_item = $group->nombre_grupo_item_eval;
					if( in_array($group->codigo_grupo_item_eval, [GrupoItemEval::getGroup('enterprising_team')]) ) {
						$item->promedio_item = sprintf('%s %s', $group->generalAverageGroup($evaluation->seg_codigo_usuario), '%');
						$promedio_total_acumulado += ( ($group->generalAverageGroup($evaluation->seg_codigo_usuario) / 100) * 40);
					}elseif ( in_array($group->codigo_grupo_item_eval, [GrupoItemEval::getGroup('market'), GrupoItemEval::getGroup('product')]) ) {
						$item->promedio_item = sprintf('%s %s', $group->generalAverageGroup($evaluation->seg_codigo_usuario), '%');
						$promedio_total_acumulado += ( ($group->generalAverageGroup($evaluation->seg_codigo_usuario) / 100) * 25);
					}elseif ( in_array($group->codigo_grupo_item_eval, [GrupoItemEval::getGroup('productive_chains')]) ) {
						$item->promedio_item = sprintf('%s %s', $group->generalAverageGroup($evaluation->seg_codigo_usuario), '%');
						$promedio_total_acumulado += ( ($group->generalAverageGroup($evaluation->seg_codigo_usuario) / 100) * 10);
					}
					$object->promedio_acumulado[] = $item;
				}

				// Total
				$object->promedio_total_acumulado = sprintf('%s %s', round($promedio_total_acumulado), '%');
			}
		}

		$groupsItem = [];
		foreach ($groups as $group) {

			$itemgroup = new \stdClass();
			$itemgroup->codigo_grupo_item_eval = $group->codigo_grupo_item_eval;
			$itemgroup->nombre_grupo_item_eval = $group->nombre_grupo_item_eval;
			$itemgroup->promedio_conmutado = $group->promedio_conmutado ? $group->averageGroup($evaluation->seg_codigo_usuario): null;
			$itemgroup->sigla_grupo_item_eval = $group->sigla_grupo_item_eval;

			$itemgroup->items = [];
			$questions = [];
			$itemsEval = $arItems->where('codigo_grupo_item_eval', $group->codigo_grupo_item_eval);

			if($itemsEval->count() > 0) {
				foreach ($itemsEval as $itemeval) {
					$item = new \stdClass();
					$item->codigo_item_evaluacion = $itemeval->codigo_item_evaluacion;
					$item->nombre_item_evaluacion = $itemeval->nombre_item_evaluacion;
					$item->codigo_tipo_evaluacion_item = $itemeval->codigo_tipo_evaluacion_item;
					$item->codigo_grup_opc_eval_pregunta = $itemeval->codigo_grup_opc_eval_pregunta;
					$item->nombre_grup_opc_eval_pregunta = $itemeval->nombre_grup_opc_eval_pregunta;

					$item->preguntas = [];
					$argquestions= AgrupacionItemEval::select('pregunta_encuesta.*', 'pregunta.cor_codigo_pregunta_encuesta as pregunta_padre', 'pregunta.codigo_opcion_encuesta', 'texto_pregunta_encuesta', 'agrupacion_item_ejex', 'agrupacion_item_ejey', 'sigla_moneda')
							->join('core.pregunta_encuesta', 'agrupacion_item_eval.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta')
							->leftJoin('core.subpregunta_encuesta as pregunta', 'pregunta_encuesta.codigo_pregunta_encuesta', '=', 'pregunta.codigo_pregunta_encuesta')
							->leftJoin('core.moneda', 'pregunta_encuesta.codigo_moneda', '=', 'moneda.codigo_moneda')
							->where('codigo_item_evaluacion',$itemeval->codigo_item_evaluacion)
							->where('agrupacion_item_eval.codigo_estado', Estado::getState('active'))
							->get();

					if($argquestions instanceof Collection && $argquestions->count() > 0) {
						$questiongroups = [];
						foreach ($argquestions as $q) {
							if($q->codigo_pregunta_encuesta != ''){
								$itemq = new \stdClass();
								$itemq->codigo_pregunta_encuesta = $q->codigo_pregunta_encuesta;
								$itemq->tipo_campo_pregunta = $q->tipo_campo_pregunta;
								$itemq->texto_pregunta_encuesta = $q->texto_pregunta_encuesta;
								$itemq->codigo_moneda = $q->codigo_moneda;
								$itemq->sigla_moneda = $q->sigla_moneda;
								$itemq->clase_pregunta_encuesta = $q->clase_pregunta_encuesta;
								$itemq->pregunta_padre = $q->pregunta_padre;
								$itemq->codigo_opcion_encuesta = $q->codigo_opcion_encuesta;
								$itemq->tipo_pregunta_encuesta = $q->tipo_pregunta_encuesta;
								$itemq->agrupacion_item_ejex = $q->agrupacion_item_ejex;
								$itemq->agrupacion_item_ejey = $q->agrupacion_item_ejey;

								$itemq->respuesta = [];
								$options = [];
								// Build answer
								if($answers instanceof Collection) {
									$itemq->respuesta = RespuestaEncuesta::buildAnswer($answers, $q->tipo_pregunta_encuesta, $q->codigo_pregunta_encuesta);
								}
								// Options questions closed, unique or mulplique answer (y-axis)
								if(in_array($q->tipo_pregunta_encuesta, [PreguntaEncuesta::getType('single'), PreguntaEncuesta::getType('multiple'), PreguntaEncuesta::getType('matriz')])) {
									// Choices closed questions
									$arChoicesy = OpcionPreguntaEncuesta::where('codigo_pregunta_encuesta',$q->codigo_pregunta_encuesta)->where('codigo_estado', Estado::getState('active'))->where('eje_opcion', OpcionPreguntaEncuesta::getAxis('y'))->orderBy('orden_opcion_encuesta', 'asc')->orderBy('codigo_opcion_encuesta', 'asc')->get();

									if($arChoicesy->count() > 0) {
										foreach ($arChoicesy as $choice) {
											$choiceItem = new \stdClass();
											$choiceItem->codigo_opcion_encuesta = $choice->codigo_opcion_encuesta;
											$choiceItem->texto_opcion_encuesta = $choice->texto_opcion_encuesta;
											$choiceItem->calculado_opcion_encuesta = $choice->calculado_opcion_encuesta;
											$choiceItem->referencia_opcion_encuesta = $choice->referencia_opcion_encuesta;
											$choiceItem->tipo_campo_opcion = $choice->tipo_campo_opcion;
											if($choice->calculado_opcion_encuesta == true){
												$choiceItem->formula_opcion_encuesta = $choice->formula_opcion_encuesta;
											}
											$options[] = $choiceItem;
										}
									}
								}
								$itemq->opciones = $options;

								// Options questions matriz (x-axis)
								$campos_opciones = [];
								if(in_array($q->tipo_pregunta_encuesta, [PreguntaEncuesta::getType('matriz')])) {
									// Choices closed questions
									$arChoicesx = OpcionPreguntaEncuesta::where('codigo_estado', Estado::getState('active'))
									->where('eje_opcion', OpcionPreguntaEncuesta::getAxis('x'))
									->where('codigo_pregunta_encuesta', $q->codigo_pregunta_encuesta)
									->orderBy('orden_opcion_encuesta', 'asc')->orderBy('codigo_opcion_encuesta', 'asc')
									->get();
									if($arChoicesx->count() > 0) {
										foreach ($arChoicesx as $choice) {
											$choiceItem = new \stdClass();
											$choiceItem->codigo_opcion_encuesta = $choice->codigo_opcion_encuesta;
											$choiceItem->texto_opcion_encuesta = $choice->texto_opcion_encuesta;
											$choiceItem->calculado_opcion_encuesta = $choice->calculado_opcion_encuesta;
											$choiceItem->referencia_opcion_encuesta = $choice->referencia_opcion_encuesta;
											$choiceItem->tipo_campo_opcion = $choice->tipo_campo_opcion;
											if($choice->calculado_opcion_encuesta == true){
												$choiceItem->formula_opcion_encuesta = $choice->formula_opcion_encuesta;
											}
											$campos_opciones[] = $choiceItem;
										}
									}
								}
								$itemq->campos_opciones = $campos_opciones;
								$questiongroups[] = $itemq;
							}
						}
						$item->preguntas = $questiongroups;
					}

					$item->calification = [];
					// Values calification
					if($califications instanceof Collection) {
						$item->calification = $califications->where('codigo_item_evaluacion', $itemeval->codigo_item_evaluacion)->pluck('valor_evaluacion_item')->first();
					}

					// Add item
					$questions[] = $item;
				}

				// Options Evaluation
				$query = OpcionEvaluacionPregunta::query();
				$query->select('codigo_grup_opc_eval_pregunta', 'codigo_opc_eval_pregunta', 'nombre_opc_eval_pregunta');
				$query->whereIn('codigo_grup_opc_eval_pregunta', $arItems->unique('codigo_grup_opc_eval_pregunta')->pluck('codigo_grup_opc_eval_pregunta')->all());
				$query->where('codigo_estado', Estado::getState('active'));
				$query->orderBy('valor_opc_eval_pregunta', 'desc');
				$object->options = $query->get();
			}

			$itemgroup->items = $questions;
			// Add itemgroup
			$groupsItem[] = $itemgroup;
		}

		// Calculo total evaluacion
		$object->valor_total_evaluacion = null;
		$object->recomendacion_evaluacion = null;
		if($evaluation->codigo_evaluacion_emprendimiento == 9)
		{
			$valor_total_evaluacion = 0;
			foreach ($groups as $group) {
				$scroring = $valor_total_evaluacion = Innpulsa::averageGroup($group, $evaluation->seg_codigo_usuario);
				if($califications instanceof Collection) {
					$evaluationsgrop = $califications->where('codigo_grupo_item_eval', $group->codigo_grupo_item_eval);
					$calification = $evaluationsgrop->sum('valor_opc_eval_pregunta');

					if($evaluationsgrop->count() > 0){
						$valor_total_evaluacion = ($scroring + $calification) /2;
					}
				}
				$object->valor_total_evaluacion += $valor_total_evaluacion;
			}

			if($object->valor_total_evaluacion >= 60) {
				$object->recomendacion_evaluacion = "Se recomienda para Reto 2: Conversa Con Expertos";
			}else{
				$object->recomendacion_evaluacion = "Aunque tienes un producto (bien o servicio) validado comercialmente, te recomendamos analizar  el valor agregado que tu producto o servicio aporta a los clientes, para que puedas identificar cómo tu  producto resuelve la necesidad de tu cliente, qué beneficios debe esperar el cliente de tu producto y por qué te debe elegir a ti y no a tu competencia.";
			}
		}elseif ($evaluation->codigo_evaluacion_emprendimiento == 10) {
			foreach ($groups as $group) {
				if( in_array($group->codigo_grupo_item_eval, [GrupoItemEval::getGroup('enterprising_team')]) ) {
					$object->valor_total_evaluacion += ($group->averageGroup($evaluation->seg_codigo_usuario) / 100) * 40;
				}elseif ( in_array($group->codigo_grupo_item_eval, [GrupoItemEval::getGroup('market'), GrupoItemEval::getGroup('product')]) ) {
					$object->valor_total_evaluacion += ($group->averageGroup($evaluation->seg_codigo_usuario) / 100) * 25;
				}elseif ( in_array($group->codigo_grupo_item_eval, [GrupoItemEval::getGroup('productive_chains')]) ) {
					$object->valor_total_evaluacion += ($group->averageGroup($evaluation->seg_codigo_usuario) / 100) * 10;
				}
			}
		}

		$object->grupos = $groupsItem;
		return $object;
   	}

   	public function getAllowedUsers()
  	{
  		// by default, the evaluator of the resource is allowed
  		return [$this->attributes['codigo_usuario']];
  	}

   	/**
	 * Defining Relations
	*/

	public function usuario()
    {
        return $this->hasOne('App\Usuario','codigo_usuario','owner');
    }

    public function questions()
    {
        return $this->hasMany('App\ItemEvaluacionEmprendimiento','codigo_evaluacion_emprendimiento','codigo_evaluacion_emprendimiento');
    }
}
