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
				<li class="tab-title">
					<a href="#program-preview-opportunities" title="Oportunidades"
					   aria-controls="program-preview-opportunities">Oportunidades</a>
				</li>
			</ul>
		</div>

		<div class="tabs-content">
			<div id="program-preview-result" class="content active">
				<!-- Informacion de la empresa -->
				<div class="inner-panel-program-review">
					{{--<h5 class="inst-color-secondary bold-text">Resultado</h5>--}}
					<%= report['data_general']['texto_respuesta'] %>
				</div>
			</div>

			<div id="program-preview-diagnostic" class="content">
				<div class="inner-panel-program-review">
					<h5 class="inst-color-secondary bold-text">Resultado por área de la empresa</h5>
					<canvas id="chart-area-result-program" width="940" height="450"></canvas>
				</div>
			</div>

			<div id="program-preview-opportunities" class="content">
			<h5 class="title-inner-program-review inst-color-secondary bold-header">Cursos recomendados</h5>

			<%	if(!_.isUndefined(report['oportunidades']) && _.size(report['oportunidades']) > 0) {%>
				<div class="inner-panel-program-review">
					Te invitamos a participar en los diferentes programas para que fortalezcas tu negocio en las áreas identificadas en la sección de Diagnóstico
				</div>
			<% } else { %>
				<div class="inner-panel-program-review">
					No encontramos ningún programa que coincida con el resultado del Diagnóstico
				</div>
			<% }; %>
			<div class="content-data-program-review-list content-data-list">

			<ul class="browse-list-program-review browse-list-piece">
				<% _.each( report['oportunidades'], function(item) { %>
				<li>
					<a href="<%- window.Misc.urlFull( Route.route('convocatoria.convocatoria',{convocatoria:item.url_convocatoria}) )%>" title="<%- item.nombre_convocatoria %>" target="_blank" class="wrapper-pointer-item">
						<div class="item-wrap-list">
							<div class="row collapse col-equal-height">
								<div class="mobile-3 columns">
									<div class="top-item-list">
										<img src="<%- item.imagen_convocatoria %>" alt="<%- item.nombre_convocatoria %>">
									</div>
								</div>
								<div class="mobile-9 columns">
									<div class="content-item-list">
										<h6 class="bold-header dark-text is-hovered"> <%- item.nombre_convocatoria%></h6>
										<%= item.descripcion_convocatoria %>
										<br>
										<label  class="label single dark-text text-ms bold-text"> Fase(s): <span class="lighter-text gray-dark-text text-md"> <%= item.etapas %> </span></label>
										<br>
										<label class="label single dark-text text-ms bold-text"> Categoria(s):  <span class="lighter-text gray-dark-text text-md"><%- item.categorias %></span></label>
										<br>
										<ul class="inline-list-grid align-center state-program-info">
										<% if(item.codigo_estado == window._tp.getState['active']) { %>
												<li class="has-image">
													<i class="mdi mdi-bullhorn vcenter mdi-24 success-text"></i>
												</li>
												<li class="no-warp">
													<label class="label single dark-text text-ms bold-text">{!!  transtp('programs.open') !!}  </label>
												</li>
										<% } else if(item.codigo_estado == window._tp.getState['inactive']) { %>
											<li class="has-image">
												<i class="mdi mdi-block-helper mdi-18"></i>
											</li>
											<li class="no-warp">
												<label class="label single dark-text text-sm bold-text">{{  transtp('programs.closed') }}</label>
												<p class="clean-bottom text-sm gray-base-text">{{transtp('programs.closedmessage')}}</p>
											</li>
										<% } %>
										</ul>
										<% if( item.nombre_usuario ) { %>
											<ul class="inline-list-grid list-small-thumb-item program-organizer-list">
												<li class="has-image">
													<a class="mask-thumb">
														<img src="<%- item.imagen_usuario %>" />
													</a>
												</li>
												<li>
													<span clas="light-text">Entidad</span>
													<a  href="<%- window.Misc.urlFull(Route.route('proyecto.proyecto', {'proyecto':item.nickname_usuario}) )  %>" class="organizer"><h6><%- item.nombre_usuario %></h6></a>
												</li>
											</ul>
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

			</div>
			</div>
			</div>
			</script>
