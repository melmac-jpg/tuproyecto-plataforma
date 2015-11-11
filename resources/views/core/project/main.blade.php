@extends('core.project.project')

@section('project.content')
	{{-- ------------------ Project Templates JS -------------------- --}}
	{{-- Section Projects --}}
	<script type="text/template" id="project-list-tpl">
		<div id="project-submenu-filter" class="title-section text-left">
			<dl class="top-sub-nav text-left inner-title-section">
				<dd class="<%= viewShow.toLowerCase() =='todos' ? 'active':'' %>">
					<a href="<%= Route.route('proyecto.index')%>-todos" title="Todos">Todos</a>
				</dd>
				@if(Auth::check())
					<dd class="<%= viewShow.toLowerCase() =='misproyectos' ? 'active':'' %>">
						<a href="<%= Route.route('proyecto.index')%>-misproyectos" title="Mis Emprendimientos">Mis Emprendimientos</a>
					</dd>
				@endif
			</dl>
		</div>
		<div class="row collapse">
			<div class="small-12 columns wrap-pagination">
				<!-- Render Pagination-->
			</div>
		</div>
		<div class="content-project-list">
			@include('public.noresults')
			<ul class="small-block-grid-2 medium-block-grid-3 browse-list-projects">
				<!-- Render project list -->
			</ul>
		</div>
	</script>

	{{-- item Project list --}}
	<script type="text/template" id="project-item-list-tpl">
		<div class="item-project-list">
			<div class="top-item-project">
				<h4 class="left title-item-project">
					<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto',{'proyecto': url_proyecto }))%>"><%- nombre_proyecto %></a>
				</h4>
				<div class="right">
					<p><%- nombre_clase_emprendimiento %></p>	
				</div>
			</div>
			<div class="img-item-project">
				<a href="/proyecto<%= viewShow ? '-'+viewShow : '' %>/<%= url_proyecto %>" title="<%- nombre_proyecto %>" title="<%= nombre_proyecto %>">
					<img src="<%- imagen_proyecto ? imagen_proyecto : 'http://static.tuproyecto.com/images/svg/no-image.svg' %>" alt="<%- nombre_proyecto %>"  title="<%- nombre_proyecto %>" />
				</a>
			</div>
			<div class="bottom-item-project clearfix">
				<div class="row collapse">
					<div class="small-8 columns">
						<ul class="left text-center post-icons-share">
							<li>
								<span class="text-left">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
							</li>
						</ul>
					</div>
					<div class="small-4 columns">

						<ul class="small-block-grid-2 list-icons-project right">
							<% if(owner){ %>
							<li>
								<a href="#" title="Eliminar proyecto" class="on-remove-project">
									<span class="icon-circle "><i class="fa fa-trash"></i></span>
								</a>
							</li>
							<li>
								<a href="#" title="Editar" class="link-edit-project"><span class="icon-circle"><i class="fa fa-pencil"></i></span></a>
							</li>
							
							<% } %>
							{{-- <li>
								<a href="#" title="Etapa de proyecto ">
									<span class="icon-circle-o"><i class="icon icon-seed"></i></span>
								</a>
							</li> --}}
						</ul>
					</div>
				</div>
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
