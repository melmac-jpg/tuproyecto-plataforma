@extends('core.evaluator.evaluator')

@section('evaluator.content')

		{{-- ------------------ Evaluator Templates JS -------------------- --}}
	{{-- panel filters --}}
	<script type="text/template" id="evaluation-sidemenu-filter-tpl">
		<div class="wrapper-side-nav radius sticky-side-nav">
			<a href="#" class="toggle-slide-drop on">
				<i class="mdi mdi-filter mdi-21 vcenter gray-base"></i>
				<span class="title-side-nav text-sm">Filtrar el contenido</span>
			</a>
			<div class="content-filters-sidemenu scroll-general-v">
				{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-evaluation'))  !!}
					<ul class="side-nav-slide">
						<li><label class="title-side-nav text-sm">Filtrar por Estado</label></li>
						<li>
							<input type="radio" name="state" id="state-all" value="" class="check-filter with-gap" <%- state == '' ? 'checked' : '' %> >
							<label for="state-all">Todos</label>
						</li>
						<li>
							<input type="radio" name="state" id="state-evaluated" value="15" class="check-filter with-gap" <%- state == '15' ? 'checked' : '' %> >
							<label for="state-evaluated">Evaluado</label>
						</li>
						<li>
							<input type="radio" name="state" id="state-pending" value="8" class="check-filter with-gap" <%- state == '8' ? 'checked' : '' %> >
							<label for="state-pending">Pendiente</label>
						</li>
						<li>
							<div class="input-field">
								<select name="industry" id="industry" class="browser-default choice-select-deselect change-choice" required data-placeholder="Selecciona industria" placeholder="Selecciona industria">
									<option></option>
									@foreach( App\CategoriaProyecto::getCategoriesList() as $value)
										<option value="{{ $value->key }}" <%- industry == '{{ $value->key }}' ? 'selected': ''%>>{{ $value->value}}</option>
									@endforeach
								</select>
								<label>Industria:</label>
							</div>
						</li>
						<li>
							<div class="input-field">
								<select name="program" id="program" class="browser-default choice-select-deselect change-choice" required data-placeholder="Selecciona una convocatoria" placeholder="Selecciona una convocatoria">
									<option></option>
									@foreach( App\Convocatoria::getProgramList() as $value)
										<option value="{{ $value->key }}" <%- program == '{{ $value->key }}' ? 'selected': ''%>>{{ $value->value}}</option>
									@endforeach
								</select>
								<label>Convocatoria:</label>
							</div>
						</li>
					</ul>
				{!! Form::close() !!}
			</div>
		</div>
	</script>
	{{-- Base content evaluator --}}
	<script type="text/template" id="evaluation-project-base-tpl">

		<div class="content-header-panel no-shadow with-gradient header-section">
			<div class="row">
				<div class="small-12 columns">
					<h2 class="clean-header thin-header hpanel-title white-text">
						Evaluación de proyectos
						<span class="icon-circle small sky-blue icon-30 vcenter icon-hpanel">
							<i class="mdi mdi-file-chart"></i>
						</span>
					</h2>
				</div>
			</div>
		</div>

		<div id="evaluation-inner-content">
			{{-- Render templates content --}}
		</div

	</script>

	{{-- List evaluation projects --}}
	<script type="text/template" id="evaluation-project-list-tpl">
		<div class="row">
			<div class="small-12 columns">

				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>

				<hr class="h-hollow-top no-margin">

				<div class="fx-main-content">

					<div class="fx-col-left">
						<div id="side-menu-filter" class="filter-side-nav-left">
							{{-- Render side menu filter --}}
						</div>
					</div>

					<div class="fx-col-content">
						<div class="row">
							<div class="small-12 columns">

								<div id="content-evaluation-projects" class="content-data-list">
									@include('public.noresults')
									<ul class="browse-list-evaluation-project small-block-grid-2 tablet-block-grid-3 medium-block-grid-3 xxlarge-block-grid-4 browse-list-mask">
										{{-- Render view:evaluation-item-project-tpl --}}
									</ul>
								</div>

							</div>
						</div>
					</div>

				</div>
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>

			</div>
		</div>
	</script>
	<script type="text/template" id="evaluation-item-project-tpl">
		<div class="item-wrap-list radius">
			<div class="top-item-list no-border">
				<a href="<%- Route.route('evaluacion.show', {'evaluacion' : nickname_usuario_proyecto, 'program': url_convocatoria}) %>" title="" class="item-thumb">
					<img src="<%- imagen_usuario_proyecto %>" alt="<%- nombre_usuario_proyecto %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_image') }}')" />
				</a>
			</div>
			<div class="content-item-list">
				<h5 class="title-item-list is-hovered ellipsis"><a href="<%- Route.route('evaluacion.show', {'evaluacion' : nickname_usuario_proyecto, 'program': url_convocatoria}) %>" title=""><%- nombre_usuario_proyecto %></a></h5>
				<p class="description-evaluation-project-item text-md gray-dark-text ellipsis">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ducimus harum aperiam quisquam consectetur quod quas odit, officia dolorem perspiciatis. Voluptatem, itaque quae libero esse consectetur doloribus, totam porro adipisci officia.</p>

				<span class="text-sm thin-text gray-base-text">Asignado: <span class="dark-text"><%- window.moment(fecha_asignacion_jurado).format('YYYY-MM-DD') %></span></span>
			</div>

			<div class="bottom-item-list text-center">
				<a href="<%- Route.route('evaluacion.show', {'evaluacion' : nickname_usuario_proyecto, 'program': url_convocatoria}) %>" class="button xsmall inst-secondary-outline btn-bold btn-clean-margin radius is-hovered">Evaluar</a>
			</div>
		</div>
	</script>

	{{-- View evaluation project detail --}}
	<script type="text/template" id="evaluation-detail-tpl">
		<div class="content-header-panel no-shadow with-gradient header-section">
			<div class="row">
				<div class="small-12 columns">
					<h2 class="clean-header thin-header hpanel-title white-text">
						Evaluación de proyectos
						<span class="icon-circle small sky-blue icon-30 vcenter icon-hpanel">
							<i class="mdi mdi-file-chart"></i>
						</span>
					</h2>
				</div>
			</div>
		</div>

		{{-- content project detail --}}
		<div id="evaluation-project-detail-content">
			{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-evaluation-project') ) !!}
				<div class="row">
					<div class="tablet-4 medium-3 columns">
						<div class="info-project-evaluation panel-content radius">

							<ul class="list-info-project-evaluation list-separator">
								<li>
									<img src="<%- imagen_usuario_proyecto %>" alt="<%- nombre_usuario_proyecto %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_image') }}')" class="image-project-evaluation" />
									<div class="info-inner-evaluation">
										<h4 class="lighter-header clean-bottom gray-dark-text"><%- nombre_usuario_proyecto %></h4>
										<% if(!_.isUndefined(nombre_ciudad_proyecto) && !_.isNull(nombre_ciudad_proyecto)) { %>
											<span class="gray-base-text thin-text text-sm">
												<i class="mdi mdi-map-marker-radius mdi-14"></i>
												<%- nombre_ciudad_proyecto %>, <%- nombre_pais_proyecto %>
											</span>
										<% } %>
									</div>
								</li>
								<li>
									<div class="info-inner-evaluation">
									 	<ul class="list-info-inner-evaluation">
									 		<li>
									 			<label class="label single text-sm gray-base-text">Descripción</label>
												<p class="text-sm dark-text"><%- biografia_usuario_proyecto %></p>
									 		</li>
									 		<!-- li>
									 			<label class="label single text-sm gray-base-text">Industria</label>
									 		</li -->
									 		<li>
									 			<label class="label single text-sm gray-base-text">Creador</label>
									 			<div class="content-creator-info content-data-list">
									 				<ul class="project-creator-list small-block-grid-1 browse-list-users">
									 					<li>
									 						<div class="item-wrap-list radius">
									 							<ul class="inline-list-grid align-center">
									 								<li class="has-image">
									 									<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="item-thumb">
																			<img src="<%= imagen_usuario %>" alt="<%- nombre_usuario %>" class="img-carduser size50">
																		</a>
									 								</li>
									 								<li>
									 									<ul class="no-bullet">
									 										<li>
									 											<h6 class="carduser-namename-user bold-header clean-header inst-color-secondary">
																					<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>"><%- nombre_usuario %></a>
																				</h6>
									 										</li>
									 										<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad) && nombre_ciudad.length) { %>
																				<li>
																					<span class="text-sm gray-base-text linear-span"><i class="mdi mdi-map-marker-radius mdi-14 mdi-center"></i><%- nombre_ciudad %>, <%- nombre_pais %></span>
																				</li>
																			<% } %>
									 									</ul>
									 								</li>
									 							</ul>
									 						</div>
									 					</li>
									 				</ul>
									 			</div>
									 		</li>
									 		<li class="text-right">
												<a href="<%= window.Misc.urlFull( url_profile_proyecto ) %>" title="Ver todo" class="inst-color-secondary text-sm">Ver proyecto</a>
											</li>
											<li class="text-right">
												<a href="<%= window.Misc.urlFull( Route.route('encuesta.revision', { encuesta: url_encuesta, usuario: seg_codigo_usuario }) ) %>" title="Ver todo" class="inst-color-secondary text-sm">Ver formulario</a>
											</li>
									 	</ul>
									</div>
								</li>
							</ul>
						</div>
					</div>

					<div class="tablet-8 medium-9 columns">
						<div class="inner-project-evaluation panel-content radius">
							<!-- <div class="submenu-tabs-review-program no-shadow no-border clearfix">
								<ul class="project-program-submenu-review tabs-sub-nav" data-tab data-tab-init="is_hover:false">
									<li class="tab-title active">
										<a href="#program-preview-general" title="General" aria-controls="program-preview-general">Formato de evaluación</a>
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
								</div>
							</div> -->

							<h5 class="dark-text bold-header">Formato de evaluación</h5>
							<hr>
							<div class="row">
								<div class="small-12 columns">
									<ul id='container-item-evaluation' class="no-bullet">
										<!-- Render view id:item-evaluation-tpl -->
									</ul>
								</div>
							</div>
							<div class="clearfix">
								<h6 class="dark-text bold-header">Comentarios</h6>
								<% if(!evaluation) { %>
									<textarea placeholder="Comenta aquí" required="required" name="comentario_resultado_evaluacion" id="comentario_resultado_evaluacion" cols="50" rows="2" pattern="max_char_textarea" class="materialize-textarea validate"></textarea>
									<label for="comentario_resultado_evaluacion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
									<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Calificar</button>
								<% }else{ %>
									<%- comentario_evaluacion %>
								<% } %>
							</div>
						</div>
					</div>
				</div>
			{!! Form::close() !!}
		</div>
	</script>

	{{-- Item Evaluation View --}}
	<script type="text/template" id="evaluation-item-tpl">
		<div class="item-wrap-list">
			<div class="row collapse col-equal-height">
				<div class="mobile-12 tablet-4 medium-9 columns">
					<% if(!_.isNull(pregunta_padre) && !_.isUndefined(pregunta_padre)) { %>
						<h5 class="dark-text bold-header"><%- pregunta_padre %></h5>
					<% }%>
					<h6 class="dark-text bold-header"><%- nombre_item %></h6>
				</div>
				<br></br>
				<div class="mobile-12 tablet-4 medium-9 columns">
					<div id="info-answer-question">
						{{-- Render info open-question --}}
					</div>
				</div>
				<br></br>
				<div class="mobile-12 tablet-4 medium-3 columns">
					<div id="info-calification-evaluation">
						<% if( codigo_tipo_evaluacion_item == window._tp.typeItemEvaluation[('select')]) {  %>
							<% if(!_.isNull(calification) && !_.isUndefined(calification) && calification != '' ) { %>
								<% _.chain(options).filter(function(option) { return calification == option.codigo_opc_eval_pregunta; }).each(function (option) { %>
										<li><span class="text-md"><%- option.nombre_opc_eval_pregunta %></span></li>
								<% }) %>
							<% }else {%>
								<select name="codigo_evaluacion_item_<%-codigo_item_evaluacion %>" id="codigo_evaluacion_item_<%- codigo_item_evaluacion %>" data-placeholder="Selecciona una opcion" placeholder="Selecciona una opcion"  class="choice-select browser-default" required>
									<option value=""></option>
									<% _.each(options, function (option) { %>
										<option value="<%- option.codigo_opc_eval_pregunta %>" id="codigo_evaluacion_item_<%- option.codigo_opc_eval_pregunta %>" id="codigo_evaluacion_item_<%- option.codigo_opc_eval_pregunta %>" >
											<%- option.nombre_opc_eval_pregunta %>
										</option>
									<% }) %>
							<% }%>
							</select>
						<% }else if( codigo_tipo_evaluacion_item == window._tp.typeItemEvaluation[('stars')]) {  %>
							<div class="right stars-rating stars-30">
								<input type="radio" name="codigo_evaluacion_item_<%-codigo_item_evaluacion %>" id="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_1" value="1"  required="required">
								<label for="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_1" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

								<input type="radio" name="codigo_evaluacion_item_<%-codigo_item_evaluacion %>" id="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_2" value="2"  required="required">
								<label for="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_2" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

								<input type="radio" name="codigo_evaluacion_item_<%-codigo_item_evaluacion %>" id="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_3" value="3" required="required">
								<label for="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_3" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

								<input type="radio" name="codigo_evaluacion_item_<%-codigo_item_evaluacion %>" id="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_4" value="4" required="required">
								<label for="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_4" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

								<input type="radio" name="codigo_evaluacion_item_<%-codigo_item_evaluacion %>" id="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_5" value="5" required="required">
								<label for="codigo_evaluacion_item_<%-codigo_item_evaluacion %>_5" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>
							</div>
						<% } %>
					</div>
				</div>
			</div>
		</div>
		<hr>
	</script>

	{{-- open question survey --}}
	<script type="text/template" id="evaluation-open-question-tpl">
		<% if(!_.isNull(respuesta) && !_.isUndefined(respuesta)) { %>
			<div class="row">
				<div class="small-12 columns">
					<p class="text-md"><%- respuesta %></p>
				</div>
			</div>
		<% } %>
	</script>

	{{-- single answer survey --}}
	<script type="text/template" id="evaluation-single-answer-tpl">
		<% if(!_.isNull(respuesta) && !_.isUndefined(respuesta)) { %>
			<div class="row">
				<div class="small-12 columns">
					<ul class="disc">
						<% _.chain(opciones).filter(function(option) { return respuesta == option.codigo_opcion_encuesta; }).each(function (option) { %>
							<li><span class="text-md"><%- option.texto_opcion_encuesta %></span></li>
						<% }) %>
					</ul>
				</div>
			</div>
		<% } %>
	</script>

	{{-- multiple answer survey --}}
	<script type="text/template" id="evaluation-multiple-answer-tpl">
		<div class="row">
			<div class="small-12 columns">
				<ul>
					<% _.each(opciones, function (option) { %>
						<li>
							<span class="text-md"><%- option.texto_opcion_encuesta %></span>
						</li>
					<% }) %>
				</ul>
			</div>
		</div>
	</script>
@stop
