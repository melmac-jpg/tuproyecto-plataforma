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
	App\Ciudad,
	App\Encuesta,
	App\Estado,
	App\ItemOpcionEncuesta,
	App\NivelEducacion,
	App\OpcionPreguntaEncuesta,
	App\PreguntaEncuesta,
	App\RegistroConvocatoria,
	App\RegistroFaseUsuario,
	App\ResultadoEvaluacionEmprendimiento,
	App\RespuestaEncuesta,
	App\SectorInteres,
	App\TipoCampoPregunta,
	App\VerPregEncuesta,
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
			$pdf->loadHTML(view('emails.diagnosis.siinovapdf.layout', $data_pdf));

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
	/* 		$data = [];
			$data['_inst']     		  = self::$id_institution;
			$data['_to']       		  = $data_user->correo_electronico;
			$data['_to_name']  		  = mb_convert_case($full_name, MB_CASE_TITLE, "UTF-8");
			$data['_subject']  		  = 'REPORTE ' . $name_evaluation;
			$data['_template'] 		  = 'emails.user.diagnosis';
			$data['_fileurl']  		  = $url_pdf;
			$data['_id_eval_result']  = $id_eval_result;
			SendEmail::notification($data); */

			//Envía correo con diagnóstico adjunto .pdf al evaluador.
			$data = [];
			$data['_inst']     		  = self::$id_institution;
			$data['_to']       		  = Auth::user()->correo_electronico;
			$data['_to_name']  		  = 'prueba nombre evaluador';
			$data['_subject']  		  = 'REPORTE ' . 'prueba nombre del diagnostico';
			$data['_template'] 		  = 'emails.user.diagnosis';
			$data['_fileurl']  		  = $url_pdf;
			$data['_id_eval_result']  = '123456';
			SendEmail::notification($data);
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
		sleep(0.1);
		$data_answers_announcement = self::getAnswerAnnouncement($register_annoucement_652->codigo_usuario_encuesta);

		//Consulta los puntajes de la evaluación 30 diagnóstico bolivar.
		$answers_evaluation_30 = ResultadoEvaluacionEmprendimiento::getScoring($id_eval_result, self::$id_group);

		//Valida que tipo de scoring genera, sirve para adecuar espacio en pdf (margin-top).
		if ($answers_survey_292[6337] == 13762) {
			$type_scoring = true; //Aplica cuando es producto.
		} else {
			$type_scoring = false; //Aplica cuando es servicio.
		}

		//Preparando los datos que contendrá el pdf.
		$data_pdf = [];
		$data_pdf['title'] = "Diagnóstico De Radar";
		$data_pdf['_type_scoring'] = $type_scoring;
		$data_pdf['_answers_eval'] = $answers_evaluation_30;
		$data_pdf['name_entity'] = $user_project->nombre_usuario;
		$data_pdf['nit'] = $user_project->identificacion_usuario;
		$data_pdf['name_contact'] = $answers_survey_287[6319];
		$data_pdf['address'] = $answers_survey_287[6320];
		$data_pdf['phone'] = $answers_survey_287[6321];
		$data_pdf['municipality'] = $answers_survey_287[6324]['municipio'];
		$data_pdf['province'] = $answers_survey_287[6324]['departamento'];
		$data_pdf['email_contact'] = $user_project->correo_electronico;
		$data_pdf['economic_sector'] = $answers_evaluation_29[266];
		$data_pdf['web_page'] = $user_project->pagina_web_usuario ? $user_project->pagina_web_usuario : 'No';
		$data_pdf['title'] = $data_answers_announcement['title'];
		$data_pdf['survey'] = $data_answers_announcement['survey'];
		$data_pdf['levels'] = $data_answers_announcement['levels'];
		$data_pdf['matriz'] = $data_answers_announcement['matriz'];
		$data_pdf['cities'] = $data_answers_announcement['cities'];
		$data_pdf['sectors'] = $data_answers_announcement['sectors'];
		$data_pdf['userSurvey'] =  $data_answers_announcement['userSurvey'];
		$data_pdf['answers'] =  $data_answers_announcement['answers'];
		$data_pdf['questions'] = $data_answers_announcement['questions'];
		$data_pdf['subquestions'] = $data_answers_announcement['subquestions'];
		$data_pdf['groupings'] = $data_answers_announcement['groupings'];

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
		$answers = $answers->toArray();

		$data_survey = [];

        foreach ($answers as $key => $value) {

			if ($value['codigo_pregunta_encuesta'] == 6336) {
				$data_survey[6336] = $value['texto_respuesta_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6337) {
				$data_survey[6337] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6337) {
				$data_survey[6338] = $value['texto_respuesta_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6339) {
				$data_survey[6339] = $value['texto_respuesta_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6340) {
				$data_survey[6340] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6341) {
				$data_survey[6341] = $value['texto_respuesta_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6342) {
				$data_survey[6342] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6343) {
				$data_survey[6343] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6344) {
				$data_survey[6344] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6345) {
				$data_survey[6345] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6346) {
				$data_survey[6346] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6347) {
				$data_survey[6347] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6348) {
				$data_survey[6348] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6349) {
				$data_survey[6349] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6350) {
				$data_survey[6350] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6351) {
				$data_survey[6351] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6352) {
				$data_survey[6352] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6353) {
				$data_survey[6353] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6353) {
				$data_survey[6353] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6354) {
				$data_survey[6354] = $value['texto_respuesta_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6355) {
				$data_survey[6355] = $value['texto_respuesta_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6356) {
				$data_survey[6356] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6357) {
				$data_survey[6357] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6358) {
				$data_survey[6358] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6359) {
				$data_survey[6359] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6360) {
				$data_survey[6360] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6361) {
				$data_survey[6361] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6362) {
				$data_survey[6362] = $value['texto_respuesta_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6363) {
				$data_survey[6363] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6364) {
				$data_survey[6364] = $value['texto_respuesta_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6365) {
				$data_survey[6365] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6366) {
				$data_survey[6366] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6367) {
				$data_survey[6367] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6368) {
				$data_survey[6368] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6369) {
				$data_survey[6369] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6370) {
				$data_survey[6370] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6371) {
				$data_survey[6371] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6372) {
				$data_survey[6372] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6373) {
				$data_survey[6373] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6374) {
				$data_survey[6374] = $value['texto_respuesta_encuesta'];
			}
			//Pregunta tipo matriz.
			elseif ($value['codigo_pregunta_encuesta'] == 6375) { //Pregunta.

				if ($value['cor_codigo_opcion_encuesta'] == 13839) { //Columna.

					if ($value['codigo_opcion_encuesta'] == 13829) { //Filas.
						$data_survey[6375][13839][13829] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13830) {
						$data_survey[6375][13839][13830] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13831) {
						$data_survey[6375][13839][13831] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13832) {
						$data_survey[6375][13839][13832] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13833) {
						$data_survey[6375][13839][13833] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13834) {
						$data_survey[6375][13839][13834] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13835) {
						$data_survey[6375][13839][13835] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13836) {
						$data_survey[6375][13839][13836] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13837) {
						$data_survey[6375][13839][13837] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13838) {
						$data_survey[6375][13839][13838] =  $data_survey[6375][13839][13829] + $data_survey[6375][13839][13830] +
															$data_survey[6375][13839][13832] + $data_survey[6375][13839][13833] +
															$data_survey[6375][13839][13834] + $data_survey[6375][13839][13835] +
															$data_survey[6375][13839][13836] + $data_survey[6375][13839][13837];
					}
				} elseif ($value['cor_codigo_opcion_encuesta'] == 13840) { //Columna.

					if ($value['codigo_opcion_encuesta'] == 13829) { //Filas.
						$data_survey[6375][13840][13829] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13830) {
						$data_survey[6375][13840][13830] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13831) {
						$data_survey[6375][13840][13831] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13832) {
						$data_survey[6375][13840][13832] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13833) {
						$data_survey[6375][13840][13833] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13834) {
						$data_survey[6375][13840][13834] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13835) {
						$data_survey[6375][13840][13835] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13836) {
						$data_survey[6375][13840][13836] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13837) {
						$data_survey[6375][13840][13837] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13838) {
						$data_survey[6375][13840][13838] =  $data_survey[6375][13840][13829] + $data_survey[6375][13840][13830] +
															$data_survey[6375][13840][13832] + $data_survey[6375][13840][13833] +
															$data_survey[6375][13840][13834] + $data_survey[6375][13840][13835] +
															$data_survey[6375][13840][13836] + $data_survey[6375][13840][13837];
					}
				}
			}
			//Pregunta tipo matriz.
			elseif ($value['codigo_pregunta_encuesta'] == 6376) { //Pregunta.

				if ($value['cor_codigo_opcion_encuesta'] == 13850) { //Columna.

					if ($value['codigo_opcion_encuesta'] == 13841) { //Filas.
						$data_survey[6376][13850][13841] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13842) {
						$data_survey[6376][13850][13842] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13843) {
						$data_survey[6376][13850][13843] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13844) {
						$data_survey[6376][13850][13844] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13845) {
						$data_survey[6376][13850][13845] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13846) {
						$data_survey[6376][13850][13846] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13847) {
						$data_survey[6376][13850][13847] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13848) {
						$data_survey[6376][13850][13848] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13849) {
						$data_survey[6376][13850][13849] = $value['texto_respuesta_encuesta'];
					}
				} elseif ($value['cor_codigo_opcion_encuesta'] == 13851) { //Columna.

					if ($value['codigo_opcion_encuesta'] == 13841) { //Filas.
						$data_survey[6376][13851][13841] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13842) {
						$data_survey[6376][13851][13842] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13843) {
						$data_survey[6376][13851][13843] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13844) {
						$data_survey[6376][13851][13844] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13845) {
						$data_survey[6376][13851][13845] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13846) {
						$data_survey[6376][13851][13846] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13847) {
						$data_survey[6376][13851][13847] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13848) {
						$data_survey[6376][13851][13848] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13849) {
						$data_survey[6376][13851][13849] = $value['texto_respuesta_encuesta'];
					}
				}
			} elseif ($value['codigo_pregunta_encuesta'] == 6377) {
				$data_survey[6377] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6378) {
				$data_survey[6378] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6379) {
				$data_survey[6379] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6380) {
				$data_survey[6380] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6381) {
				$data_survey[6381] = $value['texto_respuesta_encuesta'];
			}

			//Pregunta tipo matriz.
			elseif ($value['codigo_pregunta_encuesta'] == 6382) { //Pregunta.

				if ($value['cor_codigo_opcion_encuesta'] == 13889) { //Columna.

					if ($value['codigo_opcion_encuesta'] == 13886) { //Filas.
						$data_survey[6382][13889][13886] =  $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13887) {
						$data_survey[6382][13889][13887] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13888) {
						$data_survey[6382][13889][13888] = $value['texto_respuesta_encuesta'];
					}

				} elseif ($value['cor_codigo_opcion_encuesta'] == 13890) { //Columna.

					if ($value['codigo_opcion_encuesta'] == 13886) { //Filas.
						$data_survey[6382][13890][13886] =  $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13887) {
						$data_survey[6382][13890][13887] = $value['texto_respuesta_encuesta'];
					} elseif ($value['codigo_opcion_encuesta'] == 13888) {
						$data_survey[6382][13890][13888] = $value['texto_respuesta_encuesta'];
					}
				}
			} elseif ($value['codigo_pregunta_encuesta'] == 6464) {
				$data_survey[6464] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6465) {
				$data_survey[6465] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6466) {
				$data_survey[6466] = $value['codigo_opcion_encuesta'];
			} elseif ($value['codigo_pregunta_encuesta'] == 6467) {
				$data_survey[6467] = $value['texto_respuesta_encuesta'];
			}
        }

        return $data_survey;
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
     * Obtiene respuestas de la postulación convocatoria 652 diagnóstico bolivar.
	 *
     * @access private
     * @param int $id_user_survey
     * @return array $data
     */
    private static function getAnswerAnnouncement($id_user_survey)
	{
        //Consulta si el usuario contestó la encuesta.
        $user_survey = UsuarioEncuesta::find($id_user_survey);
        if(!$user_survey instanceof UsuarioEncuesta){
            Log::critical('Error => No se encuentra codigo_usuario_encuesta');
            die;
        }

        //Consulta si existe la encuesta.
        $survey = Encuesta::find($user_survey->codigo_encuesta);
        if(!$survey instanceof Encuesta){
            abort(404);
        }

        //Respuestas de la encuesta.
        $query = RespuestaEncuesta::query();
        $query->select('respuesta_encuesta.*', 'opcion_encuesta.texto_opcion_encuesta','opcion_encuesta.puntaje_opcion_encuesta', 'opc_x.tipo_campo_opcion', 'opcion_encuesta.tipo_campo_opcion as tipo_campo_opcion_y', 'pregunta_encuesta.codigo_pregunta_encuesta', 'pregunta_encuesta.codigo_pregunta_encuesta', 'tipo_pregunta_encuesta', 'codigo_usuario_encuesta');
        $query->join('core.pregunta_encuesta', 'respuesta_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
        $query->leftjoin('core.opcion_encuesta','respuesta_encuesta.codigo_opcion_encuesta','=','opcion_encuesta.codigo_opcion_encuesta');
        $query->leftjoin('core.opcion_encuesta as opc_x','respuesta_encuesta.cor_codigo_opcion_encuesta','=','opc_x.codigo_opcion_encuesta');
        $query->where('respuesta_encuesta.codigo_usuario_encuesta', $user_survey->codigo_usuario_encuesta);
        $query->where('respuesta_encuesta.codigo_estado', Estado::getState('active'));
        $ar_answers = $query->get();

        //Preparar respuestas de la encuesta.
        $answers = [];
        foreach ($ar_answers as $answer) {
            switch ($answer->tipo_pregunta_encuesta) {
                case PreguntaEncuesta::getType('open'):
                    $answers["{$answer->codigo_usuario_encuesta}_{$answer->codigo_pregunta_encuesta}"] = $answer;
                break;
                case PreguntaEncuesta::getType('single'):
                    $answers["{$answer->codigo_usuario_encuesta}_{$answer->codigo_pregunta_encuesta}"] = $answer;
                break;
                case PreguntaEncuesta::getType('multiple'):
                    $answers["{$answer->codigo_usuario_encuesta}_{$answer->codigo_pregunta_encuesta}"][$answer->codigo_opcion_encuesta] = $answer;
                break;
                case PreguntaEncuesta::getType('upload'):
                    $answers["{$answer->codigo_usuario_encuesta}_{$answer->codigo_pregunta_encuesta}"] = $answer;
                break;
                case PreguntaEncuesta::getType('matriz'):
                    $answers["{$answer->codigo_usuario_encuesta}_{$answer->codigo_pregunta_encuesta}_x{$answer->cor_codigo_opcion_encuesta}_y{$answer->codigo_opcion_encuesta}"] = $answer;

                    if($answer->tipo_campo_opcion == TipoCampoPregunta::getTypeQuestion('select') || $answer->tipo_campo_opcion_y == TipoCampoPregunta::getTypeQuestion('select')) {
                        $item = ItemOpcionEncuesta::select('nombre_item_opcion_encuesta')->where('codigo_item_opcion_encuesta', (int)$answer->texto_respuesta_encuesta)->first();
                        $answer->texto_respuesta_encuesta = $item instanceof ItemOpcionEncuesta ? $item->nombre_item_opcion_encuesta : null;
                        $answers["{$answer->codigo_usuario_encuesta}_{$answer->codigo_pregunta_encuesta}_x{$answer->cor_codigo_opcion_encuesta}_y{$answer->codigo_opcion_encuesta}"] = $answer;
                    }
                break;
            }
        }

        //Preguntas de la encuesta.
        $query = $survey->questions();
        $query->select('pregunta_encuesta.*', 'ver_preg_encuesta.numero_pregunta_version as numero_pregunta_encuesta', 'pregunta.cor_codigo_pregunta_encuesta as pregunta_padre', 'pregunta.codigo_opcion_encuesta', 'ver_preg_encuesta.clase_pregunta_encuesta', 'pregunta.codigo_subpregunta_encuesta', 'pregunta.orden_subpregunta_encuesta');
        $query->join('core.ver_preg_encuesta', 'pregunta_encuesta.codigo_pregunta_encuesta', '=', 'ver_preg_encuesta.codigo_pregunta_encuesta');
        $query->leftJoin('core.subpregunta_encuesta as pregunta', function($join) {
            $join->on('pregunta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta');
            $join->on('pregunta.codigo_version_encuesta', '=', 'ver_preg_encuesta.codigo_version_encuesta');
            $join->where('pregunta.codigo_estado', '=', Estado::getState('active'));
        });

        $query->where('pregunta_encuesta.codigo_estado', Estado::getState('active'));
        $query->where('ver_preg_encuesta.codigo_estado', Estado::getState('active'));
        $query->where('ver_preg_encuesta.codigo_version_encuesta', $user_survey->codigo_version_encuesta);
        $query->orderBy('ver_preg_encuesta.numero_pregunta_version', 'asc');
        $query->orderBy('pregunta.orden_subpregunta_encuesta', 'asc');
        $query->orderBy('pregunta_encuesta.codigo_pregunta_encuesta', 'asc');
        $ar_questions = $query->get();

        $matriz = $questions = $subquestions = [];
        foreach ($ar_questions as $question) {
            if(!in_array($question->tipo_campo_pregunta, [6, 7])) {
                switch ($question->clase_pregunta_encuesta) {
                    case VerPregEncuesta::surveyQuestionClass('question'):
                        if(isset($question->codigo_grupo_pregunta_encuesta) && !empty($question->codigo_grupo_pregunta_encuesta)) {
                            $questions[$question->codigo_grupo_pregunta_encuesta][$question->codigo_pregunta_encuesta] = $question;
                        }else{
                            $questions['detached'][$question->codigo_pregunta_encuesta] = $question;
                        }
                    break;
                    case VerPregEncuesta::surveyQuestionClass('subquestion'):
                        $subquestions["{$question->pregunta_padre}_{$question->codigo_opcion_encuesta}"][$question->codigo_pregunta_encuesta] = $question;
                    break;
                }
                switch ($question->tipo_pregunta_encuesta) {
                    case PreguntaEncuesta::getType('matriz'):
                        // Choices closed questions
                        $matriz["{$question->codigo_pregunta_encuesta}_x"] = OpcionPreguntaEncuesta::select('opcion_encuesta.*')
                            ->join('core.pregunta_encuesta', 'opcion_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta')
                            ->join('core.encuesta', 'pregunta_encuesta.codigo_encuesta', '=', 'encuesta.codigo_encuesta')
                            ->where('encuesta.codigo_encuesta', $question->codigo_encuesta)
                            ->where('pregunta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)
                            ->where('eje_opcion', OpcionPreguntaEncuesta::getAxis('x'))
                            ->where('opcion_encuesta.codigo_estado', Estado::getState('active'))
                            ->orderBy('orden_opcion_encuesta', 'asc')
                            ->orderBy('codigo_opcion_encuesta', 'asc')
                            ->get();
                        $matriz["{$question->codigo_pregunta_encuesta}_y"] = OpcionPreguntaEncuesta::select('opcion_encuesta.*')
                            ->join('core.pregunta_encuesta', 'opcion_encuesta.codigo_pregunta_encuesta', '=', 'pregunta_encuesta.codigo_pregunta_encuesta')
                            ->join('core.encuesta', 'pregunta_encuesta.codigo_encuesta', '=', 'encuesta.codigo_encuesta')
                            ->where('encuesta.codigo_encuesta', $question->codigo_encuesta)
                            ->where('pregunta_encuesta.codigo_pregunta_encuesta', $question->codigo_pregunta_encuesta)
                            ->where('eje_opcion', OpcionPreguntaEncuesta::getAxis('y'))
                            ->where('opcion_encuesta.codigo_estado', Estado::getState('active'))
                            ->orderBy('orden_opcion_encuesta', 'asc')
                            ->orderBy('codigo_opcion_encuesta', 'asc')
                            ->get();
                    break;
                }
            }
        }

        // Grupos.
        $groupings = $survey->groups()->select('codigo_grupo_pregunta_encuesta', 'nombre_grupo_pregunta_encuesta', 'desc_grupo_pregunta_encuesta', 'pagina_grupo_pregunta')->orderBy('pagina_grupo_pregunta', 'asc')->orderBy('codigo_grupo_pregunta_encuesta', 'asc')->get();

        // Preparar ciudades
        $cities = [];
        $citys = Ciudad::select('ciudad.*')->where('ciudad.codigo_estado', Estado::getState('active'))->get();
        foreach ($citys as $city) {
            $cities["{$city->codigo_ciudad}"] = $city;
        }

        // Preparar sectores
        $sectors = SectorInteres::pluck('nombre_sector_interes', 'codigo_sector_interes')->toArray();

        // Preparar Nivel de educación
        $levels = NivelEducacion::pluck('nombre_nivel_educacion', 'codigo_nivel_educacion')->toArray();

        //Prepara datos
        $data = [];
        $data['title'] = "$survey->nombre_encuesta";
        $data['survey'] = $survey;
        $data['levels'] = $levels;
        $data['matriz'] = $matriz;
        $data['cities'] = $cities;
        $data['sectors'] = $sectors;

        $data['userSurvey'] = $user_survey;
        $data['answers'] = $answers;
        $data['questions'] = $questions;
        $data['subquestions'] = $subquestions;
        $data['groupings'] = $groupings;

        //'reports.forms.default' $data
        return $data;
    }
}
