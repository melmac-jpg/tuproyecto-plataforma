@extends('core.call.call')

@section('call.content')
	{{-- template detail view call --}}
	<script type="text/template" id="call-detail-tpl">
		<h2 id="title-call-main" class="inst-color-invert"><%- nombre_convocatoria %></h2>
		<div id="content-img-call">
			<img src="<%= imagen_convocatoria %>" alt="<%= nombre_convocatoria %>" title="<%= nombre_convocatoria %>" />
		</div>

		<div class="row">
			@if (Auth::check())
				<div class="small-12 medium-10 medium-centered columns text-right">
					<% if( (!registered || codigo_orientacion_convocatoria != 2) && opened ){ %>
						<a href="#" title="" id="link-join-call" class="button small expand" area-title="¡Participa en esta convocatoria!">Participar en esta convocatoria</a>
					<% } %>

					<% if(registered){%>
						<div data-alert class="notice-box-tp text-center <%- requirements.success ? 'success' : 'warning' %>">
							<span>
								<% if( requirements.success ) {%>
									!Ya estás participando en esta convocatoria!
								<% }else{ %>
									Tienes requisitos pendientes.
								<% }%>
							</span>
							<i class="icon-alert"></i>
						</div>
					<% }else if(!opened){ %>
						<div data-alert class="notice-box-tp text-center secondary">
							<span>Esta convocatoria está cerrada</span>
							<i class="icon-alert"></i>
						</div>
					<% } %>
				</div>
			@else
				@include('public.unauth', array('message' => Lang::get('call.unauth.comment')))
			@endif
		</div>

		<div class="row">
			<div class="small-12 columns">
				<div id="call-submenu-filter" class="title-section text-left">
					<ul class="top-sub-nav tabs text-left inner-title-section tabs-submenu" data-tab >
						<li class="tab-title<%- requirements.success !== false ? ' active' : '' %>">
							<a href="#content-description-call" title="Descripción" class="linkto- inst-color">Descripción</a>
						</li>
						<li class="tab-title">
							<a href="#content-terms-call" title="Términos" class="linkto- inst-color">Términos</a>
						</li>
						<% if (!_.isUndefined(politicas_convocatoria) && !_.isNull(politicas_convocatoria)) { %>
							<li class="tab-title">
								<a href="#content-policies-call" title="Términos" class="linkto- inst-color">Políticas</a>
							</li>
						<% } %>
						<li class="tab-title" >
							<a href="#content-stages-call" title="Cronograma" class="linkto- inst-color">Cronograma</a>
						</li>
						@if (Auth::check())
							<% if(registered){%>
								<li class="tab-title @if (Auth::check()) <%- !requirements.success ? ' active' : '' %> @endif">
									<a href="#content-requirements-call" title="Requisitos" class="linkto- inst-color">Requisitos</a>
								</li>
							<% } %>
						@endif

						<% if(documentos.length) { %>
							<li class="tab-title">
								<a href="#content-documents-call" title="Documentos" class="linkto- inst-color">Documentos</a>
							</li>
						<% } %>
					</ul>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<div class="tabs-content">
					<div class="content<%- requirements.success !== false ? ' active' : '' %>" id="content-description-call">
						<div class="call-content-inner">
							<h3 class="title-content-tabs inst-color-invert">Descripción de la convocatoria</h3>
							<%= descripcion_convocatoria %>
						</div>
					</div>

					<div class="content" id="content-terms-call">
						<div class="call-content-inner">
							<h3 class="title-content-tabs inst-color-invert">Términos de la convocatoria</h3>
							<%= terminos_convocatoria %>
						</div>
					</div>

					<% if (!_.isUndefined(politicas_convocatoria) && !_.isNull(politicas_convocatoria)) { %>
						<div class="content" id="content-policies-call">
							<div class="call-content-inner">
								<h3 class="title-content-tabs inst-color-invert">Políticas de la convocatoria</h3>
								<%= politicas_convocatoria %>
							</div>
						</div>
					<% }%>

					<div class="content" id="content-stages-call">
						<div class="call-content-inner">
							<h3 class="title-content-tabs inst-color-invert">Fases de la convocatoria</h3>
							<ul class="list-content-tabs">
								<% _.each(fases, function(fase) { %>
									<li>
										<div class="item-content-tabs">
											<label><%- fase.nombre_fase %> &middot; <span class="date-call"><%- fase.fecha_inicio_fase %> / <%- fase.fecha_fin_fase %></span></label>
											<div class="content-item-call">
												<p><%= fase.descripcion_fase %></p>
											</div>
										</div>
									</li>
								<% }); %>
							</ul>
						</div>
					</div>

					@if (Auth::check())
						<% if(registered){%>
							<div class="content @if (Auth::check()) <%- !requirements.success ? ' active' : '' %> @endif" id="content-requirements-call">
								<div class="call-content-inner">
									<h3 class="title-content-tabs inst-color-invert">Requisitos de la convocatoria</h3>
									<ul class="list-requirements-call">
										<% _.each(requirements.data, function(requirement) { %>
											<li>
												<% if( requirement.success ) { %>
													<i class="fa fa-check-square check-succes"></i>
												<% }else{ %>
													<span class="fa-stack fa-lg check-error">
														<i class="fa fa fa-square fa-stack-2x"></i>
														<i class="fa fa-times fa-stack-1x fa-inverse"></i>
													</span>
												<% } %>

												<a href="<%- requirement.redirect ? requirement.redirect : '#' %>" class="<%- requirement.success ? 'disabled' : '' %> <%- requirement.class ? requirement.class : '' %>" <% if(requirement.data){ %>data-project="<%- requirement.data %>"<% } %> target="_blank"><%- requirement.name %>
													<% if( !requirement.success ){ %>
														<span class="sub-text">(Completar)</span>
													<% } %>
												</a>

												<% if( !requirement.success ){ %>
													<ul class="sub-list-content">
														<% if( _.isObject(requirement.msg) ){ %>
															<% _.each(requirement.msg, function (field) { %>

															<li><%- field[0] %></li>

															<% }); %>
														<% }else{ %>

															<li><%- requirement.msg %></li>

														<% } %>
													</ul>
												<% } %>
											</li>
										<% }); %>
									</ul>
								</div>
							</div>
						<% }%>
					@endif

					<% if(documentos.length) { %>
						<div class="content" id="content-documents-call">
							<div class="call-content-inner">
								<h3 class="title-content-tabs inst-color-invert">Documentos de la convocatoria</h3>
								<ul class="list-content-tabs">
									<% _.each(documentos, function(documento) { %>
										<li>
											<div class="item-content-tabs">
												<a href="<%- documento.direccion_adjunto %>" title="<%- documento.nombre_adjunto %>" target="_blank">
													<%- documento.nombre_adjunto %>
												</a>
											</div>
										</li>
									<% }); %>
								</ul>
							</div>
						</div>
					<% } %>
				</div>
			</div>
		</div>
	</script>

	{{-- template call list --}}
	<script type="text/template" id="list-call-tpl">
		<div class="title-section clearfix">
			<div class="row collapse">
				<div class="small-12 columns wrap-pagination"></div>
			</div>
		</div>
		<div class="content-project-list content-call-list">
			@include('public.noresults')
			<ul id="browse-list-call" class="small-block-grid-2 medium-block-grid-3 browse-list-projects">
				<!-- Render call list -->
			</ul>
		</div>
	</script>

	<script type="text/template" id="item-call-list-tpl">
		<div class="item-project-list">
			<div class="top-item-project">
				<h4 class="left title-item-project"><%- nombre_convocatoria %></h4>
			</div>
			<div class="img-item-project">
				<% if(tipo_convocatoria === 2) { %>
					<a href="<%- url_externa_convocatoria %>" title="<%- nombre_convocatoria %>" target="_blank">
						<img src="<%- imagen_convocatoria %>" alt="<%- nombre_convocatoria %>" />
					</a>
				<% }else{ %>
					<a href="<%= Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) %>" title="<%- nombre_convocatoria %>">
						<img src="<%- imagen_convocatoria %>" alt="<%- nombre_convocatoria %>" />
					</a>
				<% } %>
			</div>
		</div>
	</script>

	{{-- form apply to project --}}
	<script type="text/template" id="call-apply-project-tpl">
		{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-call-apply-project')) !!}
			<div class="row">
				<div class="small-12 medium-8 medium-centered columns">
					<select name="codigo_proyecto" class="chosen-select" data-chosenopts="{'url':'{{ URL::route('convocatoria.proyecto.proyectos') }}','type':'setitems','data':{'codigo_convocatoria':'<%- codigo_convocatoria %>'} }" data-placeholder="Proyectos" required>
						<option value=""></option>
					</select>
				</div>
			</div>

			<div class="row">
				<div class="small-12 medium-8 medium-centered columns">
					{!! Form::submit('Participar', array('class' => 'button tiny expand')) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</script>

	{{-- form apply to group --}}
	<script type="text/template" id="call-apply-team-tpl">
		{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-call-apply-team')) !!}
			<div class="row">
				<div class="small-12 columns">
					<small class="">¿Ya tienes una empresa? <strong>Registrala.</strong></small>
				</div>
			</div>

			<div class="row">
				<div class="small-12 medium-centered columns">
					<select name="codigo_grupo" class="chosen-select" data-chosenopts="{'url':'{{ URL::route('convocatoria.grupo.equipos') }}','type':'setitems','data':{'codigo_convocatoria':'<%- codigo_convocatoria %>'} }" data-placeholder="Grupos" required>
						<option value=""></option>
					</select>
					<small>Si no tienes una empresa, <a href="{{ URL::route('equipo.create') }}" title="Crear empresa" target="_blank" class="inst-color-invert">Creala aquí.</a></small>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns text-left terms-content">
					<input type="checkbox" name="aceptacion_terminos" id="aceptacion_terminos" value="yes" required >
					<label for="aceptacion_terminos" class="label-terms">
						Acepto los términos y políticas para esta convocatoria
					</label>
					<small class="error">Para poder participar en esta convocatoria, debes aceptar los términos y políticas de la misma.</small>
				</div>
			</div>

			<div class="row save-section">
				<div class="small-12 medium-8 medium-centered columns">
					{!! Form::submit('Participar', array('class' => 'button tiny expand')) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</script>

	{{-- form apply to user --}}
	<script type="text/template" id="call-apply-user-tpl">
		{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-call-apply-user')) !!}
			<div class="row">
				<div class="small-12 medium-10 medium-centered columns text-left terms-content">
					<input type="checkbox" name="aceptacion_terminos" id="aceptacion_terminos" value="yes" required >
					<label for="aceptacion_terminos" class="label-terms">
						Acepto los términos y políticas para esta convocatoria
					</label>
					<small class="error">Para poder participar en esta convocatoria, debes aceptar los términos y políticas de la misma.</small>
				</div>
			</div>

			<div class="row">
				<div class="small-12 medium-8 medium-centered columns">
					{!! Form::submit('Participar', array('class' => 'button tiny expand')) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</script>

@stop
