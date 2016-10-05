<script type="text/template" id="project-program-preview-113-tpl">
	<div class="submenu-tabs-review-program clearfix">
		<ul id="project-tabs-filter" class="tabs-sub-nav tabs" data-tab data-tab-init="is_hover:false">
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
			<div class="panel-conten radius">

				<!-- Informacion de la empresa -->
				Información de la empresa
				<br />
				<table border="0" cellspacing="0" cellpadding="0">
					<thead>
						<tr>
							<th>Año</th>
							<th>Valor ventas COP</th>
							<th>Valor ventas al exterior USD</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Actual</td>
							<td><%- report.ventas_curso %></td>
							<td><%- report.ventas_ext_curso %></td>
						</tr>
						<tr>
							<td>2015</td>
							<td><%- report.ventas_2015 %></td>
							<td><%- report.ventas_ext_2015 %></td>
						</tr>
						<tr>
							<td>2014</td>
							<td><%- report.ventas_2014 %></td>
							<td><%- report.ventas_ext_2014 %></td>
						</tr>
						<tr>
							<td>2013</td>
							<td><%- report.ventas_2013 %></td>
							<td><%- report.ventas_ext_2013 %></td>
						</tr>
					</tbody>
				</table>

				<br />
				<!-- Informacion bien o servicio -->
				Información del nuevo producto (bien o servicio) o modelo de negocio
				<br />
				Describe en una frase a qué se dedica tu empresa
				<p><%- report.descripcion %></p>

				<table border="0" cellspacing="0" cellpadding="0">
					<thead>
						<tr>
							<th>Año</th>
							<th>Valor total COP</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Actual</td>
							<td><%- report.ventas_servicio_curso %></td>
						</tr>
						<tr>
							<td>2015</td>
							<td><%- report.ventas_servicio_2015 %></td>
						</tr>
						<tr>
							<td>2014</td>
							<td><%- report.ventas_servicio_2014 %></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>

		<div id="program-preview-diagnostic" class="content">
			<div class="panel-conten radius">
				<!-- Informacion de la empresa -->
				Gestión administrativa
				<div><%- report.ventas_servicio_2014 %></div>

				Gestión humana y cultura de la innovación
				<div><%- report.ventas_servicio_2014 %></div>

				Gestión financiera
				<div><%- report.ventas_servicio_2014 %></div>

				Gestión comercial
				<div><%- report.ventas_servicio_2014 %></div>
			</div>
		</div>

		<div id="program-preview-results" class="content">
			<div class="panel-conten radius">

			</div>
		</div>

		<div id="program-preview-financial" class="content">
			<div class="panel-conten radius">

			</div>
		</div>

	</div>
</script>
