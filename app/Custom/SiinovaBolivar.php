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
	Log,
	SendEmail;

use App\AsignacionJurado,
	App\OpcionPreguntaEncuesta,
	App\RegistroConvocatoria,
	App\RegistroFaseUsuario,
	App\ResultadoEvaluacionEmprendimiento,
	App\RespuestaEncuesta,
	App\Usuario,
	App\UsuarioEncuesta;

class SiinovaBolivar
{
	/**
	 * Se definen atributos.
	 * @Annotation atributo $id_institution equivale al codigo_institucion de Siinova Bolivar.
	 * @Annotation el codigo_encuesta_datos (287) hace referencia a la encuesta de datos básicos.
	 * @access public
	 */
	public static $id_institution = 62;
	public static $id_group = [58, 59, 60, 61, 62];
	public static $codigo_evaluacion_datos_basicos = 29; //Código evaluación datos básicos.
    public static $codigo_evaluacion_diagnostico = 30; //Código evaluacion diagnóstico.
    public static $codigo_encuesta_287 = 287; //Encuesta datos básicos 287.
    public static $codigo_encuesta_292 = 292; //Encuesta diagnóstico 292.
    public static $codigo_convocatoria_648 = 648; //Convocatoria datos básicos 648 bolivar.
    public static $codigo_convocatoria_652 = 652; //Convocatoria diagnóstico 652 bolivar.




