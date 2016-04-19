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

	<% if(owner){ %>
		{{-- dropdown edit form --}}
		<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing content medium" aria-hidden="true">
			{{-- Render profile edit form --}}
		</div>
		<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown drop-editing content medium" aria-hidden="true">
			{{-- Render profile edit form --}}
		</div>
		<div id="drop-edit-form-lg" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
			{{-- Render profile edit form --}}
		</div>
	<% } %>
		<div class="panel-info with-title">	
			<div id="user-basic-container" class="editable-item clearfix">
				<h5 class="title-panel text-left">
					<span class="field-text">Actualización Datos</span>
				</h5>
			</div>
			<div id="profile-header-content" class="<%- owner ? 'editable' : '' %>">
				<div class="row">
					<div class="small-12 columns">
						<div class="project-basic-info">
							<div class="row">
								<div class="row col-equal-height">
									<div class="tablet-4 columns">
										<div id="user-profile-main-image" class="wrapper-image-edit image-area-drop">
											{{-- Render image template--}}
										</div>
									</div>
									<div class="tablet-8 columns">
										<div class="project-info-detail">
											<div class="row">
												<div class="mobile-12 columns">
													<div id="profile-name-container" class="editable-item">
														{{-- Render info basic --}}
													</div>

													<div id="profile-summary-container" class="editable-item">
														{{-- Render info summary--}}
													</div>

													<div id="profile-location-container" class="editable-item">
														{{-- Render info location --}}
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
				<div id="profile-basic-container" class="editable-item">
					{{-- Render info basic --}}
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
		
	
	</script>

	{{-- Templates for project --}}

	<script type="text/template" id="requirement-project">

		<% if(owner){ %>
			{{-- dropdown edit form --}}
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing content medium" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown drop-editing content medium" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-lg" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
		<% } %>
		<div class="panel-info with-title">	
			<div id="user-basic-container" class="editable-item clearfix">
				<h5 class="title-panel text-left">
					<span class="field-text">Datos Principales</span>
				</h5>
			</div>
			<div id="profile-header-content" class="<%- owner ? 'editable' : '' %>">
				<div class="row">
					<div class="small-12 columns">
						<div class="project-basic-info">
							<div class="row col-equal-height">
								<div class="tablet-4 columns">
									<div id="project-main-image" class="wrapper-image-edit image-area-drop">
										{{-- Render image template--}}
									</div>
								</div>
								<div class="tablet-8 columns">
									<div class="project-info-detail">

										<div class="row">
											<div class="mobile-12 columns">
												<div id="project-name-container" class="editable-item">
													{{-- Render info basic --}}
												</div>

												<div id="project-summary-container" class="editable-item">
													{{-- Render info summary--}}
												</div>

												<div id="project-location-container" class="editable-item">
													{{-- Render info location --}}
												</div>

												<div id="project-tag-container" class="editable-item">
													{{-- Render info tags --}}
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
			<div class="small-6 columns">
				<aside class="data-aside-left">
					<div class="sticky-aside-left">
						<div class="<%- owner ? 'editable' : '' %>">
							<div id="project-video-container" class="editable-item clearfix ">
								{{-- Render info video --}}
							</div>
						</div>
					</div>
				</aside>
			</div>
			<div class="small-6 columns">
				<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
					<div id="project-description-container" class="editable-item">
						{{-- Render info description--}}
					</div>
				</div>
			</div>
		</div>
	</script>

@stop