<?php

/**
 * Permite personalizar procesos para la institución Ruta N.
 * @author Ayriel Noriega <ayrieltuproyecto@gmail.com>
 * @author Harold Rodríguez <hartuproyecto@gmail.com>
 */
namespace App\Custom;

use App,
	Auth,
	AWS,
	DB,
	Lang,
	Log,
	SendEmail;

use App\AsignacionGestorVoucher,
	App\Asesoria,
	App\Ciudad,
	App\ConvocatoriaMentoria,
	App\Compra,
	App\DatoEntidad,
	App\DetalleVoucher,
	App\Entidad,
	App\Estado,
	App\Fase,
	App\Mentoria,
	App\PreguntaEncuesta,
	App\RegistroFaseUsuario,
	App\RegistroSesion,
	App\ResultadoEvaluacionEmprendimiento,
	App\Usuario,
	App\UsuarioEncuesta,
	App\EdicionEvaluacion;

class SiinovaBolivar
{
	/**
	 * Se definen atributos.
	 * @Annotation atributo $id_institution equivale al codigo_institucion de Ruta N.
	 * @access public
	 */
	public static $program_ruta_del_emprendimiento = 249;
	public static $codigo_evaluacion_emprendimiento_rutan = 28;
	public static $id_institution = 61;
    public static $id_group = [64,65,66,67,68];
	public static $codigo_evaluacion_datos_basicos = 29;
    public static $codigo_evaluacion_diagnostico = 30;
	private static function getUser(int $codigo_usuario)
	{
		$query = Usuario::select('usuario1.*', 'persona.*')
			->join('core.entidad', 'entidad.codigo_usuario', '=', 'usuario.codigo_usuario')
			->join('core.persona as persona', 'persona.codigo_usuario', '=', 'entidad.seg_codigo_usuario')
			->join('seguridad.usuario as usuario1', 'usuario1.codigo_usuario', '=', 'persona.codigo_usuario')
			->where('usuario.codigo_usuario', $codigo_usuario);
		return $data = $query->first();
	}

