<script type="text/template" id="project-program-review-113-tpl">
	<div class="panel-content with-header radius">
		<div class="content-header-panel no-shadow no-border submenu-tabs-review-program clearfix">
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
				<div class="content-panels">

					<!-- Informacion de la empresa -->
					<div class="">
						<h5 class="inst-color-secondary">Información de la empresa</h5>
						<ul class="no-bullet">
							<li>
								<label class="label single bold-text dark-text">Sector:</label>
								<span class="text-sm lighter-text gray-dark-text"><%- report.sector_interes %></span>
							</li>
							<% if(!_.isUndefined(identificacion_usuario) && !_.isNull(identificacion_usuario)) { %>
								<li>
									<label class="label single bold-text dark-text">NIT:</label>
									<span class="text-sm lighter-text gray-dark-text"><%- identificacion_usuario %></span>
								</li>
							<% } %>
						</ul>

						<table class="table-content layout-fixed bordered">
							<thead>
								<tr>
									<th class="text-left dark-text">Año</th>
									<th class="text-center dark-text">Valor ventas COP</th>
									<th class="text-right dark-text">Valor ventas al exterior USD</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td class="text-left">Actual</td>
									<td class="text-center"><%- report.ventas_curso %></td>
									<td class="text-right"><%- report.ventas_ext_curso %></td>
								</tr>
								<tr>
									<td class="text-left">2015</td>
									<td class="text-center"><%- report.ventas_2015 %></td>
									<td class="text-right"><%- report.ventas_ext_2015 %></td>
								</tr>
								<tr>
									<td class="text-left">2014</td>
									<td class="text-center"><%- report.ventas_2014 %></td>
									<td class="text-right"><%- report.ventas_ext_2014 %></td>
								</tr>
								<tr>
									<td class="text-left">2013</td>
									<td class="text-center"><%- report.ventas_2013 %></td>
									<td class="text-right"><%- report.ventas_ext_2013 %></td>
								</tr>
							</tbody>
						</table>
					</div>

					<!-- Informacion bien o servicio -->
					<div class="">
						<h5 class="inst-color-secondary">Información del nuevo producto (bien o servicio) o modelo de negocio</h5>

						<label class="label single bold-text dark-text">Describe en una frase a qué se dedica tu empresa</label>
						<p class="text-sm lighter-text gray-dark-text"><%- report.descripcion_servicio %></p>

						<table class="table-content layout-fixed bordered">
							<thead>
								<tr>
									<th class="text-left dark-text">Año</th>
									<th class="text-right dark-text">Valor total COP</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td class="text-left">Actual</td>
									<td class="text-right"><%- report.ventas_servicio_curso %></td>
								</tr>
								<tr>
									<td class="text-left">2015</td>
									<td class="text-right"><%- report.ventas_servicio_2015 %></td>
								</tr>
								<tr>
									<td class="text-left">2014</td>
									<td class="text-right"><%- report.ventas_servicio_2014 %></td>
								</tr>
							</tbody>
						</table>
					</div>

				</div>
			</div>

			<div id="program-preview-diagnostic" class="content">
				<div class="">
					Gestión administrativa
					<div><%= report.data_admin_management.texto_respuesta %></div><br />

					Gestión humana y cultura de la innovación
					<div><%= report.data_human_management.texto_respuesta %></div><br />

					Gestión financiera
					<div><%= report.data_financial_management.texto_respuesta %></div><br />

					Gestión comercial
					<div><%= report.data_commercial_management.texto_respuesta %></div><br />

					Gestión de la producción
					<div><%= report.data_production_management.texto_respuesta %></div><br />
				</div>
			</div>

			<div id="program-preview-results" class="content">
				<div class="">
					Resultado por área de la empresa
				</div>
			</div>

			<div id="program-preview-financial" class="content">
				<div class="">
					<!-- Flujo de caja -->
					Flujo de caja
					<br />
					<p>¿Qué es el flujo de caja? Son los flujos de entrada y de salida de efectivo en un periodo dado. En un indicador muy importante en la determinación de la liquidez de la empresa. Los flujos de caja sirven para determinar problemas de liquidez e la empresa y viabilidad de proyectos de inversión.</p>

					<table border="0" cellspacing="0" cellpadding="0">
						<thead>
							<tr>
								<th></th>
								<th>Diciembre 2014</th>
								<th>Diciembre 2015</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td colspan="3">FLUJO DE EFECTIVO GENERADO POR LA OPERACIÓN</td>
							</tr>
							<tr>
								<td>EBITDA</td>
								<td><%- report.ebita_2014 %></td>
								<td><%- report.ebita_2015 %></td>
							</tr>
							<tr>
								<td>(Aumento) / Disminución Cartera</td>
								<td><%- report.cash_flow.disminucion_cartera2014 %></td>
								<td><%- report.cash_flow.disminucion_cartera2015 %></td>
							</tr>
							<tr>
								<td>(Aumento)/ Disminución Inventarios</td>
								<td><%- report.cash_flow.disminucion_inventarios2014 %></td>
								<td><%- report.cash_flow.disminucion_inventarios2015 %></td>
							</tr>
							<tr>
								<td>(Aumento)/ Disminución Otros Activos Corrientes</td>
								<td><%- report.cash_flow.disminucion_otros_activos_corrientes2014 %></td>
								<td><%- report.cash_flow.disminucion_otros_activos_corrientes2015 %></td>
							</tr>
							<tr>
								<td>Aumento / (Disminución) Proveedores </td>
								<td><%- report.cash_flow.disminucion_proveedores2014 %></td>
								<td><%- report.cash_flow.disminucion_proveedores2015 %></td>
							</tr>
							<tr>
								<td>Aumento / (Disminución) Otros Pasivos Corrientes</td>
								<td><%- report.cash_flow.disminucion_otros_pasivos_corrientes2014 %></td>
								<td><%- report.cash_flow.disminucion_otros_pasivos_corrientes2015 %></td>
							</tr>
							<tr>
								<td>= INVERSION EN CAPITAL DE TRABAJO</td>
								<td><%- report.cash_flow.inversion_capital_trabajo2014 %></td>
								<td><%- report.cash_flow.inversion_capital_trabajo2015 %></td>
							</tr>
							<tr>
								<td>(-) Impuestos</td>
								<td><%- report.cash_flow.impuestos2014 %></td>
								<td><%- report.cash_flow.impuestos2015 %></td>
							</tr>
							<tr>
								<td>= EFECTIVO NETO OPERACIONAL (1)</td>
								<td><%- report.cash_flow.efectivo_neto_operacional2014 %></td>
								<td><%- report.cash_flow.efectivo_neto_operacional2015 %></td>
							</tr>
							<tr>
								<td colspan="3">FLUJO DE EFECTIVO EN ACTIVIDADES DE INVERSION</td>
							</tr>
							<tr>
								<td>(Mantenimiento y Expansión) / Venta de Activos Fijos</td>
								<td><%- report.cash_flow.ventas_activos_fijos_2014 %></td>
								<td><%- report.cash_flow.ventas_activos_fijos_2015 %></td>
							</tr>
							<tr>
								<td>(Aumento) / Disminución en Inversiones Permanentes</td>
								<td><%- report.cash_flow.disminuciones_inversiones_permanentes2014 %></td>
								<td><%- report.cash_flow.disminuciones_inversiones_permanentes2015 %></td>
							</tr>
							<tr>
								<td>(Aumento) / Disminución en Activos Diferidos e Intangibles</td>
								<td><%- report.cash_flow.disminuciones_activos_diferidos2014 %></td>
								<td><%- report.cash_flow.disminuciones_activos_diferidos2015 %></td>
							</tr>
							<tr>
								<td>= EFECTIVO NETO EN ACTIVIDADES DE INVERSION (2)</td>
								<td><%- report.cash_flow.efectivo_neto_actividdes_inversion2014 %></td>
								<td><%- report.cash_flow.efectivo_neto_actividdes_inversion2015 %></td>
							</tr>
							<tr>
								<td>= FLUJO DE CAJA LIBRE (1)+(2)=(3)</td>
								<td><%- report.cash_flow.flujo_caja_libre2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre2015 %></td>
							</tr>
							<tr>
								<td colspan="3">FLUJO DE EFECTIVO EN ACTIVIDADES DE FINANCIACION</td>
							</tr>
							<tr>
								<td>(-/+) Gastos Financieros</td>
								<td><%- report.cash_flow.gastos_financieros2014 %></td>
								<td><%- report.cash_flow.gastos_financieros2015 %></td>
							</tr>
							<tr>
								<td>(+/-) Amortizacion Bancos y Bonos CP</td>
								<td><%- report.cash_flow.amortizacion_bancos_bonos_cp2014 %></td>
								<td><%- report.cash_flow.amortizacion_bancos_bonos_cp2015 %></td>
							</tr>
							<tr>
								<td>(+/-) Amortizacion Bancos y Bonos LP</td>
								<td><%- report.cash_flow.amortizacion_bancos_bonos_lp2014 %></td>
								<td><%- report.cash_flow.amortizacion_bancos_bonos_lp2015 %></td>
							</tr>
							<tr>
								<td>= EFECTIVO NETO EN ACTIVIDADES DE FINANCIACION (4)</td>
								<td><%- report.cash_flow.efectivo_neto_actividades_financiacion2014 %></td>
								<td><%- report.cash_flow.efectivo_neto_actividades_financiacion2015 %></td>
							</tr>
							<tr>
								<td>= FLUJO DE CAJA LIBRE DESPUES DE FINANCIACION (3)+(4)=(5)</td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2015 %></td>
							</tr>
							<tr>
								<td colspan="3">OTROS FLUJOS DE EFECTIVO</td>
							</tr>
							<tr>
								<td>Ingresos Financieros</td>
								<td><%- report.cash_flow.gastos_financieros2014 %></td>
								<td><%- report.cash_flow.gastos_financieros2015 %></td>
							</tr>
							<tr>
								<td>Otros (Neto no Operacional)</td>
								<td><%- report.cash_flow.amortizacion_bancos_bonos_cp2014 %></td>
								<td><%- report.cash_flow.amortizacion_bancos_bonos_cp2015 %></td>
							</tr>
							<tr>
								<td>(Aumento)/ Disminución Otros Activos</td>
								<td><%- report.cash_flow.amortizacion_bancos_bonos_lp2014 %></td>
								<td><%- report.cash_flow.amortizacion_bancos_bonos_lp2015 %></td>
							</tr>
							<tr>
								<td>Aumento / (Disminución) Otros Pasivos</td>
								<td><%- report.cash_flow.efectivo_neto_actividades_financiacion2014 %></td>
								<td><%- report.cash_flow.efectivo_neto_actividades_financiacion2015 %></td>
							</tr>
							<tr>
								<td>Capital Social</td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2015 %></td>
							</tr>
							<tr>
								<td>Aumento / (Disminución) Patrimonio de los Accionistas</td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2015 %></td>
							</tr>
							<tr>
								<td>= EFECTIVO NETO EN OTROS (6)</td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2015 %></td>
							</tr>
							<tr>
								<td>= FLUJO DE CAJA NETO (5)+(6)=(7)</td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2015 %></td>
							</tr>
							<tr>
								<td>SALDO INICIAL DISPONIBLE E INVERSIONES TEMPORALES</td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2015 %></td>
							</tr>
							<tr>
								<td>SALDO FINAL DISPONIBLE E INVERSIONES TEMPORALES</td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2015 %></td>
							</tr>
							<tr>
								<td>(AUMENTO) / DISMINUCION EN DISPONIBLE (8)</td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2014 %></td>
								<td><%- report.cash_flow.flujo_caja_libre_despues_financiacion2015 %></td>
							</tr>
						</tbody>
					</table>

					<br>
					Interpretación flujo de efectivo generado por la operación
					<br />

					<table border="1" cellspacing="0" cellpadding="0">
						<thead>
							<tr>
								<th>Definición</th>
								<th>Interpretación</th>
								<th>Plan</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_ebitda %></td>
								<td><%- report.interpretation_cash_flow.interpretation_ebitda %></td>
								<td><%- report.interpretation_cash_flow.plan_ebitda %></td>
							</tr>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_efectivo_neto_operacional %></td>
								<td><%- report.interpretation_cash_flow.interpretation_efectivo_neto_operacional %></td>
								<td><%- report.interpretation_cash_flow.plan_efectivo_neto_operacional %></td>
							</tr>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_efectivo_actividades_inversion %></td>
								<td><%- report.interpretation_cash_flow.interpretation_efectivo_actividades_inversion %></td>
								<td><%- report.interpretation_cash_flow.plan_ebitda %></td>
							</tr>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_ebitda %></td>
								<td><%- report.interpretation_cash_flow.interpretation_ebitda %></td>
								<td><%- report.interpretation_cash_flow.plan_efectivo_actividades_inversion %></td>
							</tr>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_flujo_caja_libre %></td>
								<td><%- report.interpretation_cash_flow.interpretation_flujo_caja_libre %></td>
								<td><%- report.interpretation_cash_flow.plan_flujo_caja_libre %></td>
							</tr>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_efectivo_actividades_financiacion %></td>
								<td><%- report.interpretation_cash_flow.interpretation_efectivo_actividades_financiacion %></td>
								<td><%- report.interpretation_cash_flow.plan_efectivo_actividades_financiacion %></td>
							</tr>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_caja_libre_despues_financiacion %></td>
								<td><%- report.interpretation_cash_flow.interpretation_caja_libre_despues_financiacion %></td>
								<td><%- report.interpretation_cash_flow.plan_caja_libre_despues_financiacion %></td>
							</tr>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_efectivo_neto_otros %></td>
								<td><%- report.interpretation_cash_flow.interpretation_efectivo_neto_otros %></td>
								<td><%- report.interpretation_cash_flow.plan_efectivo_neto_otros %></td>
							</tr>
							<tr>
								<td><%- report.interpretation_cash_flow.definition_flujo_caja_neto %></td>
								<td><%- report.interpretation_cash_flow.interpretation_flujo_caja_neto %></td>
								<td><%- report.interpretation_cash_flow.plan_flujo_caja_neto %></td>
							</tr>
						</tbody>
					</table>

					<br>
					Razones financieras
					<br />

					<table border="1" cellspacing="0" cellpadding="0">
						<thead>
							<tr>
								<th>Concepto</th>
								<th>Diciembre 2014</th>
								<th>Diciembre 2015</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td colspan="3">EVOLUCIÓN OPERACIONAL Y RENTABILIDAD</td>
							</tr>
							<tr>
								<td>Evolución de Ventas</td>
								<td class="right"><%- report.financial_reasons.evolucion_ventas2014 %>%</td>
								<td class="right"><%- report.financial_reasons.evolucion_ventas2015 %>%</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_evluacion_ventas %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_interpretacion_evluacion_ventas %>
									</div>
								</td>
							</tr>

							<tr>
								<td>Evolución EBITDA</td>
								<td class="right"><%- report.financial_reasons.evolucion_ebitda2014 %>%</td>
								<td class="right"><%- report.financial_reasons.evolucion_ebitda2015 %>%</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_evolucion_ebitda %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_interpretacion_evolucion_ebitda %>
									</div>
								</td>
							</tr>

							<tr>
								<td>CAPEX / Ventas</td>
								<td class="right"><%- report.financial_reasons.capex_ventas2014 %>%</td>
								<td class="right"><%- report.financial_reasons.capex_ventas2015 %>%</td>
							</tr>

							<tr>
								<td>ROA</td>
								<td class="right"><%- report.financial_reasons.roa2014 %>%</td>
								<td class="right"><%- report.financial_reasons.roa2015 %>%</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_roa %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_roa %>
									</div>
								</td>
							</tr>

							<tr>
								<td>ROE</td>
								<td class="right"><%- report.financial_reasons.roe2014 %>%</td>
								<td class="right"><%- report.financial_reasons.roe2015 %>%</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_roe %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_roe %>
									</div>
								</td>
							</tr>

							<tr>
								<td colspan="3">ENDEUDAMIENTO</td>
							</tr>
							<tr>
								<td>Grado de Endeudamiento (Total Pasivo / Total Activo)</td>
								<td class="right"><%- report.financial_reasons.grado_endeudamiento2014 %>%</td>
								<td class="right"><%- report.financial_reasons.grado_endeudamiento2015 %>%</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_grado_endeudamiento %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_grado_endeudamiento %>
									</div>
								</td>
							</tr>

							<tr>
								<td>Obligaciones Financieras / Ventas</td>
								<td class="right"><%- report.financial_reasons.obligaciones_financieras_ventas2014 %></td>
								<td class="right"><%- report.financial_reasons.obligaciones_financieras_ventas2015 %></td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_obligaciones_financieras_ventas %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_obligaciones_financieras_ventas %>
									</div>
								</td>
							</tr>

							<tr>
								<td>Obligaciones Financieras / EBITDA</td>
								<td class="right"><%- report.financial_reasons.obligaciones_financieras_ebitda2014 %></td>
								<td class="right"><%- report.financial_reasons.obligaciones_financieras_ebitda2015 %></td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_obligaciones_financieras_ebitda %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_obligaciones_financieras_ebitda %>
									</div>
								</td>
							</tr>

							<tr>
								<td colspan="3">Cobertura Deuda</td>
							</tr>
							<tr>
								<td>Ebitda / Gastos Financieros</td>
								<td class="right"><%- report.financial_reasons.ebitda_gastos_financieros2014 %></td>
								<td class="right"><%- report.financial_reasons.ebitda_gastos_financieros2015 %></td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_ebitda_gf %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_ebitda_gf %>
									</div>
								</td>
							</tr>

							<tr>
								<td>Ebitda / (Total Deuda CP + Gastos Financieros)</td>
								<td class="right"><%- report.financial_reasons.ebitda_gastos_tdcp_gf2014 %></td>
								<td class="right"><%- report.financial_reasons.ebitda_gastos_tdcp_gf2015 %></td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_ebitda_gf_dt %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_ebitda_gf_dt %>
									</div>
								</td>
							</tr>

							<tr>
								<td>Flujo Caja Libre / Gastos Financieros</td>
								<td class="right"><%- report.financial_reasons.flujo_caja_libre2014 %></td>
								<td class="right"><%- report.financial_reasons.flujo_caja_libre2015 %></td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_flujo_caja_libre %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_flujo_caja_libre %>
									</div>
								</td>
							</tr>

							<tr>
								<td colspan="3">ACTIVIDAD</td>
							</tr>
							<tr>
								<td>Días Plazo Cobro (Cartera)</td>
								<td class="right"><%- report.financial_reasons.dias_plazo_cobro2014 %> días</td>
								<td class="right"><%- report.financial_reasons.dias_plazo_cobro2015 %> días</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_dias_plazo_cobro %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_dias_plazo_cobro %>
									</div>
								</td>
							</tr>

							<tr>
								<td>Días de Inventarios</td>
								<td class="right"><%- report.financial_reasons.dias_inventario2014 %> días</td>
								<td class="right"><%- report.financial_reasons.dias_inventario2015 %> días</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_dias_inventario %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_dias_inventario %>
									</div>
								</td>
							</tr>

							<tr>
								<td>Días Plazo Pago (Proveedores)</td>
								<td class="right"><%- report.financial_reasons.dias_plazo_pago2014 %> días</td>
								<td class="right"><%- report.financial_reasons.dias_plazo_pago2015 %> días</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_dias_plazo_pago %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_dias_plazo_pago %>
									</div>
								</td>
							</tr>

							<tr>
								<td>Ciclo Operacional</td>
								<td class="right"><%- report.financial_reasons.ciclo_operacional2014 %> días</td>
								<td class="right"><%- report.financial_reasons.ciclo_operacional2015 %> días</td>
							</tr>
							<tr>
								<td colspan="3">
									<div>
										Interpretación <%- report.interpretation_financial_reasons.interpretacion_ciclo_operacional %>
										<br/>
										Plan <%- report.interpretation_financial_reasons.plan_ciclo_operacional %>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</script>
