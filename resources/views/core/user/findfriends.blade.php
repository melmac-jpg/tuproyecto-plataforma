@extends('layout.core.layout')

@section('content')

	<section id="friends-wrapper">

		<div class="row">
			<div class="small-12 columns">
				<div class="navegation-bc"></div>
			</div>
		</div>

		<section id="friends-content" class="friends-content">
			<div class="content" id="user-contacts">
				<div class="row">
					<div class="tablet-9 tablet-left columns">
						<div id="content-contacts-list" class="content-data-list">
							@include('public.noresults')
							<div class="row">
								<div class="small-12 columns">
									<div class="panel-info with-title ">
										<ul id="friends-wrap" class="data-basic-profile tablet-block-grid-2">
											{{-- Render contacs list --}}
										</ul>
									</div>
								</div>
							</div>
						</div>	
					</div>
				</div>
			</div>
		</section>

	</section>

	{{-- Template for friends --}}
	<script type="text/template" id="find-friends-tpl">

		@if (Auth::check())
			<div class="row collapse info-user-likes">
				<div class="small-12 columns">
					<ul class="post-user-card">
						<li>
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="post-avatar" title="<%- nombre_usuario %>">
								<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>">
							</a>
						</li>
						<li>
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" title="<%- nombre_usuario %>" class="name-user dark-text">
								<%- nombre_usuario %>
							</a>
							<ul class="post-user-data">
								<li>
									<span><%- profesion_usuario %></span>
								</li>
							<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
								<li><span class="text-location light-text field-text"><%- nombre_ciudad %>, <%- nombre_pais %></span>
								</li>
							<% } %>
							</ul>
							<% if(owner){ %>
								<ul class="right list-icons-browse list-icons-project">
			 						<li>
										<a href="#" title="Eliminar Contacto" class="contacts-user-hide">
											<span class="item-icon xsmall item-icon-project"><i class="mdi mdi-delete"></i>
											</span>
										</a>
									</li>
		 						</ul>
		 					<% } %>	
						</li>
					</ul>
				</div>
			</div>
		@endif
	</script>

@stop