	/**
     * Envía diagnóstico de evaluación.
	 * 
	 * @param mixed $name
	 * 
     */
    public static function sendDiagnosis(RegistroFaseUsuario $register, $data, $user_project, $id_eval_result)
    {
		//Se remueven algunos datos que no se requieren.
		unset($data['seg_codigo_usuario']);
		unset($data['evaluation']);
		unset($data['url_fase']);
		unset($data['_token']);

		if ( ($register->codigo_fase == 366 || $register->codigo_fase == 367) && ($data['codigo_evaluacion_emprendimiento'] == 29 || $data['codigo_evaluacion_emprendimiento'] == 30)
		) {
			self::createPdf($register, $data, $user_project, $id_eval_result);
		}

    }
	/**
	 * Calcula el scoring por evaluación.
	 *
	 * @access private
	 * @static function
	 * @param mixed $register, $data, $user_project
	 * @return
	 */
	private static function createPdf($register, $data, $user_project, $id_eval_result)
	{
		$data_user = self::getUser($user_project->codigo_usuario);
		$full_name = $data_user->nombre_usuario . $data_user->primer_apellido_persona . $data_user->segundo_apellido_persona;
		$name_project = mb_convert_case($user_project->nombre_usuario, MB_CASE_TITLE, "UTF-8");
		$nit = $user_project->identificacion_usuario;
		$name_evaluation = self::getNameEvaluation((int) $data['codigo_evaluacion_emprendimiento']);
		$city = Ciudad::getCity($user_project->codigo_ciudad);
		$str_city = $city->nombre_ciudad . "-" . $city->distrito_ciudad . "-" . $city->codigo_pais;
		$full_city = mb_convert_case($str_city, MB_CASE_TITLE, "UTF-8");
		$web = $user_project->pagina_web_usuario;
		$project_description = $user_project->biografia_usuario;
		$date_init_project = $user_project->fecha_nacimiento_usuario;
		$emails_contacts = $data_user->correo_electronico . ", " .$user_project->correo_electronico;
		$data_entity = DatoEntidad::getDataEntity($user_project->codigo_usuario);
		$category_name = $data_entity->nombre_categoria_proyecto;
		$name_evaluator = Auth::user()->nombre_usuario . Auth::user()->primer_apellido_persona . Auth::user()->segundo_apellido_persona;
		$full_name_evaluator = mb_convert_case($name_evaluator, MB_CASE_TITLE, "UTF-8");
		$email_evaluator = Auth::user()->correo_electronico;
		$answers = self::calculateScoring($id_eval_result);
		$calculate = self::calculateTotal($answers, $data['codigo_evaluacion_emprendimiento']);

		//Preparando los datos que contendrá el pdf.
		$data_pdf = [];
		$data_pdf['_logo']            	  = RegistroSesion::getInstitutionImg();
		$data_pdf['_title_diagnosis'] 	  = $name_evaluation;
		$data_pdf['_id_eval_result']  	  = $id_eval_result;
		$data_pdf['_name_project']    	  = $name_project;
		$data_pdf['_nit']    		  	  = $nit;
		$data_pdf['_city']    		  	  = $full_city;
		$data_pdf['_web']    		  	  = $web;
		$data_pdf['_project_description'] = $project_description;
		$data_pdf['_date_init_project']   = $date_init_project;
		$data_pdf['_emails_contacts']     = $emails_contacts;
		$data_pdf['_category_name']       = $category_name;
		$data_pdf['_name_evaluator']      = $full_name_evaluator;
		$data_pdf['_email_evaluator']     = $email_evaluator;
		$data_pdf['_answers_eval']     	  = $answers;
		$data_pdf['_calculate']     	  = $calculate;



		//Prepara pdf.
		$pdf = App::make('dompdf.wrapper');
		$pdf->loadHTML(view('emails.diagnosis.rutanpdf.layout', $data_pdf));

		$s3 = AWS::createClient('s3');
		$bucket = 'static.tuproyecto.com';
		if(!$s3->doesBucketExist($bucket)) {
			$s3->createBucket(['Bucket' => $bucket]);
		}

		$file_name = sprintf('%s_%s_%s.pdf', 'diagnostico', $user_project->codigo_usuario.'_', self::$id_institution);
		$key = sprintf('%s/%s/%s/%s', 'documents', 'diagnosticos', 'siinova', $file_name);

		$result = $s3->putObject([
			'Bucket' => $bucket,
			'Key'    => $key,
			'Body'   => $pdf->output(),
			'ACL'    => 'public-read'
		]);

		$url_pdf = $result['ObjectURL'];

		//Envía correo con diagnóstico adjunto .pdf al emprendedor.
		$data = [];
		$data['_inst']     		  = self::$id_institution;
		$data['_to']       		  = $data_user->correo_electronico;
		$data['_to_name']  		  = mb_convert_case($full_name, MB_CASE_TITLE, "UTF-8");
		$data['_subject']  		  = 'REPORTE ' . $name_evaluation;
		$data['_template'] 		  = 'emails.user.diagnosis';
		$data['_fileurl']  		  = $url_pdf;
		$data['_id_eval_result']  = $id_eval_result;
		SendEmail::notification($data);

		//Envía correo con diagnóstico adjunto .pdf al evaluador.
		$data = [];
		$data['_inst']     		  = self::$id_institution;
		$data['_to']       		  = Auth::user()->correo_electronico;
		$data['_to_name']  		  = $full_name_evaluator;
		$data['_subject']  		  = 'REPORTE ' . $name_evaluation;
		$data['_template'] 		  = 'emails.user.diagnosis';
		$data['_fileurl']  		  = $url_pdf;
		$data['_id_eval_result']  = $id_eval_result;
		SendEmail::notification($data);

		return $url_pdf;
	}
    /**
     * Obtiene el nombre de la evaluación.
     *
     * @access private
	 * @static function
     * @param int $id_evaluation
     * @return null|string
     */
	private static function getNameEvaluation(int $id_evaluation)
	{
		$id_evaluation = mb_strtoupper(trim($id_evaluation));

        $name_evaluation = [
            31 => 'DIAGNÓSTICO PREINCUBACIÓN',
            32 => 'DIAGNÓSTICO INCUBACIÓN',
            33 => 'DIAGNÓSTICO ACELERACIÓN',
            34 => 'DIAGNÓSTICO CONSOLIDACIÓN'
        ];

        if (array_key_exists($id_evaluation, $name_evaluation)) {
            return $name_evaluation[$id_evaluation];
        }

        return null;
	}
	/**
     * Obtiene puntaje para el diagnóstico.
	 *
     * @access private
	 * @static function
     * @param int $id_answer_evcode_evaluationaluation
     * @return object|boolean $answers|false
     */
    private static function calculateScoring($id_eval_result)
    {
        if ( !is_null($id_eval_result) ) {

            $query = ResultadoEvaluacionEmprendimiento::query();
            $query->select('resultado_evaluacion_emprendimiento.codigo_resultado_evaluacion',
                'opc_eval_pregunta.nombre_opc_eval_pregunta as respuesta', 'grup_opc_eval_pregunta.nombre_grup_opc_eval_pregunta',
                'opc_eval_pregunta.valor_opc_eval_pregunta as puntaje', 'item_evaluacion_emprendimiento.codigo_item_evaluacion',
                'item_evaluacion_emprendimiento.codigo_grupo_item_eval',
                'resultado_evaluacion_emprendimiento.comentario_resultado_evaluacion as observacion'
            );
            $query->join('core.evaluacion_item_emprendimiento', 'evaluacion_item_emprendimiento.codigo_resultado_evaluacion', '=', 'resultado_evaluacion_emprendimiento.codigo_resultado_evaluacion');
            $query->join('core.item_evaluacion_emprendimiento', 'item_evaluacion_emprendimiento.codigo_item_evaluacion', '=', 'evaluacion_item_emprendimiento.codigo_item_evaluacion');
            $query->join('core.opc_eval_pregunta', 'opc_eval_pregunta.codigo_opc_eval_pregunta', '=', 'evaluacion_item_emprendimiento.valor_evaluacion_item');
            $query->join('core.grup_opc_eval_pregunta', 'grup_opc_eval_pregunta.codigo_grup_opc_eval_pregunta', '=', 'item_evaluacion_emprendimiento.codigo_grup_opc_eval_pregunta');
            $query->where('resultado_evaluacion_emprendimiento.codigo_resultado_evaluacion', $id_eval_result);
            $query->whereIn('item_evaluacion_emprendimiento.codigo_grupo_item_eval', self::$id_group);
            $query->orderBy('item_evaluacion_emprendimiento.codigo_item_evaluacion','ASC');
            $answers = $query->get();

            return $answers;
        } else {
            return false;
        }
	}
	/**
     * Obtiene total por evaluación.
	 *
     * @access private
	 * @static function
     * @param object $answers
     * @param int $id_evaluation
     * @return array $data
     */
    private static function calculateTotal($answers, $id_evaluation)
    {
		//Diagnóstico Preincubación.
		if ($id_evaluation == 31) {
			foreach ($answers as $answer => $value) {

				//Items de producto o servicio.
				if ($value['codigo_item_evaluacion'] == 342) {
					$score_item_342 = $value['puntaje'] * 0.5; // Peso del 50%.
				} elseif ($value['codigo_item_evaluacion'] == 343) {
					$score_item_343 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 344) {
					$score_item_344 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 345) {
					$score_item_345 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
				//Items de comercial y de mercardo.
				elseif ($value['codigo_item_evaluacion'] == 351) {
					$score_item_351 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 354) {
					$score_item_354 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 357) {
					$score_item_357 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 358) {
					$score_item_358 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 363) {
					$score_item_363 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 364) {
					$score_item_364 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
				//Items de financiero.
				elseif ($value['codigo_item_evaluacion'] == 365) {
					$score_item_365 = $value['puntaje'] * 0.4; //Peso del 40%.
				} elseif ($value['codigo_item_evaluacion'] == 366) {
					$score_item_366 = $value['puntaje'] * 0.4; //Peso del 40%.
				} elseif ($value['codigo_item_evaluacion'] == 367) {
					$score_item_367 = $value['puntaje'] * 0.2; //Peso del 20%.
				}
				//Items de equipo de trabajo.
				elseif ($value['codigo_item_evaluacion'] == 368) {
					$score_item_368 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 371) {
					$score_item_370 = $value['puntaje'] * 0.10; //Peso del 10%.
				} elseif ($value['codigo_item_evaluacion'] == 372) {
					$score_item_372 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 373) {
					$score_item_372 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 374) {
					$score_item_374 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 375) {
					$score_item_375 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 376) {
					$score_item_376 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
			}
			//Producto o servicio.
			$data['score_group_65'] = $score_item_342 + $score_item_343 + $score_item_344 + $score_item_345;
			//Comercial y de mercardo.
			$data['score_group_66'] = $score_item_351 + $score_item_354 + $score_item_357 + $score_item_358 + $score_item_363 + $score_item_364;
			//Financiero.
			$data['score_group_67'] = $score_item_365 + $score_item_366 + $score_item_367;
			//Equipo de trabajo.
			$data['score_group_68'] = $score_item_368 + $score_item_370 + $score_item_372 + $score_item_374 + $score_item_375 + $score_item_376;
		}
		//Diagnóstico Incubación.
		elseif ($id_evaluation == 32) {
			foreach ($answers as $answer => $value) {

				//Items de producto o servicio.
				if ($value['codigo_item_evaluacion'] == 377) {
					$score_item_377 = $value['puntaje'] * 0.5; // Peso del 50%.
				} elseif ($value['codigo_item_evaluacion'] == 378) {
					$score_item_378 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 379) {
					$score_item_379 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 380) {
					$score_item_380 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
				//Items de comercial y de mercardo.
				elseif ($value['codigo_item_evaluacion'] == 386) {
					$score_item_386 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 389) {
					$score_item_389 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 392) {
					$score_item_392 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 393) {
					$score_item_393 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 398) {
					$score_item_398 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 399) {
					$score_item_399 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
				//Items de financiero.
				elseif ($value['codigo_item_evaluacion'] == 400) {
					$score_item_400 = $value['puntaje'] * 0.4; //Peso del 40%.
				} elseif ($value['codigo_item_evaluacion'] == 401) {
					$score_item_401	 = $value['puntaje'] * 0.4; //Peso del 40%.
				} elseif ($value['codigo_item_evaluacion'] == 402) {
					$score_item_402 = $value['puntaje'] * 0.2; //Peso del 20%.
				}
				//Items de equipo de trabajo.
				elseif ($value['codigo_item_evaluacion'] == 403) {
					$score_item_403 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 406) {
					$score_item_406 = $value['puntaje'] * 0.10; //Peso del 10%.
				} elseif ($value['codigo_item_evaluacion'] == 407) {
					$score_item_407 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 408) {
					$score_item_408 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 409) {
					$score_item_409 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 410) {
					$score_item_410 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 411) {
					$score_item_411 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
			}
			//Producto o servicio.
			$data['score_group_65'] = $score_item_377 + $score_item_378 + $score_item_379 + $score_item_380;
			//Comercial y de mercardo.
			$data['score_group_66'] = $score_item_386 + $score_item_389 + $score_item_392 + $score_item_393 + $score_item_398 + $score_item_399;
			//Financiero.
			$data['score_group_67'] = $score_item_400 + $score_item_401 + $score_item_402;
			//Equipo de trabajo.
			$data['score_group_68'] = $score_item_403 + $score_item_406 + $score_item_407 + $score_item_408 + $score_item_409 + $score_item_410 +
									$score_item_411;
		}
		//Diagnóstico Aceleración.
		elseif ($id_evaluation == 33) {
			foreach ($answers as $answer => $value) {

				//Items de producto o servicio.
				if ($value['codigo_item_evaluacion'] == 412) {
					$score_item_412 = $value['puntaje'] * 0.5; // Peso del 50%.
				} elseif ($value['codigo_item_evaluacion'] == 413) {
					$score_item_413 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 414) {
					$score_item_414 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 415) {
					$score_item_415 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
				//Items de comercial y de mercardo.
				elseif ($value['codigo_item_evaluacion'] == 421) {
					$score_item_421 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 424) {
					$score_item_424 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 427) {
					$score_item_427 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 428) {
					$score_item_428 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 433) {
					$score_item_433 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 434) {
					$score_item_434 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
				//Items de financiero.
				elseif ($value['codigo_item_evaluacion'] == 435) {
					$score_item_435 = $value['puntaje'] * 0.4; //Peso del 40%.
				} elseif ($value['codigo_item_evaluacion'] == 436) {
					$score_item_436	 = $value['puntaje'] * 0.4; //Peso del 40%.
				} elseif ($value['codigo_item_evaluacion'] == 437) {
					$score_item_437 = $value['puntaje'] * 0.2; //Peso del 20%.
				}
				//Items de equipo de trabajo.
				elseif ($value['codigo_item_evaluacion'] == 438) {
					$score_item_438 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 441) {
					$score_item_441 = $value['puntaje'] * 0.10; //Peso del 10%.
				} elseif ($value['codigo_item_evaluacion'] == 442) {
					$score_item_442 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 443) {
					$score_item_443 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 444) {
					$score_item_444 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 445) {
					$score_item_445 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 446) {
					$score_item_446 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
			}
			//Producto o servicio.
			$data['score_group_65'] = $score_item_412 + $score_item_413 + $score_item_414 + $score_item_415;
			//Comercial y de mercardo.
			$data['score_group_66'] = $score_item_421 + $score_item_424 + $score_item_427 + $score_item_428 + $score_item_433 + $score_item_434;
			//Financiero.
			$data['score_group_67'] = $score_item_435 + $score_item_436 + $score_item_437;
			//Equipo de trabajo.
			$data['score_group_68'] = $score_item_438 + $score_item_441 + $score_item_442 + $score_item_443 + $score_item_444 + $score_item_445 +
									$score_item_446;
		}
		//Diagnóstico Consolidación.
		elseif ($id_evaluation == 34) {
			foreach ($answers as $answer => $value) {

				//Items de producto o servicio.
				if ($value['codigo_item_evaluacion'] == 447) {
					$score_item_412 = $value['puntaje'] * 0.5; // Peso del 50%.
				} elseif ($value['codigo_item_evaluacion'] == 448) {
					$score_item_413 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 449) {
					$score_item_414 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 450) {
					$score_item_415 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
				//Items de comercial y de mercardo.
				elseif ($value['codigo_item_evaluacion'] == 456) {
					$score_item_421 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 459) {
					$score_item_424 = $value['puntaje'] * 0.3; //Peso del 30%.
				} elseif ($value['codigo_item_evaluacion'] == 462) {
					$score_item_427 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 463) {
					$score_item_428 = $value['puntaje'] * 0.05; //Peso del 5%.
				} elseif ($value['codigo_item_evaluacion'] == 468) {
					$score_item_433 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 469) {
					$score_item_434 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
				//Items de financiero.
				elseif ($value['codigo_item_evaluacion'] == 470) {
					$score_item_435 = $value['puntaje'] * 0.4; //Peso del 40%.
				} elseif ($value['codigo_item_evaluacion'] == 471) {
					$score_item_436	 = $value['puntaje'] * 0.4; //Peso del 40%.
				} elseif ($value['codigo_item_evaluacion'] == 472) {
					$score_item_437 = $value['puntaje'] * 0.2; //Peso del 20%.
				}
				//Items de equipo de trabajo.
				elseif ($value['codigo_item_evaluacion'] == 473) {
					$score_item_438 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 476) {
					$score_item_441 = $value['puntaje'] * 0.10; //Peso del 10%.
				} elseif ($value['codigo_item_evaluacion'] == 477) {
					$score_item_442 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 478) {
					$score_item_443 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 479) {
					$score_item_444 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 480) {
					$score_item_445 = $value['puntaje'] * 0.15; //Peso del 15%.
				} elseif ($value['codigo_item_evaluacion'] == 481) {
					$score_item_446 = $value['puntaje'] * 0.15; //Peso del 15%.
				}
			}
			//Producto o servicio.
			$data['score_group_65'] = $score_item_412 + $score_item_413 + $score_item_414 + $score_item_415;
			//Comercial y de mercardo.
			$data['score_group_66'] = $score_item_421 + $score_item_424 + $score_item_427 + $score_item_428 + $score_item_433 + $score_item_434;
			//Financiero.
			$data['score_group_67'] = $score_item_435 + $score_item_436 + $score_item_437;
			//Equipo de trabajo.
			$data['score_group_68'] = $score_item_438 + $score_item_441 + $score_item_442 + $score_item_443 + $score_item_444 + $score_item_445 +
									$score_item_446;
		}

		return $data;
	}

}
