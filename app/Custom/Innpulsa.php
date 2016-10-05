<?php

namespace Custom;

use Illuminate\Support\Collection;

use TuProyecto;

use Auth, Log, DB, URL, SendEmail, Lang;

use App\Usuario, App\Encuesta, App\SectorInteres;

class Innpulsa
{
	public static $challenge = 49;

   	/**
	 * Custom actions send mail challenge.
	 *
	 */
   	public function notificationChallenge($job, $dataUser)
   	{
   		//Data User
   		$user = Usuario::find($dataUser['codigo_usuario']);
   		try
   		{
			// Mail notification
			$data = [];
			$data['_subject'] = Lang::get('innpulsa.mail.subject');
	        $data['_template'] = 'emails.custom.innpulsa.notificationChallenge';
			$data['_url_user_action'] = $user->getProfileUrl();
			$data['_name_user_action'] = $user->nombre_usuario;
			$data['_to'] = $user->correo_electronico;
			$data['_to_name'] = $user->nombre_usuario;
			$data['_inst'] = $dataUser['codigo_institucion'];
			SendEmail::notification($data);

			// Delete Job
			$job->delete();

		}catch(\Exception $e){
			Log::error(sprintf('%s:%s', 'Innpulsa notification', $e->getMessage()));
        }
	}

	/**
	 * Custom data report.
	 *
	 */
	public static function aldeaReport(Collection $answers)
	{
		$report = new \stdClass();
		// Empresa
		$report->ventas_curso = $answers->where('question_id', 1236)->first()->answer;
		$report->ventas_ext_curso = $answers->where('question_id', 1240)->first()->answer;
		$report->ventas_2015 = $answers->where('question_id', 1237)->first()->answer;
		$report->ventas_ext_2015 = $answers->where('question_id', 1241)->first()->answer;
		$report->ventas_2014 = $answers->where('question_id', 1238)->first()->answer;
		$report->ventas_ext_2014 = $answers->where('question_id', 1242)->first()->answer;
		$report->ventas_2013 = $answers->where('question_id', 1239)->first()->answer;
		$report->ventas_ext_2103 = $answers->where('question_id', 1243)->first()->answer;
		$report->descripcion = $answers->where('question_id', 1235)->first()->answer;

		// Bien o Servicio
		$report->ventas_servicio_curso = $answers->where('question_id', 1260)->first()->answer;
		$report->ventas_servicio_2015 = $answers->where('question_id', 1259)->first()->answer;
		$report->ventas_servicio_2014 = $answers->where('question_id', 1258)->first()->answer;

		// $report->sector = SectorInteres::getSectorByActivity($answers->where('question_id', 1234)->first()->answer)->nombre_sector_economico;

		$report->data_admin_management = self::getResultScoreAdminManagement($answers);
		// $data_human_management = Custom\Innpulsa::getResultScoreHumanManagement($answers);
		// $data_financial_management = Custom\Innpulsa::getResultScoreFinancialManagement($answers);
		// $data_commercial_management = Custom\Innpulsa::getResultScoreCommercialManagement($answers);
		// $data_production_management = Custom\Innpulsa::getResultScoreProductionManagement($answers);
		// $data_radar_chart =[
		// 	$data_admin_management->title => $data_admin_management->score,
		// 	$data_human_management->title => $data_human_management->score,
		// 	$data_financial_management->title => $data_financial_management->score,
		// 	$data_commercial_management->title => $data_commercial_management->score,
		// 	$data_production_management->title => $data_production_management->score
		// ];

		// $disminucion_cartera2014 = Custom\Innpulsa::getCashFlow($answers)->disminucion_cartera2014;
		// $disminucion_cartera2015 = Custom\Innpulsa::getCashFlow($answers)->disminucion_cartera2015;

		// $disminucion_inventarios2014 = Custom\Innpulsa::getCashFlow($answers)->disminucion_inventarios2014;
		// $disminucion_inventarios2015 = Custom\Innpulsa::getCashFlow($answers)->disminucion_inventarios2015;

		// $disminucion_otros_activos_corrientes2014 = Custom\Innpulsa::getCashFlow($answers)->disminucion_otros_activos_corrientes2014;
		// $disminucion_otros_activos_corrientes2015 = Custom\Innpulsa::getCashFlow($answers)->disminucion_otros_activos_corrientes2015;

		// $disminucion_proveedores2014 = Custom\Innpulsa::getCashFlow($answers)->disminucion_proveedores2014;
		// $disminucion_proveedores2015 = Custom\Innpulsa::getCashFlow($answers)->disminucion_proveedores2015;

		// $disminucion_otros_pasivos_corrientes2014 = Custom\Innpulsa::getCashFlow($answers)->disminucion_otros_pasivos_corrientes2014;
		// $disminucion_otros_pasivos_corrientes2015 = Custom\Innpulsa::getCashFlow($answers)->disminucion_otros_pasivos_corrientes2015;

		// $inversion_capital_trabajo2014 = Custom\Innpulsa::getCashFlow($answers)->inversion_capital_trabajo2014;
		// $inversion_capital_trabajo2015 = Custom\Innpulsa::getCashFlow($answers)->inversion_capital_trabajo2015;

		// $impuestos2014 = Custom\Innpulsa::getCashFlow($answers)->impuestos2014;
		// $impuestos2015 = Custom\Innpulsa::getCashFlow($answers)->impuestos2015;

		// $efectivo_neto_operacional2014 = Custom\Innpulsa::getCashFlow($answers)->efectivo_neto_operacional2014;
		// $efectivo_neto_operacional2015 = Custom\Innpulsa::getCashFlow($answers)->efectivo_neto_operacional2015;

		// $ventas_activos_fijos_2014 = Custom\Innpulsa::getCashFlow($answers)->ventas_activos_fijos_2014;
		// $ventas_activos_fijos_2015 = Custom\Innpulsa::getCashFlow($answers)->ventas_activos_fijos_2015;

		// $disminuciones_inversiones_permanentes2014 = Custom\Innpulsa::getCashFlow($answers)->disminuciones_inversiones_permanentes2014;
		// $disminuciones_inversiones_permanentes2015 = Custom\Innpulsa::getCashFlow($answers)->disminuciones_inversiones_permanentes2015;

		// $disminuciones_activos_diferidos2014 = Custom\Innpulsa::getCashFlow($answers)->disminuciones_activos_diferidos2014;
		// $disminuciones_activos_diferidos2015 = Custom\Innpulsa::getCashFlow($answers)->disminuciones_activos_diferidos2015;

		// $efectivo_neto_actividdes_inversion2014 = Custom\Innpulsa::getCashFlow($answers)->efectivo_neto_actividdes_inversion2014;
		// $efectivo_neto_actividdes_inversion2015 = Custom\Innpulsa::getCashFlow($answers)->efectivo_neto_actividdes_inversion2015;

		// $flujo_caja_libre2014 = Custom\Innpulsa::getCashFlow($answers)->flujo_caja_libre2014;
		// $flujo_caja_libre2015 = Custom\Innpulsa::getCashFlow($answers)->flujo_caja_libre2015;
		// $gastos_financieros2014 = Custom\Innpulsa::getCashFlow($answers)->gastos_financieros2014;
		// $gastos_financieros2015 = Custom\Innpulsa::getCashFlow($answers)->gastos_financieros2015;
		// $amortizacion_bancos_bonos_cp2014 = Custom\Innpulsa::getCashFlow($answers)->amortizacion_bancos_bonos_cp2014;
		// $amortizacion_bancos_bonos_cp2015 = Custom\Innpulsa::getCashFlow($answers)->amortizacion_bancos_bonos_cp2015;
		// $amortizacion_bancos_bonos_lp2014 = Custom\Innpulsa::getCashFlow($answers)->amortizacion_bancos_bonos_lp2014;
		// $amortizacion_bancos_bonos_lp2015 = Custom\Innpulsa::getCashFlow($answers)->amortizacion_bancos_bonos_lp2015;
		// $efectivo_neto_actividades_financiacion2014 = Custom\Innpulsa::getCashFlow($answers)->efectivo_neto_actividades_financiacion2014;
		// $efectivo_neto_actividades_financiacion2015 = Custom\Innpulsa::getCashFlow($answers)->efectivo_neto_actividades_financiacion2015;
		// $flujo_caja_libre_despues_financiacion2014 = Custom\Innpulsa::getCashFlow($answers)->flujo_caja_libre_despues_financiacion2014;
		// $flujo_caja_libre_despues_financiacion2015 = Custom\Innpulsa::getCashFlow($answers)->flujo_caja_libre_despues_financiacion2015;

		return $report;
	}

