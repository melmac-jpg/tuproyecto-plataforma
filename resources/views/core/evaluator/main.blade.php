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
						 <li class="divider"></li> 
						<li><span class="title-side-nav text-sm">Filtrar por Estado</span></li>
						<li>
							<input type="radio" name="state" id="state-all" value="" class="check-filter with-gap" <%- state == '' ? 'checked' : '' %> >
							<label for="state-all">Todos</label>
						</li>
						<li>
							<input type="radio" name="state" id="state-evaluated" value="15" class="check-filter with-gap" <%- state == 'true' ? 'checked' : '' %> >
							<label for="state-evaluated">Evaluado</label>
						</li>
						<li>
							<input type="radio" name="state" id="state-pending" value="8" class="check-filter with-gap" <%- state == 'true' ? 'checked' : '' %> >
							<label for="state-pending">Pendiente</label>
						</li>
						<li>
							<div class="small-12 columns input-field">
								<select name="industry" id="industry" class="browser-default choice-select-deselect change-choice" required data-placeholder="Selecciona industria" placeholder="Selecciona industria">
									<option></option>
									@foreach( App\CategoriaProyecto::getCategoriesList() as $value)
										<option value="{{ $value->key }}" <%- dataFilter.industry == '{{ $value->key }}' ? 'selected': ''%>>{{ $value->value}}</option>
									@endforeach
								</select>
								<label>Industria:</label>
							</div>
						</li>
						<li>
							<div class="small-12 columns input-field">
								<select name="program" id="program" class="browser-default choice-select-deselect change-choice" required data-placeholder="Selecciona una convocatoria" placeholder="Selecciona una convocatoria">
									<option></option>
									@foreach( App\Convocatoria::getProgramList() as $value)
										<option value="{{ $value->key }}" <%- dataFilter.program == '{{ $value->key }}' ? 'selected': ''%>>{{ $value->value}}</option>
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

		<div class="content-header-panel no-shadow header-section">
			<div class="row">
				<div class="small-12 columns">
					<h2 class="clean-header thin-header hpanel-title white-text">Evaluación de proyectos</h2>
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
				<hr class="h-hollow-top">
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
									<ul class="browse-list-evaluation-project small-block-grid-2 tablet-block-grid-3 medium-block-grid-3 xxlarge-block-grid-4 browse-list-card">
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
			<div class="top-item-list">
				<a href="<%- Route.route('evaluacion.show', {'evaluacion' : nickname_usuario_proyecto, 'program': url_convocatoria}) %>" title="" class="item-thumb">
					<img src="<%- imagen_usuario_proyecto %>" alt="<%- nombre_usuario_proyecto %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_image') }}')" />
				</a>
			</div>
			<div class="content-item-list">
				<%- nombre_usuario_proyecto %>
			</div>

			<div class="bottom-item-list">
				<%- fecha_asignacion_jurado %>
			</div>
		</div>
	</script>

	<script type="text/template" id="evaluation-detail-tpl">
		<div class="content-header-panel no-shadow header-section">
			<div class="row">
				<div class="small-12 columns">
					<h2 class="clean-header thin-header hpanel-title white-text">Evaluación de proyectos <i class="mdi mdi-file-chart"></i></h2>
				</div>
			</div>
		</div>
		<br>
		{{-- content project detail --}}
		<div id="project-detail-content">
			{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-evaluation-project') ) !!}
				<div class="row">
					<div class="small-3 columns">
						<div class="panel-content">
							<ul class="list-separator no-bullet">
								<li class="clearfix">
									<ul class="no-bullet">
										<li>
											<img src="<%- imagen_usuario_proyecto %>" alt="<%- nombre_usuario_proyecto %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_image') }}')" />
										</li>
										<br>
										<li><h5><%- nombre_usuario_proyecto %></h5></li>
										<li>
											<span class="gray-light-text field-text">
												<% if(!_.isUndefined(nombre_ciudad_proyecto) && !_.isNull(nombre_ciudad_proyecto)) { %>
													<i class="mdi mdi-map-marker-radius mdi-21 vcenter"></i>
													<%- nombre_ciudad_proyecto %>, <%- nombre_pais_proyecto %>
												<% }else { %>
													<span class="edit-no-result text-sm">Ciudad, País</span>
												<% } %>
											</span>
										</li>
									</ul	
								</li>
								<li class="clearfix">
									<span class="gray-light-text field-text">Descripción</span>
									<br><br>
									<p class="text-sm"><%- biografia_usuario_proyecto %></p>
									<div class="item-carduser-list item-wrap-list radius">
										<ul class="inline-list-grid">
											<li class="has-image">
												<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>">
													<img src="<%= imagen_usuario %>" alt="<%- nombre_usuario %>" class="img-carduser size50">
												</a>
											</li>
											<li>
												<ul class="no-bullet">
													<li>
														<h6 class="bold-header carduser-name inst-color-secondary">
															<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>"><%- nombre_usuario %></a>
														</h6>
													</li>
													<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad) && nombre_ciudad.length) { %>
														<li>
															<span class="text-sm thin-text gray-base-text"><i class="mdi mdi-map-marker-radius mdi-14 mdi-center"></i><%- nombre_ciudad %>, <%- nombre_pais %></span>
														</li>
													<% } %>
												</ul>
											</li>
										</ul>
									</div>	
									<br><br>
									<div class="text-right">
										<a href="<%= window.Misc.urlFull( url_profile_proyecto ) %>" title="Ver todo" class="inst-color-secondary">Ver Proyecto </a>
									</div>
								</li>
							</ul>
						</div>
					</div>
					<div class="small-9 columns">
						<div class="panel-content">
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
