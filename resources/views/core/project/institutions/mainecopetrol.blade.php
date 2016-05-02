@extends('core.project.project')

@section('project.content')
	{{-- ------------------ Project Templates JS -------------------- --}}
	{{-- projects filter menu  --}}
	<script type="text/template" id="project-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Filtrar Por...</span>
			<i class="side-nav-arrow"></i>
		</a>
		<div class="content-filters-sidemenu scroll-general-v">
			{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-project'))  !!}
				<ul class="side-nav-slide">
					<li class="divider"></li>
					@if(Auth::check())
						<li>
							<input type="checkbox" name="type" id="type-owner" value="owner" class="check-filter filter-check" <%- type == 'owner' ? 'checked' : '' %> >
							<label for="type-owner">
								{{ transtp('myprojects') }} 
								<i class="right mdi mdi-clipboard-text mdi-18"></i>
							</label>
						</li>
					@endif
				</ul>
			{!! Form::close() !!}
		</div>
	</script>

	{{-- Section Projects --}}
	<script type=" /template" id="project-list-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div id="project-content-main" class="h-hollow-top">
					<ul class="views-sub-nav">
						<li class="<%- dataFilter.v == 'list' ? 'active' : '' %>">
							<a href="<%- Route.route( 'proyecto.index', jQuery.extend({}, dataFilter, {'v': 'list'}) ) %>" title="Ver en lista" class="button xtiny radius btn-bold">
								<i class="mdi mdi-view-list"></i>
								Lista
							</a>
						</li>
						<li class="<%- dataFilter.v == 'grid' ? 'active' : '' %>">
							<a href="<%- Route.route( 'proyecto.index', jQuery.extend({}, dataFilter, {'v': 'grid'}) ) %>" title="Ver en grilla" class="button xtiny radius btn-bold">
								<i class="mdi mdi-view-grid"></i>
								Grilla
							</a>
						</li>
					</ul>
					<% if(dataFilter.v !== undefined) { %>
						<div id="content-project-list" class="content-browse-projects content-data-list">
							@include('public.noresults')
							<ul class="tablet-block-grid-<%- dataFilter.v =='grid' ? '3' : 1 %> medium-block-grid-<%- dataFilter.v =='grid' ? '4' : 1 %> browse-list-mask browse-list-projects">
								<!-- Render programs list -->
							</ul>
						</div>
					<% } %>
				</div>
			</div>
		</div>
	</script>

	{{-- item Project list --}}
	<script type="text/template" id="project-item-list-tpl">
		<div class="item-mask-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_entidad}) %>" title="<%- nombre_usuario %>" title="<%- nombre_usuario %>" class="item-thumb">
					<img src="<%= imagen_usuario %>" alt="<%= nombre_usuario %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_image') }}')">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list is-hovered">
					<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_entidad}) %>" title="<%- nombre_usuario %>">
						<%- nombre_usuario %>
					</a>
				</h5>
			</div>
			<div class="bottom-item-mask">
				<ul class="inline-list-grid align-center">
					<li>
						<ul class="social-box-icons">
							<li>
								<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
									<i class="mdi mdi-thumb-up-outline sky-blue mdi-16 icon-btn"></i>
								</a>
								<span class="text-xmd light-text">A <a href="#" class="show-user-likes text-xmd"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
							</li>
							
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</script>

	{{-- view project roster on list --}}
	<script type="text/template" id="project-roster-list-tpl">
		<div class="item-wrap-list">
			<div class="row collapse col-equal-height">
				<div class="tablet-3 columns">
					<div class="top-item-list no-border">
						<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_entidad}) %>" title="<%- nombre_usuario %>" class="item-thumb">
							<img src="<%- imagen_usuario %>" alt="<%- nombre_usuario %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_image') }}')" />
						</a>
					</div>
				</div>
				<div class="tablet-9 columns">
					<div class="content-item-list">
						<h5 class="dark-text bold-header is-hovered">
							<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_entidad}) %>" title="<%- nombre_usuario %>" class="dark-text is-hovered"><%- nombre_usuario %></a>
						</h5>
						<p class="description-project-item text-md gray-base-text"><%- window.Misc.maxLen(biografia_usuario, 450) %></p>
						<div class="bottom-item-list">
							<ul class="inline-list-grid align-center">
								<li>
									<ul class="social-box-icons">
										<li>
											<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
												<i class="mdi mdi-thumb-up-outline sky-blue mdi-18"></i>
											</a>
										</li>
										<li><span class="text-xmd gray-light-text">&bull;</span></li>
										<li>
											<span class="text-xmd light-text">A <a href="#" class="show-user-likes text-xmd"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
										</li>
									</ul>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Section Detail Project --}}
	<script type="text/template" id="project-detail-tpl">
		<% if(owner){ %>
			{{-- dropdown edit form --}}
			<div id="drop-edit-form-lg" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
		<% } %>

		<div id="wrapper-detail-project">
			{{-- header project --}}
			<div id="project-header-content" class="<%- owner ? '' : '' %>">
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
												<div id="project-tag-container" class="editable-item">
													{{-- Render info tags --}}
												</div>

												<div id="project-like-container clearfix">
													<ul class="left social-box-icons project-top-info-item">
														<li>
															<ul id="drop-liked-program" class="post-social-shared program-shared-list clearfix md-dropdown drop-strip radius" data-dropdown-content>
																<li>
																	<span class="lighter-text light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
																</li>
															</ul>
															<a href="#" class="button xtiny radius btn-shadow btn-resetc data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta" data-dropdown="drop-liked-program" aria-controls="drop-liked-program" data-options="align:top;is_hover:true;hover_timeout:500">
																<i class="mdi mdi-thumb-up-outline mdi-24 icon-btn"></i>
																<span class="data-count-likes text-md"><%- contador_like %></span>
															</a>
														</li>
														
													</ul>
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

			{{-- submenu tabs project--}}
			<div id="marketplace-submenu-nav">
				<div class="row">
					<div class="small-12 columns">
						<div id="project-submenu-tabs" class="clearfix">
							<ul id="project-tabs-filter" class="tabs-sub-nav tabs tabs-route" data-tab>
								<li class="tab-title  <%- tab=='encuestas' ? 'active' : '' %> ">
									<a href="#project-survey" title="{{ transtp('surveys') }}" class="get-surveys-project">{{ transtp('surveys') }} </a>
								</li>
								<li class="tab-title  <%- tab=='integrantes' ? 'active' : '' %>">
									<a href="#project-members" title="{{ transtp('members')}}" class="get-members-project" aria-controls="project-members">{{ transtp('members')}}</a>
								</li>
								<li class="tab-title  <%- tab=='documentos' ? 'active' : '' %> ">
									<a href="#project-document" title="{{ transtp('documents')}}" class="get-documents-project">{{ transtp('documents')}}</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			{{-- content project detail --}}
			<div id="project-detail-content">
				<div class="row">
					<div class="small-3 columns">
						<aside class="data-aside-left">
							<div class="sticky-aside-left">
								<div class="<%- owner ? 'editable' : '' %>">
									<div id="project-video-container" class="editable-item clearfix ">
										{{-- Render info video --}}
									</div>
								</div>
								<div id="project-share-container" class="panel <%- owner ? 'editable' : '' %>">
									<ul class="list-share-project list-separator">
										<% if(owner){ %>
											<li class="clearfix">
												<ul id="buttons-project-privacy-action" class="left no-bullet states-product-privacy">
													{{-- Render buttoms follows --}}
												</ul>
											</li>

											<li class="clearfix">
												@include('public.guidevideo',
													array(
													'urlvideo' => 'https://www.youtube.com/watch?v=BlXP9CKRjgI',
													'playerid' => 'playerwall',
													'title' => 'Cómo subir un video en youtube'
												)) 
												<a href="#" class="small sky-blue radius btn-bold btn-shadow btn-lowerc" data-reveal-id="videoModal">
													   <i class="mdi mdi-youtube-play"></i>
														Cómo subir un video en youtube
												</a>
											</li>
										<% } %>
									</ul>
								</div>
							</div>
						</aside>
					</div>
					<div class="small-9 columns">
						<div class="tabs-content">
							{{-- Content project survey --}}
							<div class="content <%- tab=='encuestas' ? 'active' : '' %>" id="project-survey">
								<div class="row">
									<div class="small-12 columns">
										<div id="content-survey-list" class="content-browse-list content-data-list h-hollow-top">
											@include('public.noresults')
											<ul id='project-survey-list' class="tablet-block-grid-4 medium-block-grid-4 browse-list-mask">
												<!-- Render survey list -->
											</ul>
										</div>
									</div>
								</div>
							</div>

							{{-- Content project members --}}
							<div class="content <%- tab=='integrantes' ? 'active' : '' %>" id="project-members">
								<div class="row">
									<div class="small-12 columns">
										<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
											<div id="project-members-container" class="editable-item">
												<h5 class="title-panel text-left">
													<span class="field-text">
														<span class="icon-circle xsmall secondary icon-16 icon-title"><i class="mdi mdi-lightbulb"></i></span>
														Miembros
													</span>
													<button class="edit-field-button right edit-field" data-edit-template="members"><i class="mdi mdi-pencil"></i></button>
												</h5>
												<div class="field-editing content-form-editing">
													{{-- Render template edit form--}}
												</div>
												<ul class="list-members-project tablet-block-grid-2">
													{{-- Render views item of members --}}
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>

							{{-- Content project documen --}}
							<div class="content <%- tab=='documentos' ? 'active' : '' %>" id="project-document">
								<div class="row">
									<div class="small-12 columns">
										<div class="panel-info with-title <%- owner ? '' : '' %>">
											<div id="project-documents-container" class="editable-item">
												<h5 class="title-panel text-left">
													<i class="mdi mdi-paperclip"></i> <span class="field-text">Documentos</span>
												</h5>
												<section id="wrap-documents" class="">
													{{-- Render  Documents --}}
												</section>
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

	</script>

	{{-- item Survey list --}}
	<script type="text/template" id="project-survey-item-list-tpl">
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= owner ? window.Misc.urlFull(Route.route('encuesta.show', {'encuesta': url_encuesta})) : window.Misc.urlFull(Route.route('encuesta.revision', {'encuesta': url_encuesta, 'usuario': codigo_usuario})) %>" class="item-thumb">
					<img src="<%= imagen_encuesta %>" alt="<%= nombre_encuesta %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_image') }}')">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= owner ? window.Misc.urlFull(Route.route('encuesta.show', {'encuesta': url_encuesta})) : window.Misc.urlFull(Route.route('encuesta.revision', {'encuesta': url_encuesta, 'usuario': codigo_usuario})) %>" title="<%- nombre_encuesta %>" class="item-thumb">
					<%- nombre_encuesta %>
				</a>
				</h5>
				<br>
				<% if(owner){ %>
					<a href="<%= window.Misc.urlFull(Route.route('encuesta.show', {'encuesta': url_encuesta})) %>" class=" small sky-blue radius btn-bold btn-shadow btn-lowerc">
					   <i class="mdi mdi-pencil"></i>
					   Editar
					</a>
				<% } %>		
			</div>
		</div>
	</script>

	{{-- section Confirm Remove Project --}}
	<script type="text/template" id="project-confirm-remove-tpl">
		<p>{{ Lang::get('project.close.confirm') }}</p>
	</script>

@stop
