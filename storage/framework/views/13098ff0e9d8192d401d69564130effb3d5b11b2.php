<script type="text/template" id="project-program-review-113-tpl">
	<div class="panel-review-program-project panel-content radius">
		<div class="submenu-tabs-review-program no-shadow no-border clearfix">
			<ul id="project-tabs-navs-review" class="project-program-submenu-review tabs-sub-nav" data-tab data-tab-init="is_hover:false">
				<li class="tab-title active">
					<a href="#program-preview-result" title="Resultado" aria-controls="program-preview-result">Resultado</a>
				</li>
				<li class="tab-title">
					<a href="#program-preview-diagnostic" title="Diagnóstico" aria-controls="program-preview-diagnostic">Diagnóstico</a>
				</li>
				
				<li class="tab-title">
					<a href="#program-preview-opportunities" title="Oportunidades" aria-controls="program-preview-opportunities">Oportunidades</a>
				</li>
			</ul>
		</div>

		<div class="tabs-content">

			<div id="program-preview-result" class="content active">
				<!-- Informacion de la empresa -->
				<%= report.data_general.texto_carta %>
			</div>

			<div id="program-preview-diagnostic" class="content">
				<div class="inner-panel-program-review">
					<h5 class="inst-color-secondary bold-text">Resultado por área de la empresa</h5>
					<canvas id="chart-area-result-program" width="940" height="450"></canvas>
				</div>
				<div class="inner-panel-program-review text-justify">
					<% if( !_.isUndefined(report.data_general.texto_respuesta) && !_.isNull(report.data_general.texto_respuesta) && report.data_general.texto_respuesta != ''){ %>
						<h5 class="inst-color-secondary bold-header">Recomendación general</h5>
						<div class="text-md lighter-text"><%= report.data_general.texto_respuesta %></div>
						<br />
					<% } %>

					<h5 class="inst-color-secondary bold-header">Gestión administrativa</h5>
					<div class="text-md lighter-text"><%= report.data_admin_management.texto_respuesta %></div>
					<br />

					<h5 class="inst-color-secondary bold-header">Gestión humana y cultura de la innovación</h5>
					<div class="text-md lighter-text"><%= report.data_human_management.texto_respuesta %></div>
					<br />

					<h5 class="inst-color-secondary bold-header">Gestión financiera</h5>
					<div class="text-md lighter-text"><%= report.data_financial_management.texto_respuesta %></div>
					<br />

					<h5 class="inst-color-secondary bold-header">Gestión comercial</h5>
					<div class="text-md lighter-text"><%= report.data_commercial_management.texto_respuesta %></div>
					<br />

					<h5 class="inst-color-secondary bold-header">Gestión de la producción</h5>
					<div class="text-md lighter-text"><%= report.data_production_management.texto_respuesta %></div>
					<br />
				</div>
			</div>

			

			<div id="program-preview-opportunities" class="content">
				<h5 class="title-inner-program-review inst-color-secondary bold-header">Cursos recomendados</h5>
				<div class="inner-panel-program-review">
					Te invitamos a desarrollar los siguientes cursos para que fortalezcas tu negocio en las áreas identificadas en la sección de Diagnóstico.
				</div>
				<div class="content-data-program-review-list content-data-list">

					<ul class="browse-list-program-review browse-list-piece">
						<% _.each( report.data_general.oportunidades, function(item) { %>
						<li>
							<a href="<%- item.url %>" title="<%- item.titulo %>" target="_blank" class="wrapper-pointer-item">
								<div class="item-wrap-list">
									<div class="row collapse col-equal-height">
										<div class="mobile-3 columns">
											<div class="top-item-list">
												<img src="<%- item.imagen %>" alt="<%- item.titulo %>">
											</div>
										</div>
										<div class="mobile-9 columns">
											<div class="content-item-list">
												<h6 class="bold-header dark-text is-hovered"><%- item.titulo %></h6>
												<% if( !_.isUndefined(item.descripcion) && !_.isNull(item.descripcion) && item.descripcion != ''){ %>
													<p class="description-piece-content text-md gray-dark-text ellipsis"><%- item.descripcion %></p>
												<% } %>
											</div>
										</div>
									</div>
								</div>
							</a>
						</li>
						<% }); %>
					</ul>
				</div>
				<div class="inner-panel-program-review text-justify">
					<div class="text-sm lighter-text">
						El Ministerio de Comercio, Industria y Turismo e iNNpulsa Colombia no asumen ninguna responsabilidad sobre el contenido de terceros. Se reserva el derecho para suprimir o rechazar la distribución de cualquier contenido en el servicio que infrinjan estas condiciones. Las ideas, afirmaciones y opiniones expresadas en los contenidos y actividades del curso no reflejan las del Ministerio de Comercio, Industria y Turismo e iNNpulsa Colombia. La responsabilidad de las mismas es responsabilidad exclusiva de sus autores.
					</div>
				</div>
			</div>
		</div>
	</div>
</script>