    public static function getResultScoreAdminManagement(Collection $answers)
    {

    	$result = new \stdClass();
    	$score_admin_management = $answers->where('question_id', 1261)->first()->score_option+$answers->where('question_id', 1262)->first()->score_option+$answers->where('question_id', 1263)->first()->score_option+$answers->where('question_id', 1264)->first()->score_option;
    	$texto_respuesta = "";
    	if($score_admin_management<8){
    		$texto_respuesta = "<p>Para el crecimiento de una compañía es muy importante definir un norte claro y una meta de hacia donde quiere llevar su empresa, el cual debe ser comunicado e interiorizado por cada uno de los colaboradores de la compañía.</p><p>Estar en contacto con sus clientes permanentemente es primordial, para identificar que les “duele” y como el producto o servicio desarrollado por su empresa ayuda a resolver ese dolor,  preparare un discurso de su propuesta de valor, claro y contundente, que le permita explicarle a sus clientes por qué deben comprarle su producto o servicio y no el de la competencia. Fortalecer esta área de la compañía le permitirá aprovechar de mejor manera las oportunidades y amenazas que constantemente influirán en el desempeño de su compañía.</p>";
    	}
    	else if($score_admin_management<16){
    		$texto_respuesta = "<p>Es importante revisar las metas de crecimiento de mediano plazo de su empresa, teniendo en cuenta  el diferencial, el potencial de mercado, y la retroalimentación que realizan los clientes de su producto o servicio.</p><p>Fortalecer constantemente esta área de la compañía le permitirá aprovechar de mejor manera las oportunidades y amenazas que constantemente influirán en el desempeño de su compañía.</p>";
    	}
    	else{
    		$texto_respuesta = "<p>Su empresa tiene claramente definido el norte y las metas a alcanzar en el mediano plazo, es importante asegurarse que este norte y las metas sean conocidas y acogidas por cada uno de los colaboradores de su empresa, que cada uno de ellos se sienta identificado con la razón de ser de la compañía, y  que este sentido de pertenencia se trasmita a sus clientes y aliados.</p><p>Es primordial seguir fortaleciendo las relaciones con sus clientes, pues ellos son la fuente de potenciales mejoras a sus productos y servicios actuales, y junto con información del entorno ofrecerán insumos para desarrollar nuevos productos o servicios.</p>";
    	}
    	$result->texto_respuesta = $texto_respuesta;
    	$result->score = round($score_admin_management/4);
    	$result->title = "Gestión Administrativa";
    	return $result;
    }
}
