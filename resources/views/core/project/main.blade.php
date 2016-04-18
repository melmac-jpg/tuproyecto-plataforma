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
								Mis emprendimientos
								<i class="right mdi mdi-clipboard-text mdi-18"></i>
							</label>
						</li>
					@endif
					{{-- <li>
						<input type="checkbox" name="type" id="type-trending" value="trending" class="check-filter filter-check" <%- type == 'trending' ? 'checked' : '' %> >
						<label for="type-trending">
							Destacados
							<i class="right mdi mdi-star mdi-18"></i>
						</label>
					</li> --}}

					<li><span class="title-side-nav text-sm">Filtrar por Categoria</span></li>
					<li>
						<input type="radio" name="category" id="category-all" value="" class="check-filter filter-radio" <%- category == '' ? 'checked' : '' %> >
						<label for="category-all">Todos</label>
					</li>
					@foreach( App\CategoriaProyecto::getCategories() as $key => $value)
						<li>
							<input type="radio" name="category" id="category-{{ $key }}" value="{{ $key }}" class="check-filter filter-radio" <%- category == '{{ $key }}' ? 'checked' : '' %> >
							<label for="category-{{ $key }}">{{ $value }}</label>
						</li>
					@endforeach

					<li><span class="title-side-nav text-sm">Filtrar por tipo</span></li>
					<li>
						<input type="radio" name="grade" id="grade-all" value="" class="check-filter filter-radio" <%- grade == '' ? 'checked' : '' %> >
						<label for="grade-all">Todas</label>
					</li>
					@foreach( App\ClaseEmprendimiento::getClasses() as $value)
						{{-- @if(in_array($value->codigo_clase_emprendimiento, [App\ClaseEmprendimiento::getClass('entrepreneurship'), App\ClaseEmprendimiento::getClass('company'), App\ClaseEmprendimiento::getClass('idea')])) --}}
							<li>
								<input type="radio" name="grade" id="grade-{{ $value->codigo_clase_emprendimiento }}" value="{{ $value->url_clase_emprendimiento }}" class="check-filter filter-radio" <%- grade == '{{ $value->url_clase_emprendimiento }}' ? 'checked' : '' %> >
								<label for="grade-{{ $value->codigo_clase_emprendimiento }}">{{ $value->nombre_clase_emprendimiento }}</label>
							</li>
						{{-- @endif	--}}
					@endforeach
				</ul>
			{!! Form::close() !!}
		</div>
	</script>

	{{-- Section Projects --}}
	<script type="text/template" id="project-list-tpl">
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
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing content medium" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown content medium" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-lg" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
		<% } %>

		<div id="wrapper-detail-project">
			{{-- header project --}}
			<div id="project-header-content" class="<%- owner ? 'editable' : '' %>">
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
								<li class="tab-title  <%- tab=='basico' ? 'active' : '' %>">
									<a href="#project-basic" title="Vista general" class="get-basic-project" aria-controls="project-basic">Vista general</a>
								</li>
								<li class="tab-title  <%- tab=='integrantes' ? 'active' : '' %>">
									<a href="#project-members" title="Integrantes" class="get-members-project" aria-controls="project-members">Integrantes</a>
								</li>
								<!--<li class="tab-title  <%- tab=='productos' ? 'active' : '' %>">
									<a href="#project-product" title="Productos" class="get-product-project" aria-controls="project-product">Productos</a>
								</li>-->
								<li class="tab-title  <%- tab=='discusiones' ? 'active' : '' %> ">
									<a href="#project-discussion" title="Conversaciones" class="get-discussion-project">Conversaciones</a>
								</li>
								<!--<li class="tab-title <%- tab=='convocatorias' ? 'active' : '' %>">
									<a href="#project-program" title="Convocatorias" class="get-program-project" aria-controls="project-program">Convocatorias</a>
								</li>-->
								<li class="tab-title  <%- tab=='documentos' ? 'active' : '' %> ">
									<a href="#project-document" title="	Documentos" class="get-documents-project">Documentos</a>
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
										<li class="clearfix">
											<div id="project-socials-container" class="text-left" >
												{{-- Render Socials Group --}}
											</div>
										</li>
										<% if(owner){ %>
											<li class="clearfix">
												<ul id="buttons-project-privacy-action" class="left no-bullet states-product-privacy">
													{{-- Render buttoms follows --}}
												</ul>
											</li>
										<% } %>
										<% if(creator){ %>
					 						<li>
												<a href="#" title="Eliminar" class="text-md gray-light-text bold-text on-remove-project">
					 								<i class="mdi mdi-delete mdi-24 gray-light vcenter"></i>
													Eliminar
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
							{{-- Content project basic --}}
							<div class="content <%- tab=='basico' ? 'active' : '' %>" id="project-basic">
								<div class="row">
									<div class="small-12 columns">

										<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
											<div id="project-description-container" class="editable-item">
												{{-- Render info description--}}
											</div>
										</div>

										<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
											<div id="project-interests-container" class="editable-item">
												<h5 class="title-panel text-left">
													<span class="field-text">Sectores de interés</span>
													<button class="edit-field-button right edit-field" data-edit-template="interests"><i class="mdi mdi-pencil"></i></button>
												</h5>
												<div class="field-editing content-form-editing">
													{{-- Render template edit form--}}
												</div>
												<div class="content-data-list content-interests-list">
													@include('public.noresults', ['message' => '<span class="edit-no-result text-dmd">Agrega sectores de interés</span>'])
													<ul class="list-info-editing list-interests-project disc text-md">
														{{-- Render views item of interests --}}
													</ul>
												</div>
											</div>
										</div>

									</div>
								</div>
							</div>

							{{-- Content project members --}}
							<div class="content <%- tab=='integrantes' ? 'active' : '' %>" id="project-members">

								<div class="row">
									<div class="small-12 columns">
										<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
											<div id="project-sponsor-container" class="editable-item">
												<h5 class="title-panel text-left">
													<span class="field-text">
														<span class="icon-circle xsmall secondary icon-16 icon-title"><i class="mdi mdi-auto-fix"></i></span>
														Aliados
													</span>
													<button class="edit-field-button right edit-field" data-edit-template="sponsors"><i class="mdi mdi-pencil"></i></button>
												</h5>
												<div class="field-editing content-form-editing">
													{{-- Render template edit form--}}
												</div>
												<div class="content-sponsor-list">
													<ul class="list-sponsor-project list-data-editing mobile-block-grid-2 tablet-block-grid-4">
														{{-- Render views item of sponsor --}}
													</ul>
												</div>
											</div>
										</div>
									</div>
								</div>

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

							{{-- Content project product --}}
							<div class="content <%- tab=='productos' ? 'active' : '' %>" id="project-product">
								<div class="row">
									<div class="small-12 columns">
										<div id="content-product-list" class="content-browse-list content-data-list h-hollow-top">
											@include('public.noresults')
											<ul id='project-product-list' class="tablet-block-grid-3 medium-block-grid-3 browse-list-mask browse-list-products">
												<!-- Render products list -->
											</ul>
										</div>
									</div>
								</div>
							</div>

							{{-- Content project program --}}
							<div class="content <%- tab=='convocatorias' ? 'active' : '' %>" id="project-program">
								<div class="row">
									<div class="small-12 columns">
										<div id="content-program-list" class="content-browse-list content-data-list h-hollow-top">
											@include('public.noresults')
											<ul id='project-program-list' class="tablet-block-grid-1 medium-block-grid-1 browse-list-mask">
												<!-- Render programs list -->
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

							{{-- Content project program --}}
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

	{{-- Image main Project template --}}
	<script type="text/template" id="main-image-project-tpl">
		<img src="<%- imagen_usuario %>" alt="<%- nombre_usuario %>" title="<%- nombre_usuario %>" class="item-thumb" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
		<% if(owner){ %>
			<button id="change-image-project" class="edit-photo change-photo small">
				<div class="edit-photo-content">
					<i class="mdi mdi-camera mdi-24 vcenter"></i>
					<span>Añadir una Imagen</span>
					<span class="editing-photo-message">Cambiar Imagen</span>
				</div>
			</button>
		<% } %>
	</script>

	{{-- Info Basic Project template --}}
	<script type="text/template" id="info-basic-project-tpl">
		<h3 class="title-detail-product-main lighter-text dark-text clean-top edit-field" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" data-options="align:right" aria-expanded="false" data-edit-template="name-project">
			<span class="field-text"><%- nombre_usuario %></span>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</h3>
	</script>

	{{-- Info summary project template --}}
	<script type="text/template" id="info-summary-project-tpl">
		<div class="content-summary-project field-for-edit edit-field clearfix" data-edit-template="summary">
			<p class="text-summary-project block-text-medium clean-bottom project-top-info-item"><%- biografia_usuario %><%= !biografia_usuario.length ? '<span class="edit-no-result text-dmd">Ingresa un resumen</span>' : '' %>
			</p>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</div>
		<div class="field-editing">
			{{-- Render template edit form--}}
		</div>
	</script>

	{{-- Info Location Project template --}}
	<script type="text/template" id="info-location-project-tpl">
		<div class="edit-field" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" data-options="align:right" aria-expanded="false" data-edit-template="location-project">
			<span class="edit-field project-top-info-item text-lg">
				<span id="project-category-edit" class="gray-light-text field-text"><em><%- nombre_categoria_proyecto %></em><%= !nombre_categoria_proyecto.length ? '<span class="edit-no-result project-top-info-item text-dmd">Categoria...</span>' : '' %></span>
				<span class="slah-separator">&frasl;</span>
				<span class="gray-light-text field-text">
					<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad)) { %>
						<i class="mdi mdi-map-marker-radius mdi-21 vcenter"></i>
						<%- nombre_ciudad %>, <%- nombre_pais %>
					<% }else { %>
						<span class="edit-no-result text-dmd">Ciudad, País</span>
					<% } %>
				</span>
			</span>
			<button class="edit-field-button vtop"><i class="mdi mdi-pencil"></i></button>
		</div>
	</script>

	{{-- Info Tags Project template--}}
	<script type="text/template" id="info-tag-project-tpl">
		<div class="edit-field" data-edit-template="tags">
			<% if(tags.length) { %>
				<ul class="tags-icon-list field-text project-top-info-item">
					<% _.each(tags.split(','), function (tag) { %>
						<li><span class="tag-item"><%- tag %></span></li>
					<% }) %>
				</ul>
			<% }else { %>
				<span class="edit-no-result project-top-info-item text-dmd">Selecciona los tags</span>
			<% } %>
			<button class="edit-field-button vtop"><i class="mdi mdi-pencil"></i></button>
		</div>
		<div class="field-editing content-form-editing">
			{{-- Render template edit form --}}
		</div>
	</script>

	{{-- Info Video Project template--}}
	<script type="text/template" id="info-video-project-tpl">
		<div class="video-content-preview wrapper-video-edit flex-video widescreen vimeo">
			<i class="icon icon-cam-video icon-placeholder"></i>
			<iframe id="video-project-preview" class="preview-video" src="<%- window.Misc.convertVideoEmbed(video_entidad,'embed') %>" scrolling="no" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>

			<% if(owner){ %>
				<button class="edit-video change-video small edit-field" data-dropdown="drop-edit-form-lg" aria-controls="drop-edit-form-lg" aria-expanded="false" data-options="align:right;" data-edit-template="video-project">
					<div class="edit-video-content">
						<i class="icon icon-cam-video icon-24 vcenter"></i>
						<span>Añadir un vídeo</span>
						<span class="editing-video-message">Cambiar vídeo</span>
					</div>
				</button>
			<% } %>
		</div>
	</script>

	{{-- Info Socials Project template--}}
	<script type="text/template" id="info-socials-project-tpl">
		<ul class="socials-project-share">
			<li>
				<a href="<%- twitter_usuario %>" title="Twitter" class="<%- twitter_usuario ? 'twitter' : 'disabled' %>" target="_blank"><i class="mdi mdi-twitter mdi-24 <%- twitter_usuario ? 'twitter' : '' %>"></i></a>
			</li>
			<li>
				<a href="<%- facebook_usuario %>" title="Facebook" class="<%- facebook_usuario ? 'facebook' : 'disabled' %>" target="_blank"><i class="mdi mdi-facebook mdi-24 <%- facebook_usuario ? 'facebook' : '' %>"></i></a>
			</li>
			<li>
				<a href="<%- linkedin_usuario %>" title="Linkedin" class="<%- linkedin_usuario ? 'linkedin' : 'disabled' %>" target="_blank"><i class="mdi mdi-linkedin mdi-24 <%- linkedin_usuario ? 'linkedin' : '' %>" ></i></a>
			</li>
		</ul>
		<button class="edit-field-button edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="socials"><i class="mdi mdi-pencil"></i></button>
	</script>

	<script type="text/template" id="info-description-project-tpl">

		<h5 class="title-panel text-left">
			<span class="field-text">Descripción general</span>
			<button class="right edit-field-button edit-field" data-edit-template="description"><i class="mdi mdi-pencil"></i></button>
		</h5>
		<div class="content-description-project field-for-edit edit-field clearfix" data-edit-template="description">
			<div class="prepared-to-edit text-md"><%= window.Misc.stripTags(descripcion_entidad) ? descripcion_entidad : '' %><%= !window.Misc.stripTags(descripcion_entidad) ? '<span class="edit-no-result text-dmd">Agrega una descripción...</span>' : '' %></div>
		</div>
		<div class="field-editing">
			{{-- Render template edit form--}}
		</div>
	</script>

	{{-- item Product list --}}
	<script type="text/template" id="project-product-item-list-tpl">
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= window.Misc.urlFull(Route.route('marketplace.show', {'marketplace': url_producto}))%>" title="<%- nombre_producto %>" class="item-thumb">
					<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= window.Misc.urlFull(Route.route('marketplace.show', {'marketplace': url_producto}))%>" title="<%- nombre_producto %>" class="item-thumb">
					<%- nombre_producto %>
				</a>
				</h5>
			</div>
			<div class="bottom-item-mask">
				<ul class="inline-list-grid align-center">
					<li class="text-left">
						<span class="dark-text bold-text">$<%- precio_producto %> </span>
					</li>
				</ul>
			</div>
		</div>
	</script>

	{{-- template item program list --}}
	<script type="text/template" id="item-program-list-tpl">
		<div class="item-wrap-list">
			<div class="row collapse col-equal-height">
				<div class="mobile-3 columns">
					<div class="top-item-list no-border">
						<% if(tipo_convocatoria === 2) { %>
							<a href="<%- url_externa_convocatoria %>" title="<%- nombre_convocatoria %>" target="_blank" class="item-thumb">
								<img src="<%- imagen_convocatoria %>" alt="<%- nombre_convocatoria %>" />
							</a>
						<% }else{ %>
							<a href="<%= Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) %>" title="<%- nombre_convocatoria %>" class="item-thumb">
								<img src="<%- imagen_convocatoria %>" alt="<%- nombre_convocatoria %>" />
							</a>
						<% } %>
					</div>
				</div>
				<div class="mobile-9 columns">
					<div class="content-item-list">
						<h5 class="dark-text bold-header is-hovered">
							<a href="<%= Route.route( 'convocatoria.convocatoria', {convocatoria: url_convocatoria}) %>" title="<%- nombre_convocatoria %>" class="dark-text is-hovered"><%- nombre_convocatoria %></a>
						</h5>
						<p class="description-program-item text-md light-text"><%- resumen_convocatoria %></p>
						<span class="text-xmd light-text thin-text">Abierto hasta el
							<span class="dark-text thin-text"><%- window.moment([fecha_cierre_convocatoria].join(' '), "DD-MM-AAAA").format("D [{{ Lang::get('app.of') }}] MMMM, YYYY") %>
							</span>
						</span>

						<div class="bottom-item-list">
							<ul class="inline-list-grid align-center">
								<li>
									<ul class="social-box-icons">
										<li>
											<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
												<i class="mdi mdi-thumb-up-outline sky-blue mdi-18 icon-btn"></i>
											</a>
										</li>
										<li><span class="text-xmd gray-light-text">&bull;</span></li>
										<li>
											<span class="text-xmd light-text">A <a href="#" class="show-user-likes text-xmd"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
										</li>
										<li><span class="text-xmd gray-light-text">&bull;</span></li>
										<li>
											<span class="text-sm">
												<span class="gray-light-text bold-text is-hovered">
													<a href="#" class="show-participants-program-list" title="Participantes">
														<i class="mdi mdi-account-multiple mdi-24 vtop secondary is-hovered"></i>
														<span class="gray-light-text bold-text is-hovered"><%- contador_inscritos %> participantes </span>
													</a>
												</span>
											</span>
										</li>

									</ul>
								</li>
								<li class="text-right">
									{{-- botones de participar en convocatoria --}}
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- section Confirm Remove Project --}}
	<script type="text/template" id="project-confirm-remove-tpl">
		<p>{{ Lang::get('project.close.confirm') }}</p>
	</script>

@stop