	/**
     * Envía diagnóstico de evaluación.
	 *
	 * @access public
	 * @static function
	 * @param mixed $register, $data, $user_project, $id_eval_result
     */
    public static function sendDiagnosis(RegistroFaseUsuario $register, $data, $user_project, $id_eval_result)
    {
		//Se remueven algunos datos que no se requieren.
		unset($data['seg_codigo_usuario']);
		unset($data['evaluation']);
		unset($data['url_fase']);
		unset($data['_token']);

		if ( $register->codigo_fase == 367 && $data['codigo_evaluacion_emprendimiento'] == 30)
		{
			$data_pdf = self::buildAnswersPdf($register, $data, $user_project, $id_eval_result);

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
			/* $data = [];
			$data['_inst']     		  = self::$id_institution;
			$data['_to']       		  = $data_user->correo_electronico;
			$data['_to_name']  		  = mb_convert_case($full_name, MB_CASE_TITLE, "UTF-8");
			$data['_subject']  		  = 'REPORTE ' . $name_evaluation;
			$data['_template'] 		  = 'emails.user.diagnosis';
			$data['_fileurl']  		  = $url_pdf;
			$data['_id_eval_result']  = $id_eval_result;
			SendEmail::notification($data); */

			//Envía correo con diagnóstico adjunto .pdf al evaluador.
		/* 	$data = [];
			$data['_inst']     		  = self::$id_institution;
			$data['_to']       		  = Auth::user()->correo_electronico;
			$data['_to_name']  		  = $full_name_evaluator;
			$data['_subject']  		  = 'REPORTE ' . $name_evaluation;
			$data['_template'] 		  = 'emails.user.diagnosis';
			$data['_fileurl']  		  = $url_pdf;
			$data['_id_eval_result']  = $id_eval_result;
			SendEmail::notification($data);
 */
		}
    }
	/**
	 * Obtiene las respuestas que se incluiran en el pdf.
	 *
	 * @access private
	 * @static function
	 * @param mixed $register, $data, $user_project
	 * @return array $data_pdf
	 */
	private static function buildAnswersPdf(RegistroFaseUsuario $register, $data, $user_project, $id_eval_result)
	{
		//Consulta datos del registro a la convocatoria 648 datos básicos mediante codigos encuesta y usuario.
		$register_annoucement_648 = RegistroConvocatoria::getRegisterAnnouncement($user_project->codigo_usuario, self::$codigo_encuesta_287);
		//Consulta respuestas de la encuesta 287 datos básicos, convocatoria 648.
		$answers_survey_287 = self::getAnswerSurvey_287($register_annoucement_648->codigo_usuario_encuesta);
		//Espera durante 0.1 segundos con el fin de no saturar las consultas.
		sleep(0.1);
		//Consulta respuestas de la evaluación 29 diagnóstico bolivar.
		$answers_evaluation_29 = AsignacionJurado::getAnswerEvaluation($register_annoucement_648->codigo_registro_fase_usuario, self::$codigo_evaluacion_datos_basicos);
		sleep(0.1);
		//Consulta datos del registro a la convocatoria 652 datos básicos mediante codigos encuesta y usuario.
		$register_annoucement_652 = RegistroConvocatoria::getRegisterAnnouncement($user_project->codigo_usuario, self::$codigo_encuesta_292);
		//Consulta respuestas de la encuesta 292 datos básicos, convocatoria 648.
		$answers_survey_292 = self::getAnswerSurvey_292($register_annoucement_652->codigo_usuario_encuesta);
		dd($answers_survey_292);



		//Consulta los puntajes de la evaluación 30 diagnóstico bolivar.
		//$answers_evaluation_30 = ResultadoEvaluacionEmprendimiento::getScoring($id_eval_result, self::$id_group);


		//Valida que tipo de scoring genera, sirve para adecuar espacio margin-top.
	/* 	if ($inscription[1][6337] == 13762) {
			$type_scoring = true; //Aplica cuando es producto.
		} else {
			$type_scoring = false; //Aplica cuando es servicio.
		} */
		/* $data_user = self::getUser($user_project->codigo_usuario);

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
		$calculate = self::calculateTotal($answers, $data['codigo_evaluacion_emprendimiento']); */

		//Preparando los datos que contendrá el pdf.
		$data_pdf = [];
	/* 	$data_pdf['_logo']            	  = RegistroSesion::getInstitutionImg();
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
		$data_pdf['_calculate']     	  = $calculate; */

		return $data_pdf;
	} 
    /**
     * Obtiene respuestas de la encuesta datos básicos 287.
	 *
     * @access private
	 * @static function
     * @param int $id_user_survey
     * @return array $basic_data
     */
    private static function getAnswerSurvey_287(int $id_user_survey)
	{

		$answers = RespuestaEncuesta::getAnswers($id_user_survey);

        $basic_data = [];

        foreach ($answers as $key => $value) {
            if ($value['codigo_pregunta_encuesta'] == 6319) {
                $basic_data [6319] = mb_convert_case(trim($value['texto_respuesta_encuesta']), MB_CASE_TITLE, "UTF-8"); //Nombre contacto
            }
            if ($value['codigo_pregunta_encuesta'] == 6320) {
                $basic_data [6320] = mb_convert_case(trim($value['texto_respuesta_encuesta']), MB_CASE_TITLE, "UTF-8"); //Dirección
            }
            if ($value['codigo_pregunta_encuesta'] == 6321) {
                $basic_data [6321] = trim($value['texto_respuesta_encuesta']); //Teléfono
            }
            if ($value['codigo_pregunta_encuesta'] == 6324) {
                $text = self::getText((int) $value['codigo_opcion_encuesta']); //Zodes-Municipio
                $texts = explode("-", $text);
                $basic_data [6324]['municipio'] = mb_convert_case(trim($texts[0]), MB_CASE_TITLE, "UTF-8"); //Municipio
                $basic_data [6324]['departamento'] = mb_convert_case(trim($texts[1]), MB_CASE_TITLE, "UTF-8"); //Departamento
            }
        }
        return $basic_data;
    }
	/**
     * Obtiene respuestas de la encuesta datos básicos 292.
	 *
     * @access private
	 * @static function
     * @param int $id_user_survey
     * @return array $data
     */
	private static function getAnswerSurvey_292(int $id_user_survey)
	{
		$answers = RespuestaEncuesta::getAnswers($id_user_survey);
		dd($answers->toArray());

	
        $data = [];

        foreach ($answers as $key => $value) {

			
			Log::info($value->codigo_pregunta_encuesta);
			
           /*  if ($value['codigo_pregunta_encuesta'] == 6319) {
                $basic_data [6319] = mb_convert_case(trim($value['texto_respuesta_encuesta']), MB_CASE_TITLE, "UTF-8"); //Nombre contacto
            }
            if ($value['codigo_pregunta_encuesta'] == 6320) {
                $basic_data [6320] = mb_convert_case(trim($value['texto_respuesta_encuesta']), MB_CASE_TITLE, "UTF-8"); //Dirección
            }
            if ($value['codigo_pregunta_encuesta'] == 6321) {
                $basic_data [6321] = trim($value['texto_respuesta_encuesta']); //Teléfono
            }
            if ($value['codigo_pregunta_encuesta'] == 6324) {
                $text = self::getText((int) $value['codigo_opcion_encuesta']); //Zodes-Municipio
                $texts = explode("-", $text);
                $basic_data [6324]['municipio'] = mb_convert_case(trim($texts[0]), MB_CASE_TITLE, "UTF-8"); //Municipio
                $basic_data [6324]['departamento'] = mb_convert_case(trim($texts[1]), MB_CASE_TITLE, "UTF-8"); //Departamento
            } */
        }
        return $data;
    }
    /**
     * Obtiene textos de respuesta encuesta datos básicos 287.
	 *
     * @access private
	 * @static function
     * @param int $id_code
     * @return array $text
     */
    private static function getText( int $id_code) {

        $query = OpcionPreguntaEncuesta::query();
        $query->select('texto_opcion_encuesta');
        $query->where('codigo_opcion_encuesta', $id_code);
        $text = $query->first();

        return $text['texto_opcion_encuesta'];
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
