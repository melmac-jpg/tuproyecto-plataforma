@extends('core.call.call')

@section('call.content')
	{{-- ------------------ Programs Templates JS -------------------- --}}
	<script type="text/template" id="apply-programs-tpl">
		<div class="row">
			<div class="small-12 columns">
				<h1>Bienvenido a la convocatoria {{ $program->nombre_convocatoria }}</h1>
			</div>	
		</div>	
		{{-- submenu navigation programs --}}
		<div class="row">
			<div class="small-12 columns">
				<div class="panel-content">	
					<div id="programs-submenu-nav">
						<div id="programs-submenu-tabs">
							<ul id="programs-tabs-filter" class="tabs-sub-nav" data-tab>
								@foreach( App\Fase::getRequirementProgram($program->codigo_convocatoria) as $requirement)
									<li class="tab-title">
										<a href="#requirement_{{ $requirement->codigo_requisito_convocatoria }}" title="{{ $requirement->nombre_requisito_convocatoria }}" aria-controls="requirement_{{ $requirement->codigo_requisito_convocatoria }}" class= "program-tabs" >{{ $requirement->nombre_requisito_convocatoria }}
										</a>
									</li>
								@endforeach                
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div id="user-profile-content">
			<div class="row">
				<div class="tabs-content">
					@foreach( App\Fase::getRequirementProgram($program->codigo_convocatoria) as $requirement)
						<div class="content clean_tab" id="requirement_{{ $requirement->codigo_requisito_convocatoria }}">
								{{-- Render view requirement--}}
						</div>
					@endforeach
				</div>
			</div>
		</div>
	</script>

	<script type="text/template" id="requirement-profile-user">
		<div class="panel-info with-title">	
			<div id="user-basic-container" class="editable-item clearfix">
				<h5 class="title-panel text-left">
					<span class="field-text">Actualización Datos</span>
				</h5>
			</div>
			<div id="profile-header-content" class="<%- owner ? 'editable' : '' %>">
				<div class="row">
					<div class="small-12 columns">
						<div class="profile-basic-info">
							<div class="row">
								<div class="tablet-12 columns">
									<div class="profile-info-detail">
										<div class="row col-equal-height">
											<div class="mobile-12 columns">
												<div id="user-name-container" class="editable-item">
													<h4 class="name-user-profile purple-blue edit-field bold-header" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="name">
														<span class="field-text"><%- [nombre_usuario, primer_apellido_usuario, segundo_apellido_usuario].join(' ') %></span>
														<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
													</h4>
												</div>

												<div id="user-location-container" class="editable-item clearfix">
													<span class="location-user-profile edit-field left" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location">
														<a href="#" class="nickname-user-profile"><%- window.Misc.strToNickname(nickname_usuario) %></a>

														<span>&frasl;</span>

														<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad)) { %>
															<span class="text-location light-text field-text"><%- nombre_ciudad %>, <%- nombre_pais %></span>
														<% } %>
														<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
													</span>
												</div>

												<% if( (!_.isUndefined(profesion_usuario) && !_.isNull(profesion_usuario) ) || owner) { %>
													<div id="user-sector-container" class="editable-item">
														<span class="sector-user-profile edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location">
															<span class="field-text"><%- profesion_usuario %></span>
															<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
														</span>
													</div>
												<% } %>

												<div id="user-biography-container" class="editable-item">
													<div class="content-description-profile field-for-edit edit-field clearfix" data-edit-template="biography">
														<p class="block-text-xmedium"><%- window.Misc.maxLen(biografia_usuario, 235) %></p>
														<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
													</div>
													<div class="field-editing">
														{{-- Render template edit form--}}
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
					<div id="user-basic-container" class="editable-item clearfix">
						<h5 class="title-panel text-left">
							<span class="field-text">Actualización Datos</span>
							<button class="edit-field-button edit-field right" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" aria-expanded="false" data-options="align:left;" data-edit-template="basic"><i class="mdi mdi-pencil"></i></button>
						</h5>
					</div>
					<ul class="data-basic-profile tablet-block-grid-2">
						<li>
							<div class="item-basic-profile">
								<span class="icon-data-basic"><i class="mdi mdi-web"></i></span>
								<em>
									<% if (!_.isUndefined(pagina_web_usuario) && !_.isNull(pagina_web_usuario) && window.Misc.isUrl(pagina_web_usuario)) { %>
										<a href="<%- pagina_web_usuario %>" target="_blank"><%- pagina_web_usuario %></a>
									<% } %>
								</em>
							</div>
						</li>
						<li>
							<div class="item-basic-profile">
								<span class="icon-data-basic"><i class="mdi mdi-cake"></i></span>
								<em><%- window.moment(fecha_nacimiento_usuario, "YYYY MM DD").format("Do MMMM") %></em>
							</div>
						</li>

						</li>
						<% if(owner) { %>
							<li>
								<div class="item-basic-profile">
									<span class="icon-data-basic"><i class="mdi mdi-email"></i></span>
									<em><%- correo_electronico %></em>
									<span class="right light-text"><i class="mdi mdi-lock"></i></span>
								</div>
							</li>
							<li>
								<div class="item-basic-profile">
									<span class="icon-data-basic"><i class="mdi mdi-home"></i></span>
									<em><%- direccion_usuario %> <%- barrio_usuario %></em>
									<span class="right light-text"><i class="mdi mdi-lock"></i></span>
								</div>
							</li>
							<li>
								<div class="item-basic-profile">
									<span class="icon-data-basic"><i class="mdi mdi-cellphone-android"></i></span>
									<em><%- movil_usuario %></em>
									<span class="right light-text"><i class="mdi mdi-lock"></i></span>
								</div>
							</li>
							<li>
								<div class="item-basic-profile">
									<span class="icon-data-basic"><i class="mdi mdi-phone"></i></span>
									<em><%- telefono_usuario %></em>
									<span class="right light-text"><i class="mdi mdi-lock"></i></span>
								</div>
							</li>
							<li>
								<div class="item-basic-profile">
									<span class="icon-data-basic"><i class="mdi mdi-gender-male-female"></i></span>
									<em><%- nombre_genero %></em>
									<span class="right light-text"><i class="mdi mdi-lock"></i></span>
								</div>
							</li>
							<li>
								<div class="item-basic-profile">
									<span class="icon-data-basic"><i class="mdi mdi-human-male-female"></i></span>
									<em><%- nombre_estado_civil %></em>
									<span class="right light-text"><i class="mdi mdi-lock"></i></span>
								</div>
							</li>
							<li>
								<div class="item-basic-profile">
									<span class="icon-data-basic"><i class="mdi mdi-account-key"></i></span>
									<em><%- identificacion_usuario %></em>
									<span class="right light-text"><i class="mdi mdi-lock"></i></span>
								</div>
							</li>
						<% } %>
					</ul>
					<% if(owner) { %>
						<br>
						<em class="text-md light-text">Los campos marcados con (<i class="mdi mdi-lock"></i>) no son visibles al público y son de uso exclusivo para programas y convocatorias.</em>
					<% } %>
				</div>
			</div>
		</div>

		@if (Auth::check())
			<div class="row">
				<div class="small-12 columns">
					<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
						<div id="user-education-container" class="editable-item">
							<h5 class="title-panel text-left">
								<span class="field-text">Educación</span>
								<button class="edit-field-button right edit-field" data-edit-template="education"><i class="mdi mdi-pencil"></i></button>
							</h5>
							<div class="field-editing content-form-editing">
								{{-- Render template edit form--}}
							</div>
							<ul class="list-info-profile list-education-profile disc text-md">
								{{-- Render views item of reason --}}
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns">
					<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
						<div id="user-reasons-container" class="editable-item">
							<h5 class="title-panel text-left">
								<span class="field-text">Razones</span>
								<button class="edit-field-button right edit-field" data-edit-template="reasons"><i class="mdi mdi-pencil"></i></button>
							</h5>
							<div class="field-editing content-form-editing">
								{{-- Render template edit form--}}
							</div>
							<ul class="list-info-profile list-reasons-profile disc text-md">
								{{-- Render views item of reason --}}
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="small-6 columns">
					<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
						<div id="user-interests-container" class="editable-item">
							<h5 class="title-panel text-left">
								<span class="field-text">Intereses</span>
								<button class="edit-field-button right edit-field" data-edit-template="interests"><i class="mdi mdi-pencil"></i></button>
							</h5>
							<div class="field-editing content-form-editing">
								{{-- Render template edit form--}}
							</div>
							<ul class="list-info-profile list-interests-profile disc text-md">
								{{-- Render views item of reason --}}
							</ul>
						</div>
					</div>
				</div>

				<div class="small-6 columns">
					<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
						<div id="user-specialities-container" class="editable-item" >
							<h5 class="title-panel text-left">
								<span class="field-text">Especialidades</span>
								<button class="edit-field-button right edit-field" data-edit-template="specialities"><i class="mdi mdi-pencil"></i></button>
							</h5>
							<div class="field-editing content-form-editing">
								{{-- Render template edit form--}}
							</div>
							<ul class="list-info-profile list-specialities-profile disc text-md">
								{{-- Render views item of reason --}}
							</ul>
						</div>
					</div>
				</div>
			</div>
		@endif
		
	<% if(owner){ %>
		{{-- dropdown edit form --}}
		<div id="drop-edit-form" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
			{{-- Render profile edit form --}}
		</div>
		<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
			{{-- Render profile edit form --}}
		</div>
	<% } %>	
	</script>

	{{-- Templates for project --}}

	<script type="text/template" id="requirement-project">
		<div class="panel-info with-title">	
			<div id="user-basic-container" class="editable-item clearfix">
				<h5 class="title-panel text-left">
					<span class="field-text">Datos Principales</span>
				</h5>
			</div>
			<div id="profile-header-content" class="<%- owner ? 'editable' : '' %>">
				<div class="row">
					<div class="tablet-2 columns">
						<div id="profile-picture-avatar">
							<img src="<%- imagen_proyecto %>" alt="<%- nombre_proyecto %>" title="<%- nombre_proyecto %>" class="image-user-profile">
						</div>
					</div>
					<div class="tablet-10 columns">
						<div class="profile-info-detail">
							<div class="row col-equal-height">
								<div class="mobile-12 columns">
									<div id="project-name-container" class="editable-item">
										<h4 class="purple-blue edit-field bold-header" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="name-project">
											<span class="field-text"><%- nombre_proyecto %></span>
											<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
										</h4>
										<div class="editable-item clearfix">
										<span><%- resumen_proyecto %> </span>
										</div>
									</div>	
									<div id="project-location-container" class="editable-item clearfix">
										<span class="location-user-profile edit-field left" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location-project">
											<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad)) { %>
												<i class="mdi mdi-map-marker-radius"></i>
												<span class="text-location light-text field-text"><%- nombre_ciudad %>, <%- nombre_pais %></span>
											<% } %>
											<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
										</span>
									</div>
									<div id="project-tag-container" class="editable-item">
										<div class="content-description-profile field-for-edit edit-field clearfix" data-edit-template="tags">
											<ul class="tags-list-post no-bullet">
												<%- tags %>
											</ul>
											<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
										</div>
										<div class="field-editing">
											{{-- Render template edit form--}}
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>	
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
					<div id="user-basic-container" class="editable-item clearfix">
						<h5 class="title-panel text-left">
							<span class="field-text">Video</span>
							<button class="edit-field-button edit-field right" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" aria-expanded="false" data-options="align:left;" data-edit-template="video-project"><i class="mdi mdi-pencil"></i></button>
						</h5>
					</div>
					
					<div class="row">
						<div class="small-12 columns">
							<div class="row">
								<div class="small-12 medium-4 columns">
									<div class="video-content-preview flex-video widescreen vimeo">
										<i class="icon icon-cam-video icon-placeholder"></i>
										<!--<i class="mdi mdi-file-video"></i>-->
										<iframe id="video-project-preview" class="preview-video" src="<%- window.Misc.convertVideoEmbed(video_proyecto,'embed') %>" scrolling="no" frameborder="0"></iframe>
									</div>
								</div>
								<div class="small-2 medium-8 columns">
									<h3><span class="field-text">Sube un video</span></h3>
									<span class="field-text">Sube o actualiza un video acerca de tu emprendimiento.</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	<% if(owner){ %>
		{{-- dropdown edit form --}}
		<div id="drop-edit-form" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
			{{-- Render profile edit form --}}
		</div>
		<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
			{{-- Render profile edit form --}}
		</div>
	<% } %>	
	</script>

@stop