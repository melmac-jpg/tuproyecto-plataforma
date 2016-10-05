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
		$report->sector_interes = SectorInteres::getSectorByActivity($answers->where('question_id', 1234)->first()->answer)->nombre_sector_economico;

		$report->ventas_curso = $answers->where('question_id', 1236)->first()->answer;
		$report->ventas_ext_curso = $answers->where('question_id', 1240)->first()->answer;
		$report->ventas_2015 = $answers->where('question_id', 1237)->first()->answer;
		$report->ventas_ext_2015 = $answers->where('question_id', 1241)->first()->answer;
		$report->ventas_2014 = $answers->where('question_id', 1238)->first()->answer;
		$report->ventas_ext_2014 = $answers->where('question_id', 1242)->first()->answer;
		$report->ventas_2013 = $answers->where('question_id', 1239)->first()->answer;
		$report->ventas_ext_2103 = $answers->where('question_id', 1243)->first()->answer;

		// Bien o Servicio
		$report->descripcion_servicio = $answers->where('question_id', 1235)->first()->answer;
		$report->ventas_servicio_curso = $answers->where('question_id', 1260)->first()->answer;
		$report->ventas_servicio_2015 = $answers->where('question_id', 1259)->first()->answer;
		$report->ventas_servicio_2014 = $answers->where('question_id', 1258)->first()->answer;

		// Diagnostico
		$report->data_admin_management = self::getResultScoreAdminManagement($answers);
		$report->data_human_management = self::getResultScoreHumanManagement($answers);
		$report->data_financial_management = self::getResultScoreFinancialManagement($answers);
		$report->data_commercial_management = self::getResultScoreCommercialManagement($answers);
		$report->data_production_management = self::getResultScoreProductionManagement($answers);

		// $data_radar_chart =[
		// 	$data_admin_management->title => $data_admin_management->score,
		// 	$data_human_management->title => $data_human_management->score,
		// 	$data_financial_management->title => $data_financial_management->score,
		// 	$data_commercial_management->title => $data_commercial_management->score,
		// 	$data_production_management->title => $data_production_management->score
		// ];

		// Financiero
		$report->cash_flow = self::getCashFlow($answers);
		$report->ebita_2014 = $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1934)->first()->answer;
		$report->ebita_2015 = $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1934)->first()->answer;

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
    	return $result;
    }

    public static function getResultScoreHumanManagement(Collection $answers)
    {
    	$result = new \stdClass();
    	$score_human_management = $answers->where('question_id', 1265)->first()->score_option+$answers->where('question_id', 1266)->first()->score_option+$answers->where('question_id', 1267)->first()->score_option+$answers->where('question_id', 1268)->first()->score_option;
    	$texto_respuesta = "";
    	if($score_human_management<8){
    		$texto_respuesta = "<p>La empresa cuenta con oportunidades de crecer y ser mas competitiva en el mercado si empieza a innovar en su interior, estas innovaciones puede ser enfocadas en productos/servicios, procesos o modelo de negocio. Es importante que, en primera medida, la compañía establezca mecanismos para que los colaboradores planteen sus ideas; y procesos para evaluar, seleccionar y ejecutar las ideas con mayor potencial, y de esta manera comenzar a crear una cultura innovadora dentro la compañía.</p><p>Para esto es primordial ejecutar acciones encaminadas a fortalecer el desarrollo del capital humano de la empresa, en pro de un mayor sentido de pertenencia, una mayor motivación y un clima laboral optimo para el libre desarrollo profesional.</p>";
    	}
    	else if($score_human_management<16){
    		$texto_respuesta = "La empresa cuenta con oportunidades de crecer y ser mas competitiva en el mercado si fortalece la innovación en su interior, estas innovaciones puede ser enfocadas en productos, procesos o modelo de negocio. Es importante acelerar las acciones que están implementando para fortalecer el desarrollo del capital humano de la empresa, y hacer de las innovaciones una realidad en la compañía.";
    	}
    	else{
    		$texto_respuesta = "La empresa ya implementa innovaciones al interior de la compañía, es recomendable que fortalezcan su articulación con el ecosistema de innovación y emprendimiento, y se apalanquen en instrumentos de fomento a la Ciencia, tecnología e innovación, lo cual les permitirá acelerar este proceso innovador y mantenerse a la vanguardia en su industria.";
    	}
    	$result->texto_respuesta = $texto_respuesta;
    	$result->score = round($score_human_management/4);
    	return $result;
    }

    public static function getResultScoreFinancialManagement(Collection $answers)
    {
    	$result = new \stdClass();
    	$score_financial_management = $answers->where('question_id', 1269)->first()->score_option+$answers->where('question_id', 1270)->first()->score_option+$answers->where('question_id', 1271)->first()->score_option+$answers->where('question_id', 1272)->first()->score_option;
    	$texto_respuesta = "";
    	if($score_financial_management<8){
    		$texto_respuesta = "<p>Es primordial que siempre la compañía maneje cuentas separadas de las cuentas personales de sus dueños, pues esto le permite conocer,  analizar y tomar los correctivos necesarios para tener una buena salud financiera de la empresa.</p><p>Es importante implementar un mecanismo financiero en su empresa que le permita identificar de manera clara cuáles son sus ingresos, costos  y gastos,  para establecer si su negocio es rentable o no, es decir, saber si está perdiendo o ganando dinero.</p><p>Es recomendable construir estados financieros como balance, estado de resultados y flujo de caja, los cuales le permitirán organizar la información financiera de su empresa de manera periódica para tomar decisiones estratégicas e inteligentes que lo lleven al crecimiento económico de su empresa.</p>";
    	}
    	else if($score_financial_management<16){
    		$texto_respuesta = "<p>La organización de la información financiera en una empresa es un factor determinante para el funcionamiento de la misma, llevar un control diario de los costos, gastos, ingresos  es imprescindible para estar al tanto de todas las transacciones y poder solventar de forma rápida los problemas de liquidez que puedan darse durante la operación de la empresa.</p><p>Es recomendable implementar al interior de su empresa procedimientos, normas o políticas para el manejo de las diferentes transacciones como: compras, ventas, entradas y salidas de caja, pagos, etc.; esto le permitirá mantener unificada la información.</p>";
    	}
    	else{
    		$texto_respuesta = "Su empresa cuenta con una organización financiera que le permite estar al tanto de las transacciones realizadas por su empresa, se recomienda hacer una revisión y comparación periódica de estos y utilizar y analizar  indicadores  que le permitan determinar el estado de su empresa en términos de crecimiento,  liquidez, eficiencia, desempeño, productividad, entre otros. Se recomienda hacer una revisión periódica de los indicadores financieros para medir la efectividad de sus acciones en el mercado y de su negocio en el tiempo.";
    	}
    	$result->texto_respuesta = $texto_respuesta;
    	$result->score = round($score_financial_management/4);
    	return $result;
    }

    public static function getResultScoreCommercialManagement(Collection $answers)
    {
    	$result = new \stdClass();
    	$score_comercial_management = $answers->where('question_id', 1273)->first()->score_option+$answers->where('question_id', 1274)->first()->score_option+$answers->where('question_id', 1275)->first()->score_option+$answers->where('question_id', 1276)->first()->score_option;
    	$texto_respuesta = "";
    	if($score_comercial_management<8){
    		$texto_respuesta = "<p>Su empresa debe concentrar esfuerzos en definir e identificar con claridad a su cliente, sus necesidades, sus gustos y sus patrones de comportamiento, de manera que pueda garantizar que su oferta de productos y/o servicios es adecuada para su cliente objetivo. Una vez usted conoce a su cliente, es importante diseñar estrategias adecuadas para encontrar los canales para poder llegar a él y de ésta manera aumentar la probabilidad de incrementar  sus ventas.</p><p>Es importante  estar en constante contacto con su cliente validando que sus productos y/o servicios sean adecuados para él, pues es por éste que su compañía se mantiene en el mercado.</p>";
    	}
    	else if($score_comercial_management<16){
    		$texto_respuesta = "La empresa debe fortalecer su estrategia  para llegar a sus clientes, utilizando los canales óptimos y manteniendo un diferencial claro de sus productos y/o servicios frente a los de su competencia. Es importante  estar en constante contacto con su cliente validando que sus productos y/o servicios sean adecuados para él, pues es por éste que su compañía se mantiene en el mercado.";
    	}
    	else{
    		$texto_respuesta = "Su empresa se encuentra en un nivel óptimo en el  área de mercadeo y ventas dado que tiene plenamente identificado a su cliente objetivo y su diferencial vs la competencia. No obstante, es importante que la empresa alimente el deseo de ser la número uno en el mercado que atiende, para lo cual se le recomienda que desarrolle plan de expansión de mercado, en dónde contemple nuevos nichos de mercado, posibilidades de internacionalización y su potencial de desarrollar nuevos productos y/o servicios.";
    	}
    	$result->texto_respuesta = $texto_respuesta;
    	$result->score = round($score_comercial_management/4);
    	return $result;
    }

    public static function getResultScoreProductionManagement(Collection $answers)
    {
    	$result = new \stdClass();
    	$score_production_management = $answers->where('question_id', 1277)->first()->score_option+$answers->where('question_id', 1278)->first()->score_option+$answers->where('question_id', 1279)->first()->score_option+$answers->where('question_id', 1280)->first()->score_option;
    	$texto_respuesta = "";
    	if($score_production_management<8){
    		$texto_respuesta = "<p>La empresa debe conocer en detalle cómo calcular los precios de venta de sus productos y servicios, partiendo del calculo de los costos y gastos de producción como pueden ser las materias primas, mano de obra, infraestructura, entre otros; y la rentabilidad que esperan obtener, sin dejar de lado que esta información debe ser contrastada con los precios de mercado y de la competencia.</p><p>El ciclo productivo y la capacidad instalada de la compañía debe ser estimada adecuadamente por la empresa, pues esta información es útil para gestionar mejoras que le permitan capturar eficiencias de producción que redunden en una mayor productividad.</p>";
    	}
    	else if($score_production_management<16){
    		$texto_respuesta = "La empresa debe identificar oportunidades de mejora dentro de su proceso productivo que le permitan  ser más eficiente y alcanzar las metas futuras de la compañia,  partiendo del conocimiento de los precios de venta de sus productos y servicios, así como del cumplimiento de la normatividad vigente.";
    	}
    	else{
    		$texto_respuesta = "<p>Su empresa se encuentra en un nivel óptimo en el área de producción, puesto que tiene plenamente definido un proceso de calculo de precio de venta de sus productos y servicios, determinada su capacidad instalada, y cumple con la normatividad vigente.</p><p>Es importante, gestionar una comunicación eficiente entre las áreas de mercadeo y la de producción para incorporar mejora a sus procesos de cara a la satisfacción de los clientes.</p>";
    	}
    	$result->texto_respuesta = $texto_respuesta;
    	$result->score = round($score_production_management/4);
    	return $result;
    }

    public static function getCashFlow(Collection $answers)
    {
        $cash_flow = new \stdClass();

        $disminucion_cartera2014 = $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1813)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1813)->first()->answer;
        $disminucion_cartera2015 = $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1813)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1813)->first()->answer;

        $disminucion_inventarios2014 = $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1814)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1814)->first()->answer;
        $disminucion_inventarios2015 = $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1814)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1814)->first()->answer;

        $disminucion_otros_activos_corrientes2014 = $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1815)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1815)->first()->answer;
        $disminucion_otros_activos_corrientes2015 = $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1815)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1815)->first()->answer;

        $disminucion_proveedores2014 = $answers->where('question_id', 1391)->where('option_code_x', 1833)->where('option_code_y', 1828)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1828)->first()->answer;
        $disminucion_proveedores2015 = $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1828)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1835)->where('option_code_y', 1828)->first()->answer;

        $disminucion_otros_pasivos_corrientes2014 = $answers->where('question_id', 1391)->where('option_code_x', 1833)->where('option_code_y', 1830)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1830)->first()->answer;
        $disminucion_otros_pasivos_corrientes2015 = $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1830)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1835)->where('option_code_y', 1830)->first()->answer;

        $inversion_capital_trabajo2014 = $disminucion_cartera2014 + $disminucion_inventarios2014 + $disminucion_otros_activos_corrientes2014 + $disminucion_proveedores2014 + $disminucion_otros_pasivos_corrientes2014;
        $inversion_capital_trabajo2015 = $disminucion_cartera2015 + $disminucion_inventarios2015 + $disminucion_otros_activos_corrientes2015 + $disminucion_proveedores2015 + $disminucion_otros_pasivos_corrientes2015;

        $impuestos2014 = $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1829)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1833)->where('option_code_y', 1829)->first()->answer - $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1855)->first()->answer;
        $impuestos2015 = $answers->where('question_id', 1391)->where('option_code_x', 1835)->where('option_code_y', 1829)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1829)->first()->answer - $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1855)->first()->answer;

        $efectivo_neto_operacional2014 = $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1934)->first()->answer + $inversion_capital_trabajo2014 + $impuestos2014;
        $efectivo_neto_operacional2015 = $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1934)->first()->answer + $inversion_capital_trabajo2015 + $impuestos2015;

        $ventas_activos_fijos_2014 = $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1820)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1820)->first()->answer;
        $ventas_activos_fijos_2015 = $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1820)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1820)->first()->answer;

        $disminuciones_inversiones_permanentes2014 = $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1819)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1819)->first()->answer;
        $disminuciones_inversiones_permanentes2015 = $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1819)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1819)->first()->answer;

        $disminuciones_activos_diferidos2014 = $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1817)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1817)->first()->answer;
        $disminuciones_activos_diferidos2015 = $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1817)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1817)->first()->answer;

        $efectivo_neto_actividdes_inversion2014 = $ventas_activos_fijos_2014+$disminuciones_inversiones_permanentes2014+$disminuciones_activos_diferidos2014;
        $efectivo_neto_actividdes_inversion2015 = $ventas_activos_fijos_2015+$disminuciones_inversiones_permanentes2015+$disminuciones_activos_diferidos2015;

        $flujo_caja_libre2014 = $efectivo_neto_operacional2014 + $efectivo_neto_actividdes_inversion2014;
        $flujo_caja_libre2015 = $efectivo_neto_operacional2015 + $efectivo_neto_actividdes_inversion2015;

        $gastos_financieros2014 = $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1849)->first()->answer * -1;
        $gastos_financieros2015 = $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1849)->first()->answer * -1;

        $amortizacion_bancos_bonos_cp2014 = $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1827)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1833)->where('option_code_y', 1827)->first()->answer;
        $amortizacion_bancos_bonos_cp2015 = $answers->where('question_id', 1391)->where('option_code_x', 1835)->where('option_code_y', 1827)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1827)->first()->answer;

        $amortizacion_bancos_bonos_lp2014 = $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1831)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1833)->where('option_code_y', 1831)->first()->answer;
        $amortizacion_bancos_bonos_lp2015 = $answers->where('question_id', 1391)->where('option_code_x', 1835)->where('option_code_y', 1831)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1831)->first()->answer;

        $efectivo_neto_actividades_financiacion2014 = $gastos_financieros2014 + $amortizacion_bancos_bonos_cp2014 + $amortizacion_bancos_bonos_lp2014;
        $efectivo_neto_actividades_financiacion2015 = $gastos_financieros2015 + $amortizacion_bancos_bonos_cp2015 + $amortizacion_bancos_bonos_lp2015;

        $flujo_caja_libre_despues_financiacion2014 = $flujo_caja_libre2014 + $efectivo_neto_actividades_financiacion2014;
        $flujo_caja_libre_despues_financiacion2015 = $flujo_caja_libre2015 + $efectivo_neto_actividades_financiacion2015;

        $cash_flow->disminucion_cartera2014 = $disminucion_cartera2014;
        $cash_flow->disminucion_cartera2015 = $disminucion_cartera2015;
        $cash_flow->disminucion_inventarios2014 = $disminucion_inventarios2014;
        $cash_flow->disminucion_inventarios2015 = $disminucion_inventarios2015;
        $cash_flow->disminucion_otros_activos_corrientes2014 = $disminucion_otros_activos_corrientes2014;
        $cash_flow->disminucion_otros_activos_corrientes2015 = $disminucion_otros_activos_corrientes2015;
        $cash_flow->disminucion_proveedores2014 = $disminucion_proveedores2014;
        $cash_flow->disminucion_proveedores2015 = $disminucion_proveedores2015;
        $cash_flow->disminucion_otros_pasivos_corrientes2014 = $disminucion_otros_pasivos_corrientes2014;
        $cash_flow->disminucion_otros_pasivos_corrientes2015 = $disminucion_otros_pasivos_corrientes2015;
        $cash_flow->inversion_capital_trabajo2014 = $inversion_capital_trabajo2014;
        $cash_flow->inversion_capital_trabajo2015 = $inversion_capital_trabajo2015;
        $cash_flow->impuestos2014 = $impuestos2014;
        $cash_flow->impuestos2015 = $impuestos2015;
        $cash_flow->efectivo_neto_operacional2014 = $efectivo_neto_operacional2014;
        $cash_flow->efectivo_neto_operacional2015 = $efectivo_neto_operacional2015;
        $cash_flow->ventas_activos_fijos_2014 = $ventas_activos_fijos_2014;
        $cash_flow->ventas_activos_fijos_2015 = $ventas_activos_fijos_2015;
        $cash_flow->disminuciones_inversiones_permanentes2014 = $disminuciones_inversiones_permanentes2014;
        $cash_flow->disminuciones_inversiones_permanentes2015 = $disminuciones_inversiones_permanentes2015;
        $cash_flow->disminuciones_activos_diferidos2014 = $disminuciones_activos_diferidos2014;
        $cash_flow->disminuciones_activos_diferidos2015 = $disminuciones_activos_diferidos2015;
        $cash_flow->efectivo_neto_actividdes_inversion2014 = $efectivo_neto_actividdes_inversion2014;
        $cash_flow->efectivo_neto_actividdes_inversion2015 = $efectivo_neto_actividdes_inversion2015;
        $cash_flow->flujo_caja_libre2014 = $flujo_caja_libre2014;
        $cash_flow->flujo_caja_libre2015 = $flujo_caja_libre2015;
        $cash_flow->gastos_financieros2014 = $gastos_financieros2014;
        $cash_flow->gastos_financieros2015 = $gastos_financieros2015;
        $cash_flow->amortizacion_bancos_bonos_cp2014 = $amortizacion_bancos_bonos_cp2014;
        $cash_flow->amortizacion_bancos_bonos_cp2015 = $amortizacion_bancos_bonos_cp2015;
        $cash_flow->amortizacion_bancos_bonos_lp2014 = $amortizacion_bancos_bonos_lp2014;
        $cash_flow->amortizacion_bancos_bonos_lp2015 = $amortizacion_bancos_bonos_lp2015;
        $cash_flow->efectivo_neto_actividades_financiacion2014 = $efectivo_neto_actividades_financiacion2014;
        $cash_flow->efectivo_neto_actividades_financiacion2015 = $efectivo_neto_actividades_financiacion2015;
        $cash_flow->flujo_caja_libre_despues_financiacion2014 = $flujo_caja_libre_despues_financiacion2014;
        $cash_flow->flujo_caja_libre_despues_financiacion2015 = $flujo_caja_libre_despues_financiacion2015;

        $ingresos_financieros2014 = $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1848)->first()->answer;
        $ingresos_financieros2015 = $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1848)->first()->answer;

        $otros_neto_no_operacional2014 = $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1850)->first()->answer;
        $otros_neto_no_operacional2015 = $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1850)->first()->answer;

        $aumento_disminucion_otros_activos2014 = ($answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1816)->first()->answer + $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1818)->first()->answer) - ($answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1816)->first()->answer + $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1818)->first()->answer);
        $aumento_disminucion_otros_activos2015 = ($answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1816)->first()->answer + $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1818)->first()->answer) - ($answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1816)->first()->answer + $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1818)->first()->answer);

        $aumento_disminucion_otros_pasivos2014 = $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1832)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1833)->where('option_code_y', 1832)->first()->answer;
        $aumento_disminucion_otros_pasivos2015 = $answers->where('question_id', 1391)->where('option_code_x', 1835)->where('option_code_y', 1832)->first()->answer - $answers->where('question_id', 1391)->where('option_code_x', 1834)->where('option_code_y', 1832)->first()->answer;

        $capital_social2014 = $answers->where('question_id', 1392)->where('option_code_x', 1840)->where('option_code_y', 1836)->first()->answer - $answers->where('question_id', 1392)->where('option_code_x', 1839)->where('option_code_y', 1836)->first()->answer;
        $capital_social2015 = $answers->where('question_id', 1392)->where('option_code_x', 1841)->where('option_code_y', 1836)->first()->answer - $answers->where('question_id', 1392)->where('option_code_x', 1840)->where('option_code_y', 1836)->first()->answer;

        $aumento_disminucion_patrimonio_accionistas2014 = $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1846)->first()->answer + $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1847)->first()->answer + $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1819)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1819)->first()->answer + $disminuciones_inversiones_permanentes2014 + $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1919)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1919)->first()->answer + $ventas_activos_fijos_2014 + $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1823)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1823)->first()->answer + $answers->where('question_id', 1392)->where('option_code_x', 1839)->where('option_code_y', 1928)->first()->answer - $answers->where('question_id', 1392)->where('option_code_x', 1840)->where('option_code_y', 1928)->first()->answer + $capital_social2014 + $answers->where('question_id', 1393)->where('option_code_x', 1857)->where('option_code_y', 1937)->first()->answer;

        $aumento_disminucion_patrimonio_accionistas2015 = $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1846)->first()->answer + $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1847)->first()->answer + $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1819)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1819)->first()->answer + $disminuciones_inversiones_permanentes2015 + $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1919)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1919)->first()->answer + $ventas_activos_fijos_2015 + $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1823)->first()->answer - $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1823)->first()->answer + $answers->where('question_id', 1392)->where('option_code_x', 1840)->where('option_code_y', 1928)->first()->answer - $answers->where('question_id', 1392)->where('option_code_x', 1841)->where('option_code_y', 1928)->first()->answer + $capital_social2015 + $answers->where('question_id', 1393)->where('option_code_x', 1858)->where('option_code_y', 1937)->first()->answer;

        $efectivo_neto_otros2014 = $ingresos_financieros2014 + $otros_neto_no_operacional2014 + $aumento_disminucion_otros_activos2014 + $aumento_disminucion_otros_pasivos2014 + $capital_social2014 + $aumento_disminucion_patrimonio_accionistas2014;
        $efectivo_neto_otros2015 = $ingresos_financieros2015 + $otros_neto_no_operacional2015 + $aumento_disminucion_otros_activos2015 + $aumento_disminucion_otros_pasivos2015 + $capital_social2015 + $aumento_disminucion_patrimonio_accionistas2015;

        $flujo_caja_neto_2014 = $flujo_caja_libre_despues_financiacion2014 + $efectivo_neto_otros2014;
        $flujo_caja_neto_2015 = $flujo_caja_libre_despues_financiacion2015 + $efectivo_neto_otros2015;

        $saldo_inicial_disponible_inv_termporales2014 = $answers->where('question_id', 1390)->where('option_code_x', 1824)->where('option_code_y', 1812)->first()->answer;
        $saldo_inicial_disponible_inv_termporales2015 = $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1812)->first()->answer;
        $saldo_final_disponible_inv_termporales2014 = $answers->where('question_id', 1390)->where('option_code_x', 1825)->where('option_code_y', 1812)->first()->answer;
        $saldo_final_disponible_inv_termporales2015 = $answers->where('question_id', 1390)->where('option_code_x', 1826)->where('option_code_y', 1812)->first()->answer;

        $aumento_disminucion_disponibles_2014 = $saldo_inicial_disponible_inv_termporales2014 + $saldo_final_disponible_inv_termporales2014;
        $aumento_disminucion_disponibles_2015 = $saldo_inicial_disponible_inv_termporales2015 + $saldo_final_disponible_inv_termporales2015;

        $cash_flow->ingresos_financieros2014 = $ingresos_financieros2014;
        $cash_flow->ingresos_financieros2015 = $ingresos_financieros2015;

        $cash_flow->otros_neto_no_operacional2014 = $otros_neto_no_operacional2014;
        $cash_flow->otros_neto_no_operacional2015 = $otros_neto_no_operacional2015;

        $cash_flow->aumento_disminucion_otros_activos2014 = $aumento_disminucion_otros_activos2014;
        $cash_flow->aumento_disminucion_otros_activos2015 = $aumento_disminucion_otros_activos2015;

        $cash_flow->aumento_disminucion_otros_pasivos2014 = $aumento_disminucion_otros_pasivos2014;
        $cash_flow->aumento_disminucion_otros_pasivos2015 = $aumento_disminucion_otros_pasivos2015;

        $cash_flow->capital_social2014 = $capital_social2014;
        $cash_flow->capital_social2015 = $capital_social2015;

        $cash_flow->aumento_disminucion_patrimonio_accionistas2014 = $aumento_disminucion_patrimonio_accionistas2014;
        $cash_flow->aumento_disminucion_patrimonio_accionistas2015 = $aumento_disminucion_patrimonio_accionistas2015;

        $cash_flow->efectivo_neto_otros2014 = $efectivo_neto_otros2014;
        $cash_flow->efectivo_neto_otros2015 = $efectivo_neto_otros2015;

        $cash_flow->flujo_caja_neto_2014 = $flujo_caja_neto_2014;
        $cash_flow->flujo_caja_neto_2015 = $flujo_caja_neto_2015;

        $cash_flow->saldo_inicial_disponible_inv_termporales2014 = $saldo_inicial_disponible_inv_termporales2014;
        $cash_flow->saldo_inicial_disponible_inv_termporales2015 = $saldo_inicial_disponible_inv_termporales2015;

        $cash_flow->saldo_final_disponible_inv_termporales2014 = $saldo_final_disponible_inv_termporales2014;
        $cash_flow->saldo_final_disponible_inv_termporales2015 = $saldo_final_disponible_inv_termporales2015;

        $cash_flow->aumento_disminucion_disponibles_2014 = $aumento_disminucion_disponibles_2014;
        $cash_flow->aumento_disminucion_disponibles_2015 = $aumento_disminucion_disponibles_2015;

        return $cash_flow;
    }
}
