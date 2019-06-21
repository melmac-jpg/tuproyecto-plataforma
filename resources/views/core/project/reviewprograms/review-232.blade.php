<script type="text/template" id="project-program-review-232-tpl">
	<div class="panel-review-program-project panel-content radius">
		<div class="submenu-tabs-review-program no-shadow no-border clearfix">
			<ul id="project-tabs-navs-review" class="project-program-submenu-review tabs-sub-nav" data-tab
				data-tab-init="is_hover:false">
				<li class="tab-title active">
					<a href="#program-preview-result" title="Resultado"
					   aria-controls="program-preview-result">Resultado</a>
				</li>
				<li class="tab-title">
					<a href="#program-preview-diagnostic" title="Diagnóstico"
					   aria-controls="program-preview-diagnostic">Diagnóstico</a>
				</li>
				{{-- <li class="tab-title">
					<a href="#program-preview-financial" title="Análisis financiero" aria-controls="program-preview-financial">Análisis financiero</a>
				</li> --}}
				<li class="tab-title">
					<a href="#program-preview-opportunities" title="Oportunidades"
					   aria-controls="program-preview-opportunities">Oportunidades</a>
				</li>
			</ul>
		</div>

		<div class="tabs-content">
			<div id="program-preview-result" class="content active">
				<!-- Informacion de la empresa -->
			</div>

			<div id="program-preview-diagnostic" class="content">
				<div class="inner-panel-program-review">
    				<h5 class="inst-color-secondary bold-text">Resultado por área de la empresa</h5>
    				<canvas id="chart-area-result-program" width="940" height="450"></canvas>
				</div>
			</div>

			<div id="program-preview-opportunities" class="content">
				<h5 class="title-inner-program-review inst-color-secondary bold-header">Cursos recomendados</h5>
				<div class="inner-panel-program-review">
    				Te invitamos a desarrollar los siguientes cursos para que fortalezcas tu negocio en las áreas identificadas en la sección de Diagnóstico.
				</div>
				<div class="content-data-program-review-list content-data-list">
					<ul class="browse-list-program-review browse-list-piece">
						{{--<% _.each( report, function(item) { %>--}}
						{{--<li>
							<a href="<%- %>" title="<%- item.nombre_grupo_pregunta_encuesta %>" target="_blank" class="wrapper-pointer-item">
								<div class="item-wrap-list">
									<div class="row collapse col-equal-height">
										<div class="mobile-3 columns">
											<div class="top-item-list">
												<img src="<%- item.imagen %>" alt="<%- item.nombre_grupo_pregunta_encuesta %>">
											</div>
										</div>
										<div class="mobile-9 columns">
											<div class="content-item-list">
												<h6 class="bold-header dark-text is-hovered">test</h6>

											</div>
										</div>
									</div>
								</div>
							</a>
						</li>--}}
						{{--<% }); %>--}}
					</ul>
				</div>

			</div>
		</div>
	</div>
</script>
