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
	<script type="text/template" id="project-list-tpl">

	<div class="row">
			<div class="small-12 columns">
				<div class="panel">
					<p class="text-center">
						<strong>Felicitaciones has finalizado el registro del proyecto, una vez que finalice el plazo de inscripciones nos pondremos en contacto contigo.</strong> Deberás actualizar la información del desarrollo del tú proyecto durante el tiempo que está abierta la convocatoria (actualizar el video, imágenes, documentos, información general): 
					</p>
					<div class="row">
						<div class="small-12 medium-2 medium-centered columns">
							<a href="https://tuproyectosupport.zendesk.com/hc/es/articles/218902677" class="button small sky-blue radius btn-bold btn-shadow btn-lowerc expand" target="_blank">
								APRENDE COMO AQUÍ
							</a>
						</div>
					</div>
					<br>
					<p class="text-center">
						Tambien puedes ver tu proyecto en el siguiente enlace:
					</p>

					<div class="row">
						<div class="small-12 medium-2 medium-centered columns">
							<a href="http://disenaelcambio.fundacionterpel.org/proyecto?v=list&type=owner" class="button small sky-blue radius btn-bold btn-shadow btn-lowerc expand">
								Ver mi proyecto
							</a>
						</div>
					</div>

				</div>	
			</div>	
		</div>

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
									<div id="project-main" class="wrapper-image-edit image-area-drop">
										<img src="<%- imagen_usuario %>" alt="<%- nombre_usuario %>" title="<%- nombre_usuario %>" class="item-thumb" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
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
													<% if(owner){ %>
														<ul class="no-bullet right">
															<li>
																<a href="<%= window.Misc.urlFull(Route.route('encuesta.show', {'encuesta': 'disena-el-cambio-proyecto'})) %>" class="button small sky-blue radius btn-bold btn-shadow btn-lowerc">
																   <i class="mdi mdi-pencil"></i>
																	Editar
																</a>
															</li>
														</ul>
													<% } %>		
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
								<li class="tab-title  <%- tab=='discusiones' ? 'active' : '' %> ">
									<a href="#project-discussion" title="{{ transtp('conversations')}}" class="get-discussion-project">{{ transtp('conversations')}}</a>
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

							{{-- Content project discussion --}}
							<div class="content <%- tab=='discusiones' ? 'active' : '' %>" id="project-discussion">
								<div class="row">
									<div class="small-12 columns">
										<div class="product-img-main">
											<section id="mentoring-wrapper">
												<section id="mentoring-content" class="mentoring-content">
													<div id="container-sections-mentoring">
														<div class="content active" id="wrapper-posts-discussion">
															@if(Auth::check())
																{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-project') ) !!}
																	<div class="textarea-post-discussion clearfix">
																		<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea"></textarea>
																		<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
																		<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
																	</div>
																	<input type="hidden" name="codigo_usuario" value="<%= codigo_usuario %>" />
																{!! Form::close() !!}
															@endif
															@include('public.noresults', ['message' => 'No hay discusiones'])
															<section id="discussion-posts-wrap" class="">
																{{-- Render Tasks template --}}
															</section>
														</div>
													</div>
												</<section>
											</section>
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
			</div>
		</div>
	</script>

	{{-- section Confirm Remove Project --}}
	<script type="text/template" id="project-confirm-remove-tpl">
		<p>{{ Lang::get('project.close.confirm') }}</p>
	</script>

@stop
