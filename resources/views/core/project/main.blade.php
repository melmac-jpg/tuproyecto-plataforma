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
		<div class="row">
			<div class="medium-12 columns">
				<h2 class="title-project-main inst-color-invert"><%- nombre_proyecto %></h2>
			</div>
		</div>
		<div class="row">
			<div class="medium-3 columns social-accounts inst-color-invert">
				<label class="inline">Comparte este proyecto:</label>
			</div>
			<div class="medium-5 columns social-accounts inst-color-invert">
				<ul class="list-social-icons-account">
					<li>
						<script type="IN/Share" data-url="<%= window.Misc.urlFull( Route.route('proyecto.proyecto', {'project': url_proyecto }) ) %>"><%= "<"+"/script>" %>
					</li>
					<li>
						<a href="https://twitter.com/share" class="twitter-share-button" data-count="none" data-text="<%= resumen_proyecto %>" data-via="redbavaria">
						</a>
					</li>
					<li>
						<div class="fb-share-button" data-href="<%= window.Misc.urlFull( Route.route('proyecto.proyecto', {'project': url_proyecto }) ) %>" data-layout="button">
						</div>
					</li>
				</ul>
			</div>
			<div class="medium-4 columns social-accounts inst-color-invert text-right">
				@if (Auth::check())
					<ul class="project-icons-list post-icons-share inst-color-invert">
						<li>
							<a href="#comment-project-form" class="anchor-to">
								<i class="fa fa-comment"></i>
								<span class="data-count data-count-comments"><%= contador_comentario %></span>
							</a>
						</li>
						<li>
							<a href="#" class="show-user-likes">
								<i class="fa fa-lightbulb-o"></i>
								<span class="data-count data-count-likes"><%= contador_like %></span>
							</a>
						</li>
					</ul>
				@endif
				<ul class="project-icons-list post-icons-follow inst-color-invert">
					@if (Auth::check())
						<li>
							<a href="#" class="data-post-share TPlikelink inst-color-invert" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}">
								{{  Lang::get('like.like') }}
							</a>
						</li>
					@endif
				</ul>
				{{-- <a class="like-project" href=""><i class="fa fa-lightbulb-o"></i>Me gusta este proyecto</a> --}}
			</div>
		</div>
		<div class="row project-image">
			<div class="medium-12 columns">
				<img src="<%= imagen_proyecto ? imagen_proyecto : 'http://static.tuproyecto.com/images/svg/no-image.svg' %>" alt="<%= nombre_proyecto %>"  title="<%= nombre_proyecto %>" />
			</div>
		</div>

		<div class="row project-data">
			<div class="medium-4 columns">
				<div class="row">
					<div class="medium-12 columns">
						<span>Proyecto creado por</span>
					</div>
				</div>
				<div class="row collapse">
					<div class="medium-3 columns">
						<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>">
							<img class="img-avatar-user" src="<%= imagen_usuario %>" alt="<%= nombre_usuario %>" />
						</a>
					</div>
					<div class="medium-9 columns data-user">
						<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="inst-color-invert nickname-user-project"><%= window.Misc.strToNickname(nickname_usuario) %></a>
						<ul class="author-project">
							<li><i class="icon icon-<%= slug_institucion %>" style="color: <%= background_body %>"></i></li>
							<li><i class="tp-icon tp-icon-cup"></i><span><%=contador_gamification %></span></li>
							<li><i class="tp-icon tp-icon-crown"></i><span><%=posicion_gamification %></span></li>
						{{--	@if (Auth::check())
								<% if(owner){ %>
									<li><a href="#" title="" class="btn-edit-profile detail-edit-project">Editar</a>
									</li>
								<% } %>
							@endif		--}}
						</ul>
					</div>
				</div>
			</div>
			<div class="medium-4 columns ultimos-logros">

			 	{{-- <div class="row">
					<div class="medium-12 columns">
						<span>Últimos logros</span>
					</div>
				</div>
				<div class="row logros">
					<div class="medium-12 columns">
						<ul class="author-project">
							<li><img src="http://placehold.it/47x47&text=1" alt=""></li>
							<li><img src="http://placehold.it/47x47&text=2" alt=""></li>
							<li><img src="http://placehold.it/47x47&text=3" alt=""></li>
							<li><img src="http://placehold.it/47x47&text=4" alt=""></li>
						</ul>
					</div>
				</div> --}}
			</div>
			<div class="medium-4 columns">
				<div class="row">
					<div class="medium-12 columns">
						<span>Conoce el proyecto en</span>
					</div>
				</div>
				<div class="row">
					<div class="medium-12 columns">
							
						<ul class="author-project">
							<li>
								<a class="<%= !facebook_proyecto ? 'disabled' : 'inst-color-invert' %>" href="<%- facebook_proyecto %>" target="_blank" title="Facebook" >
									<i class="icon icon-facebook-logo"></i>
								</a>
							</li>
							<li>
								<a class="<%= !twitter_proyecto ? 'disabled' : 'inst-color-invert' %>" href="<%= twitter_proyecto %>" target="_blank" title="Twitter" >
									<i class="icon icon-twitter-logo"></i>
								</a>
							</li>
							<li>
								<a class="<%= !linkedin_proyecto ? 'disabled' : 'inst-color-invert' %>" href="<%= linkedin_proyecto %>" target="_blank" title="Linkedin">
									<i class="icon icon-linkedin-logo-pos"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
		@if (Auth::check())
		<div id="business-submenu-filter" class="title-section text-left">
			<ul class="top-sub-nav tabs text-left inner-title-section tabs-submenu business-submenu" data-tab >
				<li class="tab-title active">
					<a href="#content-bases-project" title="Bases" class="inst-color">Bases</a>
				</li>
				<li class="tab-title">
					<a href="#content-business-project" title="Modelo de negocio" class="linkto-businessmodel inst-color">Modelo de negocio</a>
				</li>
				<li class="tab-title">
					<a href="#content-overview-project" title="Overview" class="inst-color">Overview</a>
				</li>
			</ul>
		</div>
		@endif
		<div class="row menu-andcontent">
			<div class="small-12 columns">
				<div class="tabs-content">
					<div class="content active" id="content-bases-project">
						<div class="project-content-inner">
							<div class="content">
								<h3>Resumen</h3>
						    	<p><%- resumen_proyecto %></p>
							</div>
						</div>
					</div>
					@if (Auth::check())
					<div class="content" id="content-business-project">
						<div class="row">
							<div class="medium-12 columns">
								<span class="inst-color-invert">Seleccione modelo de negocio</span>
								{!! Form::select(" codigo_modelo_negocio ", App\ModeloNegocio::getBusinessModels(), null, ['class'=>'form-control','id'=>'codigo_modelo_negocio']) !!}
							</div>
						</div>
						<!-- Render template bussines model tabs js-->
					</div>
					<div class="content" id="content-overview-project">
						<div class="project-content-inner">
							<div class="content">
								<h3>Descripción</h3>
						    	<p><%= descripcion_proyecto %></p>
							</div>
						</div>
					</div>
					@endif
				</div>
			</div>
			@if (Auth::check())
				<div class="small-12 columns">
					<div id="comment-project-form">
						{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-comment-project') ) !!}
							<fieldset>
								<div class="textarea-post wysiwyg-project-comment clearfix">
									<textarea placeholder="Deja tu comentario" required="required" name="texto_comentario" cols="50" rows="3" pattern="max_char_textarea" class="wysiwyg-single"></textarea>
									<small class="error">El campo esta vacío o tiene muy pocos caracteres</small>
									<button class="right button tiny" type="submit">Comentar</button>
								</div>
								<input type="hidden" name="codigo_proyecto" value="<%= codigo_proyecto %>" />
							</fieldset>
						{!! Form::close() !!}
					</div>
				</div>
			@else
				@include('public.unauth', array('message' => Lang::get('project.unauth.comment')))
			@endif
		</div>
		{{-- Comment Section --}}
		<div class="row">
			<div class="small-12 columns">
				<section id="container-project-detail" class="wrapper-comments-list">
				</section>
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
