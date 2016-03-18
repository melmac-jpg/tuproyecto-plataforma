@extends('core.group.group')

@section('group.content')

{{-- ------------------ Group Templates JS -------------------- --}}
	<script type="text/template" id="group-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Filtrar Por...</span>
			<i class="side-nav-arrow"></i>
		</a>
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-group'))  !!}
			<ul class="side-nav-slide">
				<li class="divider"></li>
				@if(Auth::check())
					<li>
						<input type="checkbox" name="type" id="type-owner" value="owner" class="check-filter filter-check" <%- type == 'owner' ? 'checked' : '' %> >
						<label for="type-owner">
							Mis grupos
							<i class="right mdi mdi-account-multiple mdi-18"></i>
						</label>
					</li>
				@endif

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
				@foreach( App\CategoriaClaseEspacio::getCategoryClassSpace(App\ClaseEmprendimiento::getClass('group')) as $value)
					<li>
						<input type="radio" name="grade" id="grade-{{ $value->codigo_categoria_clase_espacio }}" value="{{ $value->codigo_categoria_clase_espacio }}" class="check-filter filter-radio" <%- grade == '{{ $value->codigo_categoria_clase_espacio }}' ? 'checked' : '' %> >
						<label for="grade-{{ $value->codigo_categoria_clase_espacio }}">{{ $value->nombre_categoria_clase_espacio }}</label>
					</li>
				@endforeach
			</ul>
		{!! Form::close() !!}
	</script>

	{{-- Section Groups list --}}
	<script type="text/template" id="group-list-tpl">
		<div id="group-content-main">
			<div class="row">
				<div class="small-12 columns">
					<ul class="views-sub-nav">
						<li class="<%- dataFilter.v == 'list' ? 'active' : '' %>">
							<a href="<%- Route.route( 'grupo.index', jQuery.extend({}, dataFilter, {'v': 'list'}) ) %>" title="Ver en lista" class="button xtiny radius btn-bold">
								<i class="mdi mdi-view-list"></i>
								Lista
							</a>
						</li>
						<li class="<%- dataFilter.v == 'grid' ? 'active' : '' %>">
							<a href="<%- Route.route( 'grupo.index', jQuery.extend({}, dataFilter, {'v': 'grid'}) ) %>" title="Ver en grilla" class="button xtiny radius btn-bold">
								<i class="mdi mdi-view-grid"></i>
								Grilla
							</a>
						</li>
					</ul>
					<section>
						</br>
						<% if(dataFilter.v !== undefined) { %>
							<div id="content-project-list" class="content-browse-list content-data-list h-hollow-top">
								@include('public.noresults')
								<ul class="tablet-block-grid-<%- dataFilter.v =='grid' ? '3' : 1 %> medium-block-grid-<%- dataFilter.v =='grid' ? '4' : 1 %> browse-list-mask browse-list-groups">
									<!-- Render programs list -->
								</ul>
							</div>
						<% } %>
					</section>
				</div>
			</div>
		</div>
	</script>

	{{-- item Group list --}}
	<script type="text/template" id="group-item-list-tpl">
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('grupo.grupo', {'grupo': url_proyecto}) %>" title="<%- nombre_proyecto %>" title="<%- nombre_proyecto %>" class="item-thumb">
					<img src="<%= imagen_proyecto %>" alt="<%= nombre_proyecto %>" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= Route.route('grupo.grupo', {'grupo': url_proyecto}) %>" title="<%- nombre_proyecto %>">
						<%- nombre_proyecto %>
					</a>
				</h5>
			</div>
			<div class="bottom-item-list">
				<ul class="inline-list-grid align-center">
					<li>
						<ul class="social-box-icons">
							<li>
								<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
									<i class="mdi mdi-thumb-up-outline sky-blue mdi-18 icon-btn"></i>
								</a>
								<span class="text-xmd light-text">A <a href="#" class="show-user-likes text-xmd"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</script>

	{{-- view group roster on list --}}
	<script type="text/template" id="group-roster-list-tpl">
		<div class="item-wrap-list">
			<div class="row collapse col-equal-height">
				<div class="mobile-3 columns">
					<div class="top-item-list no-border">
						<a href="<%= Route.route('grupo.grupo', {'grupo': url_proyecto}) %>" title="<%- nombre_proyecto %>" class="item-thumb">
							<img src="<%- imagen_proyecto %>" alt="<%- nombre_proyecto %>" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';"/>
						</a>
					</div>
				</div>
				<div class="mobile-9 columns">
					<div class="content-item-list">
						<h5 class="dark-text bold-header is-hovered">
							<a href="<%= Route.route('grupo.grupo', {'grupo': url_proyecto}) %>" title="<%- nombre_proyecto %>" class="dark-text is-hovered"><%- nombre_proyecto %></a>
						</h5>
						<p class="description-project-item text-md light-text"><%- window.Misc.maxLen(resumen_proyecto, 450) %></p>
						<div class="">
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
									</ul>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Section Detail Group --}}
	<script type="text/template" id="group-detail-tpl">
	<div class="panel-info with-title">
		<div id="profile-header-content" class="<%- owner ? 'editable' : '' %>">
			<div class="row">
				<div class="small-12 columns">
					<div class="profile-basic-info">
						<div class="row">
							<div class="tablet-4 columns">
								<div id="group-main-image" class="wrapper-image-edit image-area-drop">
									{{-- Render image template--}}
								</div>
							</div>
							<div class="tablet-8 columns">
								<div class="profile-info-detail">
									<div class="row col-equal-height">
										<div class="mobile-12 columns">
											<div id="group-name-container" class="editable-item edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="name-project">
												{{-- Render info basic --}}
											</div>
											</br>
											<div id="group-location-container" class="editable-item edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location-project">
												{{-- Render info location --}}
											</div>
											</br>
											</br>
											<div id="group-tag-container" class="editable-item">
												{{-- Render info tags --}}
											</div>
											</br>
											<div id="project-like-container">
												<ul class="left social-box-icons">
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
											</br>
											<div class="bottom-item-mask right no-bullet">
												<ul class="right no-bullet">
							 						<% if(owner){ %>
								 						<li>
															<a href="#" title="Editar" class="button small sky-blue radius btn-bold btn-shadow btn-lowerc link-edit-project ">Editar
															</a>
														</li>
													<% } %>
													<li >
														<ul id="buttons-group-join-action" class="no-bullet left states-product-browse">
															{{-- Render buttoms --}}
														</ul>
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
	</div>

	{{-- submenu tabs project--}}
	<div class="row">
		<div class="small-12 columns">
			<div id="profile-submenu-nav">
				<div class="row">
					<div class="small-12 columns">
						<div id="user-submenu-filter">
							<ul id="user-tabs-filter" class="tabs-sub-nav tabs tabs-route" data-tab>
								<li class="tab-title  <%- tab=='basico' ? 'active' : '' %>">
									<a href="#group-basic" title="Vista general" class="get-basic-group" aria-controls="group-basic">Vista general</a>
								</li>
								<li class="tab-title  <%- tab=='integrantes' ? 'active' : '' %>">
									<a href="#group-members" title="Integrantes" class="get-members-group" aria-controls="group-members">Integrantes</a>
								</li>
								<li class="tab-title  <%- tab=='discusiones' ? 'active' : '' %> ">
									<a href="#group-discussion" title="Conversaciones" class="get-discussion-group">Conversaciones</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	{{-- content profile --}}
	<div id="project-profile-content">
		<div class="row">
			<div class="small-3 columns">
				<aside class="data-aside data-aside-left">
					<div id="profile-settings" class="inner-data-side sticky-aside panel-info with-title <%- owner ? 'editable' : '' %>">
						<div id="group-video-container" class="editable-item clearfix">
							{{-- Render info video --}}
						</div>
					</div>
				</aside>
				<aside class="data-aside data-aside-left">
					<div id="profile-settings" class="inner-data-side sticky-aside panel-info with-title <%- owner ? 'editable' : '' %>">
						<ul class="list-separator no-bullet">
							<li class="clearfix">
								<div id="group-socials-container" class="left text-left" >
									{{-- Render Socials Group --}}
								</div>
							</li>
						</ul>
						</br>
						<div class="bottom-item-mask">
							<ul class="inline-list-grid align-center">
								<% if(owner){ %>
									<li >
										<ul id="buttons-project-privacy-action" class="no-bullet left states-product-browse">
											{{-- Render buttoms follows --}}
										</ul>
									</li>
								<% } %>
							</ul>
						</div>
					</div>
				</aside>
			</div>
			<div class="small-9 columns">
				<div class="tabs-content">
					</br>
					{{-- Content project basic --}}
					<div class="content <%- tab=='basico' ? 'active' : '' %>" id="group-basic">
						<div class="row">
							<div class="small-12 columns">

								<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
									<div id="group-summary-container" class="editable-item" >
										{{-- Render info summary--}}
									</div>
								</div>

								<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
									<div id="group-interests-container" class="editable-item">
										<h5 class="title-panel text-left">
											<span class="field-text">Sectores de interés</span>
											<button class="edit-field-button right edit-field" data-edit-template="interests"><i class="mdi mdi-pencil"></i></button>
										</h5>
										<div class="field-editing content-form-editing">
											{{-- Render template edit form--}}
										</div>
										<ul class="list-info-project list-interests-project disc text-md">
											{{-- Render views item of interests --}}
										</ul>
									</div>
								</div>

								<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
									<div id="group-description-container" class="editable-item">
										{{-- Render info description--}}
									</div>
								</div>
							</div>
						</div>
					</div>

					{{-- Content group members --}}
					<div class="content <%- tab=='integrantes' ? 'active' : '' %>" id="group-members">
						<div class="row">
							<div class="small-12 columns">
								<% if( orientacion_clase_espacio == window._tp.getOrientationSpace.user) { %>
									<div class="panel-info with-title">
										<div id="project-members-container" class="editable-item">
											<h5 class="title-panel text-left">
												<i class="mdi mdi-lightbulb"></i> <span class="field-text">Miembros</span>
											</h5>
											<ul class="list-members-group tablet-block-grid-2">
												{{-- Render views item of members --}}
											</ul>
										</div>
									</div>
								<% } else if(orientacion_clase_espacio == window._tp.getOrientationSpace.project){ %>		
									<div id="content-cluster-list" class="content-browse-list content-data-list h-hollow-top">
										@include('public.noresults')
										<ul id='project-cluster-list' class="tablet-block-grid-3 medium-block-grid-3 browse-list-mask browse-list-clusters">
											
										</ul>
									</div>
								<% } %>	
							</div>
						</div>
					</div>

					{{-- Content group discussion --}}
					<div class="content <%- tab=='discusiones' ? 'active' : '' %>" id="group-discussion">
						<div class="row">
							<div class="small-12 columns">
								<div class="product-img-main">
									<section id="mentoring-wrapper">
										<section id="mentoring-content" class="mentoring-content">
											<div id="container-sections-mentoring">
												<div class="content active" id="wrapper-posts-discussion">
													{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-project') ) !!}
														<div class="textarea-post-discussion clearfix">
															<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea"></textarea>
															<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
															<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
														</div>
														<input type="hidden" name="codigo_proyecto" value="<%= codigo_proyecto %>" />
													{!! Form::close() !!}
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

	{{-- Image main Project template --}}
	<script type="text/template" id="main-image-group-tpl">
		<img src="<%- imagen_proyecto %>" alt="<%- nombre_proyecto %>" title="<%- nombre_proyecto %>" class="item-thumb" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
		<% if(owner){ %>
			<button id="change-image-group" class="edit-photo change-photo small">
				<div class="edit-photo-content">
					<i class="mdi mdi-camera mdi-24 vcenter"></i>
					<span>Añadir una Imagen</span>
					<span class="editing-photo-message">Cambiar Imagen</span>
				</div>
			</button>
		<% } %>
	</script>

	{{-- Info Basic Group template --}}
	<script type="text/template" id="info-basic-group-tpl">
		<h3 class="title-detail-product-main lighter-text sky-blue">
			<span class="field-text"><%- nombre_proyecto %></span>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</h3>
	</script>

	{{-- Info Location Group template --}}
	<script type="text/template" id="info-location-group-tpl">
		<p class="dark-text"><%- nombre_categoria_proyecto %></p>
		<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad)) { %>
			<i class="mdi mdi-map-marker-radius"></i>
			<span class="text-location light-text field-text"><%- nombre_ciudad %>, <%- nombre_pais %></span>
		<% } %>
		<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
	</script>

	{{-- Info Tags Group template--}}
	<script type="text/template" id="info-tag-group-tpl">
		<div class="edit-field clearfix" data-edit-template="tags">
			<ul class="tags-list-post no-bullet">
				<%- tags %>
			</ul>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</div>
		<div class="field-editing">
			{{-- Render template edit form--}}
		</div>
	</script>

	{{-- Info Video Group template--}}
	<script type="text/template" id="info-video-group-tpl">
		<h5 class="title-panel text-left">
			<span class="field-text">Video</span>
			<button class="edit-field-button edit-field right" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" aria-expanded="false" data-options="align:left;" data-edit-template="video-project"><i class="mdi mdi-pencil"></i></button>
		</h5>

		</br></br>
		<div class="row">
			<div class="small-12 columns">
				<div class="row">
					<div class="small-12 columns">
						<div class="video-content-preview flex-video widescreen vimeo">
							<i class="icon icon-cam-video icon-placeholder"></i>
							<!--<i class="mdi mdi-file-video"></i>-->
							<iframe id="video-project-preview" class="preview-video" src="<%- window.Misc.convertVideoEmbed(video_proyecto,'embed') %>" scrolling="no" frameborder="0"></iframe>
						</div>
					</div>
				</div>
			</div>
		</div
	</script>

	{{-- Info Summary Group template--}}
	<script type="text/template" id="info-summary-group-tpl">
		<h5 class="title-panel text-left">
			<span class="field-text">Resumen</span>
			<button class="edit-field-button right edit-field" data-edit-template="summary"><i class="mdi mdi-pencil"></i></button>
		</h5>
		<div class="content-summary-project  edit-field clearfix" data-edit-template="summary">
			<p class="text-md"><%- resumen_proyecto %></p>
		</div>
		<div class="field-editing">
			{{-- Render template edit form--}}
		</div>
	</script>

	{{-- Info Description Group template--}}
	<script type="text/template" id="info-description-group-tpl">

		<div class="content-description-project edit-field clearfix" data-edit-template="description">
			<h5 class="title-panel text-left">
				<span class="field-text">Descripción General</span>
				<button class="right edit-field-button"><i class="mdi mdi-pencil"></i></button>
			</h5>
			<p class="block-text-xmedium">
				<% if(!_.isUndefined(descripcion_proyecto) && !_.isNull(descripcion_proyecto)) { %>
					<%= descripcion_proyecto %>
				<% }%>
			</p>
		</div>
		<div class="field-editing">
		{{-- Render template edit form--}}
		</div>
	</script>

	{{-- Info Socials Group template--}}
	<script type="text/template" id="info-socials-group-tpl">
		<ul class="socials-project-profile">
			<li>
				<a href="<%- twitter_proyecto %>" title="Twitter" class="<%- twitter_proyecto ? 'twitter' : 'disabled' %>" target="_blank"><i class="mdi mdi-twitter mdi-18 <%- twitter_proyecto ? 'twitter' : '' %>"></i></a>

				<a href="<%- facebook_proyecto %>" title="Facebook" class="<%- facebook_proyecto ? 'facebook' : 'disabled' %>" target="_blank"><i class="mdi mdi-facebook mdi-18 <%- facebook_proyecto ? 'facebook' : '' %>"></i></a>

				<a href="<%- linkedin_proyecto %>" title="Linkedin" class="<%- linkedin_proyecto ? 'linkedin' : 'disabled' %>" target="_blank"><i class="mdi mdi-linkedin mdi-18 <%- linkedin_proyecto ? 'linkedin' : '' %>" ></i></a>

				<button class="edit-field-button edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="socials"><i class="mdi mdi-pencil"></i></button>
			</li>
		</ul>
	</script>

	<script type="text/template" id="member-item-group-tpl">
		<div class="row valign-middle">
			<div class="small-9 columns">
				<ul class="inline-list-grid pending-user-card align-top no-bullet">
					<li class="has-image">
						<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="post-avatar" title="<%- nombre_usuario %>">
							<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
						</a>
					</li>
					<li>
						<ul class="no-bullet">
							<li>
								<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" title="<%- nombre_usuario %>" class="name-user text-md">
									<%- [nombre_usuario, primer_apellido_usuario, segundo_apellido_usuario].join(' ') %>
								</a>
							</li>
							<li>
								<span class="light-text text-sm">
									<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
										<span><%- nombre_ciudad %>, <%- nombre_pais %></span><span class="vertical-separator">&VerticalSeparator;</span>
									<% } %>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
									</a>
								</span>
							</li>
							<li>
								<% if(owner){ %>
									<% if(!ownerlist){ %>
										<a href="#" title="Borrar" class="remove-member">&#215;</a>
									<% } %>
								<% } %>
							</li>
						</ul>
					</li>

				</ul>
			</div>
		</div>
	</script>

	{{-- item Project Cluster list --}}
	<script type="text/template" id="project-cluster-item-list-tpl">
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= window.Misc.urlFull(Route.route('proyecto.proyecto', {'proyecto': url_proyecto}))%>" title="<%- nombre_proyecto %>" class="item-thumb">
					<img src="<%= imagen_proyecto %>" alt="<%= nombre_proyecto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= window.Misc.urlFull(Route.route('proyecto.proyecto', {'proyecto': url_proyecto}))%>" title="<%- nombre_proyecto %>" class="item-thumb">
					<%- nombre_proyecto %>
				</a>
				</h5>
			</div>
		</div>
	</script>

	@if (Auth::check())
		{{-- form apply to project --}}
		<script type="text/template" id="group-join-company-tpl">
			<div class="program-participation">
				<div class="row">
					<div class="small-12 columns">
						<div class="wrap-icon-program text-center">
							<span class="program-circle circle-reflex-bottom">
								<i class="mdi mdi-bullhorn"></i>
							</span>
						</div>
					</div>
				</div>

				{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-group-join-company')) !!}
					<div class="row">
						<div class="small-12 columns">
							{!! Form::select('codigo_proyecto', ['' => 'Selecciona un emprendimiento o una empresa'] + App\Proyecto::getProyectsUser(), '', [
									'class' => 'chosen-select',
									'required' => 'required',
									'data-placeholder' => 'Selecciona un emprendimiento o una empresa.',
									'placeholder' => 'Selecciona un emprendimiento o una empresa.'
								])
							!!}
						</div>
					</div>

					<div class="row">
						<div class="small-12 columns text-center">
							<dl class="definition-info-participation">
								<dd>
									<p class="thin-text text-center">Para unirte a este grupo debes elegir una empresa creados anteriormente. Si no has creado una empresa, puedes hacerlo aquí:</p>
								</dd>
								<dd>
									<div class="row">
										<div class="tablet-12 columns text-center">
											<a href="#" id="company" class="create-form text-md sky-blue-text">
												<i class="mdi mdi-briefcase mdi-18 vcenter"></i>
												<span>Crear empresa</span>
											</a>
										</div>
									</div>
								</dd>
								<dd>
									<div class="row">
										<div class="small-12 columns">
											{!! Form::submit('Unirme', ['class' => 'button medium expand sky-blue btn-shadow radius']) !!}
										</div>
									</div>
								</dd>
							</dl>
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</script>
	@endif
@stop
