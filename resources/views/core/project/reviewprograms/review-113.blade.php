<script type="text/template" id="project-program-review-113-tpl">
	<div class="panel-review-program-project panel-content radius">
		<div class="submenu-tabs-review-program no-shadow no-border clearfix">
			<ul class="project-program-submenu-review tabs-sub-nav" data-tab data-tab-init="is_hover:false">
				<li class="tab-title active">
					<a href="#program-preview-general" title="General" aria-controls="program-preview-general">General</a>
				</li>
				<li class="tab-title">
					<a href="#program-preview-diagnostic" title="Diagnóstico" aria-controls="program-preview-diagnostic">Diagnóstico</a>
				</li>
				<li class="tab-title">
					<a href="#program-preview-results" title="Resultados" aria-controls="program-preview-results">Resultados</a>
				</li>
				<li class="tab-title">
					<a href="#program-preview-financial" title="Análisis financiero" aria-controls="program-preview-financial">Análisis financiero</a>
				</li>
			</ul>
		</div>

		<div class="tabs-content">

			<div id="program-preview-general" class="content active">
				<!-- Informacion de la empresa -->
				<div class="inner-section-program-review">
					<h6 class="inst-color-secondary bold-header">Información de la empresa</h6>
					<ul class="list-detail-program-review no-bullet">
						<li>
							<label class="label single bold-text dark-text">Sector:</label>
							<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.sector_interes %></p>
						</li>
						<% if(!_.isUndefined(identificacion_usuario) && !_.isNull(identificacion_usuario)) { %>
							<li>
								<label class="label single bold-text dark-text">NIT:</label>
								<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- identificacion_usuario %></p>
							</li>
						<% } %>
					</ul>
				</div>

				<table class="table-content responsive-table layout-fixed bordered">
					<thead>
						<tr>
							<th class="medium-text-left dark-text">Año</th>
							<th class="medium-text-right dark-text">Valor ventas COP</th>
							<th class="medium-text-right dark-text">Valor ventas al exterior USD</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td class="medium-text-left">Actual</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ventas_curso)) %></td>
							<td class="medium-text-right"><%- window.dolarCurrency(parseFloat(report.ventas_ext_curso)) %></td>
						</tr>
						<tr>
							<td class="medium-text-left">2015</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ventas_2015)) %></td>
							<td class="medium-text-right"><%- window.dolarCurrency(parseFloat(report.ventas_ext_2015)) %></td>
						</tr>
						<tr>
							<td class="medium-text-left">2014</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ventas_2014)) %></td>
							<td class="medium-text-right"><%- window.dolarCurrency(parseFloat(report.ventas_ext_2014)) %></td>
						</tr>
						<tr>
							<td class="medium-text-left">2013</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ventas_2013)) %></td>
							<td class="medium-text-right"><%- window.dolarCurrency(parseFloat(report.ventas_ext_2103)) %></td>
						</tr>
					</tbody>
				</table>

				<div class="inner-section-program-review">
					<!-- Informacion bien o servicio -->
					<h6 class="inst-color-secondary bold-header">Información del nuevo producto (bien o servicio) o modelo de negocio</h6>

					<label class="label single bold-text dark-text">Describe en una frase a qué se dedica tu empresa</label>
					<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.descripcion_servicio %></p>

				</div>

				<table class="table-content responsive-table layout-fixed bordered">
					<thead>
						<tr>
							<th class="medium-text-left dark-text">Año</th>
							<th class="medium-text-right dark-text">Valor total COP</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td class="medium-text-left">Actual</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ventas_servicio_curso)) %></td>
						</tr>
						<tr>
							<td class="medium-text-left">2015</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ventas_servicio_2015)) %></td>
						</tr>
						<tr>
							<td class="medium-text-left">2014</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ventas_servicio_2014)) %></td>
						</tr>
					</tbody>
				</table>
			</div>

			<div id="program-preview-diagnostic" class="content">
				<div class="inner-panel-program-review">
					<h6 class="inst-color-secondary bold-header">Gestión administrativa</h6>
					<div class="text-sm lighter-text gray-dark-text"><%= report.data_admin_management.texto_respuesta %></div>
					<br />

					<h6 class="inst-color-secondary bold-header">Gestión humana y cultura de la innovación</h6>
					<div class="text-sm lighter-text gray-dark-text"><%= report.data_human_management.texto_respuesta %></div>
					<br />

					<h6 class="inst-color-secondary bold-header">Gestión financiera</h6>
					<div class="text-sm lighter-text gray-dark-text"><%= report.data_financial_management.texto_respuesta %></div>
					<br />

					<h6 class="inst-color-secondary bold-header">Gestión comercial</h6>
					<div class="text-sm lighter-text gray-dark-text"><%= report.data_commercial_management.texto_respuesta %></div>
					<br />

					<h6 class="inst-color-secondary bold-header">Gestión de la producción</h6>
					<div class="text-sm lighter-text gray-dark-text"><%= report.data_production_management.texto_respuesta %></div>
					<br />
				</div>
			</div>

			<div id="program-preview-results" class="content">
				<div class="inner-panel-program-review">
					<h6 class="inst-color-secondary bold-text">Resultado por área de la empresa</h6>
					<canvas id="chart-area-result-program" width="940" height="450"></canvas>
				</div>
			</div>

			<div id="program-preview-financial" class="content">
				<div class="inner-section-program-review">
					<!-- Flujo de caja -->
					<h6 class="inst-color-secondary bold-header">Flujo de caja</h6>
					<p class="text-sm lighter-text gray-dark-text clean-bottom">¿Qué es el flujo de caja? Son los flujos de entrada y de salida de efectivo en un periodo dado. En un indicador muy importante en la determinación de la liquidez de la empresa. Los flujos de caja sirven para determinar problemas de liquidez e la empresa y viabilidad de proyectos de inversión.</p>
				</div>

				<table class="table-content responsive-table bordered">
					<thead>
						<tr>
							<th class="dark-text">Concepto</th>
							<th class="medium-text-right dark-text">Diciembre 2014</th>
							<th class="medium-text-right dark-text">Diciembre 2015</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td colspan="3"><strong>FLUJO DE EFECTIVO GENERADO POR LA OPERACIÓN</strong></td>
						</tr>
						<tr>
							<td>EBITDA</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ebita_2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.ebita_2015)) %></td>
						</tr>
						<tr>
							<td>(Aumento) / Disminución Cartera</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_cartera2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_cartera2015)) %></td>
						</tr>
						<tr>
							<td>(Aumento)/ Disminución Inventarios</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_inventarios2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_inventarios2015)) %></td>
						</tr>
						<tr>
							<td>(Aumento)/ Disminución Otros Activos Corrientes</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_otros_activos_corrientes2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_otros_activos_corrientes2015)) %></td>
						</tr>
						<tr>
							<td>Aumento / (Disminución) Proveedores </td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_proveedores2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_proveedores2015)) %></td>
						</tr>
						<tr>
							<td>Aumento / (Disminución) Otros Pasivos Corrientes</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_otros_pasivos_corrientes2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminucion_otros_pasivos_corrientes2015)) %></td>
						</tr>
						<tr>
							<td>= INVERSION EN CAPITAL DE TRABAJO</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.inversion_capital_trabajo2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.inversion_capital_trabajo2015)) %></td>
						</tr>
						<tr>
							<td>(-) Impuestos</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.impuestos2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.impuestos2015)) %></td>
						</tr>
						<tr>
							<td>= EFECTIVO NETO OPERACIONAL (1)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.efectivo_neto_operacional2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.efectivo_neto_operacional2015)) %></td>
						</tr>
						<tr>
							<td colspan="3"><strong>FLUJO DE EFECTIVO EN ACTIVIDADES DE INVERSION</strong></td>
						</tr>
						<tr>
							<td>(Mantenimiento y Expansión) / Venta de Activos Fijos</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.ventas_activos_fijos_2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.ventas_activos_fijos_2015)) %></td>
						</tr>
						<tr>
							<td>(Aumento) / Disminución en Inversiones Permanentes</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminuciones_inversiones_permanentes2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminuciones_inversiones_permanentes2015)) %></td>
						</tr>
						<tr>
							<td>(Aumento) / Disminución en Activos Diferidos e Intangibles</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminuciones_activos_diferidos2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.disminuciones_activos_diferidos2015)) %></td>
						</tr>
						<tr>
							<td>= EFECTIVO NETO EN ACTIVIDADES DE INVERSION (2)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.efectivo_neto_actividdes_inversion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.efectivo_neto_actividdes_inversion2015)) %></td>
						</tr>
						<tr>
							<td>= FLUJO DE CAJA LIBRE (1)+(2)=(3)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre2015)) %></td>
						</tr>
						<tr>
							<td colspan="3"><strong>FLUJO DE EFECTIVO EN ACTIVIDADES DE FINANCIACION</strong></td>
						</tr>
						<tr>
							<td>(-/+) Gastos Financieros</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.gastos_financieros2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.gastos_financieros2015)) %></td>
						</tr>
						<tr>
							<td>(+/-) Amortizacion Bancos y Bonos CP</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.amortizacion_bancos_bonos_cp2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.amortizacion_bancos_bonos_cp2015)) %></td>
						</tr>
						<tr>
							<td>(+/-) Amortizacion Bancos y Bonos LP</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.amortizacion_bancos_bonos_lp2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.amortizacion_bancos_bonos_lp2015)) %></td>
						</tr>
						<tr>
							<td>= EFECTIVO NETO EN ACTIVIDADES DE FINANCIACION (4)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.efectivo_neto_actividades_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.efectivo_neto_actividades_financiacion2015)) %></td>
						</tr>
						<tr>
							<td>= FLUJO DE CAJA LIBRE DESPUES DE FINANCIACION (3)+(4)=(5)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2015)) %></td>
						</tr>
						<tr>
							<td colspan="3"><strong>OTROS FLUJOS DE EFECTIVO</strong></td>
						</tr>
						<tr>
							<td>Ingresos Financieros</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.gastos_financieros2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.gastos_financieros2015)) %></td>
						</tr>
						<tr>
							<td>Otros (Neto no Operacional)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.amortizacion_bancos_bonos_cp2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.amortizacion_bancos_bonos_cp2015)) %></td>
						</tr>
						<tr>
							<td>(Aumento)/ Disminución Otros Activos</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.amortizacion_bancos_bonos_lp2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.amortizacion_bancos_bonos_lp2015)) %></td>
						</tr>
						<tr>
							<td>Aumento / (Disminución) Otros Pasivos</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.efectivo_neto_actividades_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.efectivo_neto_actividades_financiacion2015)) %></td>
						</tr>
						<tr>
							<td>Capital Social</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2015)) %></td>
						</tr>
						<tr>
							<td>Aumento / (Disminución) Patrimonio de los Accionistas</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2015)) %></td>
						</tr>
						<tr>
							<td>= EFECTIVO NETO EN OTROS (6)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2015)) %></td>
						</tr>
						<tr>
							<td>= FLUJO DE CAJA NETO (5)+(6)=(7)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2015)) %></td>
						</tr>
						<tr>
							<td>SALDO INICIAL DISPONIBLE E INVERSIONES TEMPORALES</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2015)) %></td>
						</tr>
						<tr>
							<td>SALDO FINAL DISPONIBLE E INVERSIONES TEMPORALES</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2015)) %></td>
						</tr>
						<tr>
							<td>(AUMENTO) / DISMINUCION EN DISPONIBLE (8)</td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2014)) %></td>
							<td class="medium-text-right"><%- window.copCurrency(parseFloat(report.cash_flow.flujo_caja_libre_despues_financiacion2015)) %></td>
						</tr>
					</tbody>
				</table>

				<div class="inner-section-program-review">
					<h6 class="inst-color-secondary bold-header">Interpretación flujo de efectivo generado por la operación</h6>
				</div>

				<table class="table-content responsive-table bordered">
					<thead>
						<tr>
							<th class="medium-text-left dark-text">Definición</th>
							<th class="medium-text-left dark-text">Interpretación</th>
							<th class="medium-text-right dark-text">Plan</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_ebitda %></td>
							<td><%- report.interpretation_cash_flow.interpretation_ebitda %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_ebitda %></td>
						</tr>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_efectivo_neto_operacional %></td>
							<td><%- report.interpretation_cash_flow.interpretation_efectivo_neto_operacional %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_efectivo_neto_operacional %></td>
						</tr>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_efectivo_actividades_inversion %></td>
							<td><%- report.interpretation_cash_flow.interpretation_efectivo_actividades_inversion %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_ebitda %></td>
						</tr>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_ebitda %></td>
							<td><%- report.interpretation_cash_flow.interpretation_ebitda %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_efectivo_actividades_inversion %></td>
						</tr>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_flujo_caja_libre %></td>
							<td><%- report.interpretation_cash_flow.interpretation_flujo_caja_libre %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_flujo_caja_libre %></td>
						</tr>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_efectivo_actividades_financiacion %></td>
							<td><%- report.interpretation_cash_flow.interpretation_efectivo_actividades_financiacion %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_efectivo_actividades_financiacion %></td>
						</tr>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_caja_libre_despues_financiacion %></td>
							<td><%- report.interpretation_cash_flow.interpretation_caja_libre_despues_financiacion %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_caja_libre_despues_financiacion %></td>
						</tr>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_efectivo_neto_otros %></td>
							<td><%- report.interpretation_cash_flow.interpretation_efectivo_neto_otros %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_efectivo_neto_otros %></td>
						</tr>
						<tr>
							<td><%- report.interpretation_cash_flow.definition_flujo_caja_neto %></td>
							<td><%- report.interpretation_cash_flow.interpretation_flujo_caja_neto %></td>
							<td class="medium-text-right"><%- report.interpretation_cash_flow.plan_flujo_caja_neto %></td>
						</tr>
					</tbody>
				</table>

				<div class="inner-section-program-review">
					<h6 class="inst-color-secondary bold-header">Razones financieras</h6>
				</div>

				<table class="table-content bordered">
					<thead>
						<tr>
							<th class="medium-text-left dark-text" style="width:50%">Concepto</th>
							<th class="medium-text-right dark-text" style="width:25%">Diciembre 2014</th>
							<th class="medium-text-right dark-text" style="width:25%">Diciembre 2015</th>
						</tr>
					</thead>
				</table>
				<ul class="collapsible collapsible-table no-bullet" data-collapsible="accordion">
					<li>
						<table class="table-content">
							<tbody>
								<tr>
									<td colspan="3"><strong>EVOLUCIÓN OPERACIONAL Y RENTABILIDAD</strong></td>
								</tr>
							</tbody>
						</table>
					</li>

					<li class="active">
						<div class="collapsible-header active">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Evolución de Ventas</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.evolucion_ventas2014) %>%</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.evolucion_ventas2015) %>%</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_evluacion_ventas %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_interpretacion_evluacion_ventas %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Evolución EBITDA</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.evolucion_ebitda2014) %>%</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.evolucion_ebitda2015) %>%</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_evolucion_ebitda %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_interpretacion_evolucion_ebitda %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">CAPEX / Ventas</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.capex_ventas2014) %>%</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.capex_ventas2015) %>%</td>
									</tr>
								</tbody>
							</table>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">ROA</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.roa2014) %>%</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.roa2015) %>%</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_roa %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_roa %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">ROE</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.roe2014) %>%</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.roe2015) %>%</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_roe %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_roe %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<table class="table-content">
							<tbody>
								<tr>
									<td colspan="3"><strong>ENDEUDAMIENTO</strong></td>
								</tr>
							</tbody>
						</table>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Grado de Endeudamiento (Total Pasivo / Total Activo)</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.grado_endeudamiento2014) %>%</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.grado_endeudamiento2015) %>%</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_grado_endeudamiento %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_grado_endeudamiento %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Obligaciones Financieras / Ventas</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.obligaciones_financieras_ventas2014) %></td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.obligaciones_financieras_ventas2015) %></td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_obligaciones_financieras_ventas %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_obligaciones_financieras_ventas %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Obligaciones Financieras / EBITDA</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.obligaciones_financieras_ebitda2014) %></td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.obligaciones_financieras_ebitda2015) %></td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_obligaciones_financieras_ebitda %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_obligaciones_financieras_ebitda %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td colspan="3">Cobertura Deuda</td>
									</tr>
								</tbody>
							</table>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Ebitda / Gastos Financieros</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.ebitda_gastos_financieros2014) %></td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.ebitda_gastos_financieros2015) %></td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_ebitda_gf %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_ebitda_gf %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Ebitda / (Total Deuda CP + Gastos Financieros)</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.ebitda_gastos_tdcp_gf2014) %></td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.ebitda_gastos_tdcp_gf2015) %></td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_ebitda_gf_dt %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_ebitda_gf_dt %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Flujo Caja Libre / Gastos Financieros</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.flujo_caja_libre2014) %></td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.flujo_caja_libre2015) %></td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_flujo_caja_libre %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_flujo_caja_libre %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<table class="table-content">
							<tbody>
								<tr>
									<td colspan="3"><strong>ACTIVIDAD</strong></td>
								</tr>
							</tbody>
						</table>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Días Plazo Cobro (Cartera)</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.dias_plazo_cobro2014) %> días</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.dias_plazo_cobro2015) %> días</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_dias_plazo_cobro %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_dias_plazo_cobro %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Días de Inventarios</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.dias_inventario2014) %> días</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.dias_inventario2015) %> días</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_dias_inventario %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_dias_inventario %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Días Plazo Pago (Proveedores)</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.dias_plazo_pago2014) %> días</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.dias_plazo_pago2015) %> días</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_dias_plazo_pago %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_dias_plazo_pago %></p>
								</li>
							</ul>
						</div>
					</li>

					<li>
						<div class="collapsible-header">
							<table class="table-content">
								<tbody>
									<tr>
										<td style="width:50%">Ciclo Operacional</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.ciclo_operacional2014) %> días</td>
										<td class="medium-text-right" style="width:25%"><%- Math.round(report.financial_reasons.ciclo_operacional2015) %> días</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="collapsible-body">
							<ul class="list-detail-program-review no-bullet">
								<li>
									<label class="label single bold-text dark-text">Interpretación</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.interpretacion_ciclo_operacional %></p>
								</li>
								<li>
									<label class="label single bold-text dark-text">Plan</label>
									<p class="text-sm lighter-text gray-dark-text clean-bottom"><%- report.interpretation_financial_reasons.plan_ciclo_operacional %></p>
								</li>
							</ul>
						</div>
					</li>
				</ul>
			</div>
		</div>
	</div>
</script>
