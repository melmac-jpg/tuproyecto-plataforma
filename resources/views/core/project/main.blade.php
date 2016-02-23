@extends('core.project.project')

@section('project.content')
	{{-- ------------------ Project Templates JS -------------------- --}}
	<script type="text/template" id="project-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Filtrar Por...</span>
			<i class="side-nav-arrow"></i>
		</a>
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-project'))  !!}
			<ul class="side-nav-slide">
				<li class="divider"></li>
				<li>
					<input type="checkbox" name="type" id="type-owner" value="owner" class="check-filter filter-check" <%- type == 'owner' ? 'checked' : '' %> >
					<label for="type-owner">
						Mis proyectos
					</label>
				</li>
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
			</ul>
		{!! Form::close() !!}
	</script>


	{{-- Section Projects --}}
	<script type="text/template" id="project-list-tpl">

		{{-- Project trending --}}
		<div id="content-trending-project">
			<div class="row">
				<div class="small-12 columns">
					<div id="content-project-trending-list" class="content-data-list content-project-trending-list h-hollow-top">
						</br>
						<h6 class="title-block-market bold-header sky-blue"><i class="mdi mdi-star mdi-21 vbottom"></i> Destacados</h6>
						@include('public.noresults')

						<ul id='project-trending-list' class="tablet-block-grid-3 medium-block-grid-4 browse-list-mask slick-browse-project">
							<!-- Render projects Trending list -->
						</ul>
					</div>
				</div>
			</div>
		</div>

		{{-- Project last --}}
		<div id="content-last-project">
			<div class="row">
				<div class="small-12 columns">
					<div id="content-project-last-list" class="content-data-list content-project-last-list h-hollow-top">
						</br>
						<h6 class="title-block-market bold-header sky-blue"><i class="mdi mdi-clock mdi-21 vbottom"></i> Recientes </h6>
						@include('public.noresults')

						<ul id='project-last-list' class="tablet-block-grid-3 medium-block-grid-4 browse-list-mask slick-browse-project">
							<!-- Render projects Last list -->
						</ul>
					</div>
				</div>
			</div>
		</div>

		<div id="project-content-main">
			<div class="row">
				<div class="small-12 columns">
					<section>
						<div id="content-project-list" class="content-browse-list content-data-list h-hollow-top">
							</br>
							<h6 class="title-block-market bold-header sky-blue"><i class="mdi mdi-apps mdi-21 vbottom"></i> Todos</h6>
							@include('public.noresults')
							<ul class="tablet-block-grid-3 medium-block-grid-4 browse-list-mask browse-list-projects">
								<!-- Render projects list -->
							</ul>
						</div>
					</section>
				</div>
			</div>
		</div>
	</script>

	{{-- item Project list --}}
	<script type="text/template" id="project-item-list-tpl">
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_proyecto}) %>" title="<%- nombre_proyecto %>" title="<%- nombre_proyecto %>" class="item-thumb">
					<img src="<%= imagen_proyecto %>" alt="<%= nombre_proyecto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_proyecto}) %>" title="<%- nombre_proyecto %>">
						<%- nombre_proyecto %>
					</a>
				</h5>
			</div>
			<div class="bottom-item-list">
				<ul class="inline-list-grid align-center">
					<li>
						<span class="text-xmd light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
					</li>
				</ul>
			</div>
		</div>
	</script>

	{{-- item Project Trending list --}}
	<script type="text/template" id="trending-project-item-list-tpl">
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_proyecto}) %>" title="<%- nombre_proyecto %>" title="<%- nombre_proyecto %>" class="item-thumb">
					<img src="<%= imagen_proyecto %>" alt="<%= nombre_proyecto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_proyecto}) %>" title="<%- nombre_proyecto %>">
						<%- nombre_proyecto %>
					</a>
				</h5>
			</div>
			<div class="bottom-item-list">
				<ul class="inline-list-grid align-center">
					<li>
						<span class="text-xmd light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
					</li>
				</ul>
			</div>
		</div>
	</script>

	{{-- item Project Last list --}}
	<script type="text/template" id="last-project-item-list-tpl">
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_proyecto}) %>" title="<%- nombre_proyecto %>" title="<%- nombre_proyecto %>" class="item-thumb">
					<img src="<%= imagen_proyecto %>" alt="<%= nombre_proyecto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= Route.route('proyecto.proyecto', {'proyecto': url_proyecto}) %>" title="<%- nombre_proyecto %>">
						<%- nombre_proyecto %>
					</a>
				</h5>
			</div>
			<div class="bottom-item-list">
				<ul class="inline-list-grid align-center">
					<li>
						<span class="text-xmd light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
					</li>
				</ul>
			</div>
		</div>
	</script>

	{{-- Section Detail Project --}}
	<script type="text/template" id="project-detail-tpl">
		
	{{-- header project --}}
	<div class="panel-info with-title">		
		<div id="profile-header-content" class="<%- owner ? 'editable' : '' %>">
			<div class="row">
				<div class="small-12 columns">
					<div class="profile-basic-info">
						<div class="row">
							<div class="tablet-4 columns">
								<div id="profile-picture-avatar">
									<img src="<%- imagen_proyecto %>" alt="<%- nombre_proyecto %>" title="<%- nombre_proyecto %>" class="item-thumb">
								</div>
							</div>

							<div class="tablet-8 columns">
								<div class="profile-info-detail">
									<div class="row col-equal-height">
										<div class="mobile-12 columns">
											<div id="project-name-container" class="editable-item edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="name-project">
												{{-- Render info basic --}}
											</div>
											<!--<div id="project-location-container" class="editable-item clearfix">
												<span class="location-user-profile edit-field left" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location-project">
													<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad)) { %>
														<i class="mdi mdi-map-marker-radius"></i>
														<span class="text-location light-text field-text"><%- nombre_ciudad %>, <%- nombre_pais %></span>
													<% } %>
													<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
												</span>
											</div>-->

											<div id="project-location-container" class="editable-item edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location-project">
												{{-- Render info location --}}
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
											<div id="project-tag-container">	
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

	{{-- submenu tabs profile--}}
	<div class="row">
		<div class="small-12 columns">
			<div id="profile-submenu-nav">
				<div class="row">
					<div class="small-2 columns">
						<ul id="buttons-connect-user" class="stages-friendship-user left">
							{{-- Render buttoms follows --}}
						</ul>
					</div>
					<div class="small-10 columns">
						<div id="user-submenu-filter">
							<ul id="user-tabs-filter" class="tabs-sub-nav tabs tabs-route" data-tab>
								@if (Auth::check())
									<li class="tab-title  <%- tab=='productos' ? 'active' : '' %>">
										<a href="#project-product" title="Productos" class="get-product-project" aria-controls="project-product">Productos</a>
									</li>
									<li class="tab-title <%- tab=='convocatorias' ? 'active' : '' %>">
										<a href="#project-program" title="Convocatorias" class="get-program-project" aria-controls="project-program">Convocatorias</a>
									</li>
				
								@endif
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
						<ul class="list-separator no-bullet">
							<li class="clearfix">
								<div id="project-socials-container" class="left text-left" >
									<ul class="socials-project-profile">
										<li>
											<a href="<%- twitter_proyecto %>" title="Twitter" class="<%- twitter_proyecto ? 'twitter' : 'disabled' %>" target="_blank"><i class="mdi mdi-twitter mdi-18 <%- twitter_proyecto ? 'twitter' : '' %>"></i></a>
										</li>
										<li>
											<a href="<%- facebook_proyecto %>" title="Facebook" class="<%- facebook_proyecto ? 'facebook' : 'disabled' %>" target="_blank"><i class="mdi mdi-facebook mdi-18 <%- facebook_proyecto ? 'facebook' : '' %>"></i></a>
										</li>
										<li>
											<a href="<%- linkedin_proyecto %>" title="Linkedin" class="<%- linkedin_proyecto ? 'linkedin' : 'disabled' %>" target="_blank"><i class="mdi mdi-linkedin mdi-18 <%- linkedin_proyecto ? 'linkedin' : '' %>" ></i></a>
										</li>
									</ul>
									<button class="edit-field-button edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="socials"><i class="mdi mdi-pencil"></i></button>
								</div>
							</li>
						</ul>
					</div>
				</aside>
			</div>
			<div class="small-9 columns">
				<div class="tabs-content">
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


	{{-- Info Basic Project template --}}
	<script type="text/template" id="info-basic-project-tpl">
		<h3 class="title-detail-product-main lighter-text sky-blue">
			<span class="field-text"><%- nombre_proyecto %></span>
			<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
		</h3>
		<p class="dark-text"><%- window.Misc.maxLen(resumen_proyecto, 200, '') %></p>
	</script>

	{{-- Info Location Project template --}}
	<script type="text/template" id="info-location-project-tpl">
		<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad)) { %>
			<i class="mdi mdi-map-marker-radius"></i>
			<span class="text-location light-text field-text"><%- nombre_ciudad %>, <%- nombre_pais %></span>
		<% } %>
		<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
	</script>


	{{-- item Product list --}}
	<script type="text/template" id="project-product-item-list-tpl">
		<div class="item-wrap-list">
			<div class="top-item-mask no-border">
				<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>" title="<%- nombre_producto %>" class="item-thumb">
					<img src="<%= imagen_producto %>" alt="<%= nombre_producto %>">
				</a>
			</div>
			<div class="content-item-mask text-left">
				<h5 class="title-item-list">
					<a href="<%= Route.route('marketplace.show', {'marketplace': url_producto}) %>" title="<%- nombre_producto %>">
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

	{{-- Section Comment Project --}}
	<script type="text/template" id="project-comment-tpl">
		<div class="large-3 columns profile-datas-post">
			<div class="avatar-post" style="border-bottom-color: <%= background_body %>">
				<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>">
					<img src="<%= imagen_usuario %>" alt="<%= nickname_usuario %>" />
				</a>
				<h6 class="name-user-post"><%- nombre_usuario %></h6>
			</div>
			<div class="profile-post">
				<ul>
					<li class="institution-post">
						<strong><%- nombre_institucion %></strong>
					</li>
					<li><a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>"><%= window.Misc.strToNickname(nickname_usuario) %></a>
					</li>
				</ul>
			</div>
		</div>
		<div class="large-9 columns answer-post">
			<div class="inner-comment-detail inner-post-detail">
				<div class="description-wysiwyg post-answer-text"><%= texto_comentario %></div>
				<div class="row collapse share-icons">
					<div class="large-5 columns">
						<span class="date-post-published inst-color-invert"><%= time_ago %></span>
					</div>
					<div class="large-7 columns text-right">
						<ul class="comment-icons-list post-icons-follow inst-color-invert">
							@if (Auth::check())
								<li>
									<a href="#" class="data-post-share TPlikelink inst-color-invert" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}">
										{{  Lang::get('like.like') }}
									</a>
								</li>
							@endif
						</ul>
						<ul class="comment-icons-list post-icons-share inst-color-invert">
							<!-- <li>
								<a href="#"><i class="fa fa-share"></i></a>
							</li> -->
							@if (Auth::check())
								<li>
									<a href="#" class="show-user-likes">
										<i class="fa fa-lightbulb-o"></i>
										<span class="data-count data-count-likes"><%- contador_like %></span>
									</a>
								</li>
							@endif
							<!-- <li><a href="">Reportar como inapropiado</a></li> -->
						</ul>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Business model response --}}
	<script type="text/template" id="project-businessmodel-tpl">
		<% var flag = true; %>
		<div class="medium-3 columns">
			<ul class="tabs vertical project-menu" data-tab>
				<% _.each(items, function(item) { %>
					<li class="tab-title<%= flag ? ' active': ''%>">
						<a href="#panel-<%- item.codigo_pregunta_modelo_negocio %>">
							<%= item.pregunta_modelo_negocio %>
						</a>
					</li>
					<% flag = false; %>
				<% }); %>
			</ul>
		</div>
		<div class="medium-9 columns">
			<div class="tabs-content project-content-inner">
				<% flag = true; %>
			  	<% _.each(items, function(item) { %>
					<div class="content<%= flag ? ' active': ''%>" id="panel-<%- item.codigo_pregunta_modelo_negocio %>">
				  		<h3><%= item.pregunta_modelo_negocio %></h3>
				    	<p><%- item.texto_respuesta_modelo_negocio %></p>
				  	</div>
					<% flag = false; %>
				<% }); %>
			</div>
		</div>
	</script>
	
	{{-- section Confirm Remove Project --}}
	<script type="text/template" id="project-confirm-remove-tpl">
		<p>{{ Lang::get('project.close.confirm') }}</p>
	</script>
@stop
