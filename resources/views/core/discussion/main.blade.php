@extends('core.discussion.discussion')

@section('discussion.content')
	
	{{-- Section view  only Discussion --}}
	<script type="text/template" id="discussion-tpl">
		<div class="row">
			<div class="small-6 columns panel-content">
				<div class="small-12 columns">
				<div class="item-mask-list">
					<div class="content-item-mask text-left">
						Esta discusión se generó en: <a href="<%- window.Misc.urlFull( origin.url_origen ) %>"  target="_blank" title=""><span class="inst-color-secondary"><%- origin.nombre_origen %></span></a>
						</br></br>
						<% if(!_.isUndefined(origin.titulo_origen) && !_.isNull(origin.titulo_origen)) { %>
							<h6 class="bold-header"> <%- origin.titulo_origen %></h6>
						<% } %>
						<p class="title-item-list is-hovered">
							<%= origin.texto_origen %>
						</p>
					</div>
				</div>
				<hr>
					<div id="wrapper-posts-discussion">
						@include('public.noresults', ['message' => 'No hay discusiones'])
						<article class="discussion-post-box">
							<div id="discussion-posts-wrap">
								{{-- Render info Comment Discussion--}}
							</div>
						</article>	
					</div>
				</div>
			</div>
			<div class="small-6 columns">
				<p>Tienes esta discusión con</p>
				<div class="panel-content">
					<div class="content" id="participant-discussion">
						@include('public.noresults')
						<ul id="participants-discussion-wrap" class="list-separator list-ordering no-bullet">
							{{-- Render Tasks template --}}
						</ul>
					</div>
				</div>
			</div>	
		</div>
	</script>

	{{-- Participants Discussion template --}}
	<script type="text/template" id="participants-discussion-tpl">
		@if (Auth::check())
			<div class="row collapse info-user-likes">
				<div class="small-8 columns">
					<ul class="inline-list-grid no-bullet">
						<li class="has-image">
							<a href="<%= window.Misc.urlFull( url_profile ) %>" class="" title="<%- nombre_usuario %>">
								<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
							</a>
						</li>
						<li>
							<ul class="no-bullet">
								<li>
									<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="name-user dark-text">
										<h6 class="carduser-name"><%- nombre_usuario %></h6>
									</a>
								</li>
								<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
									<li><span class="light-text text-sm"><%- nombre_ciudad %>, <%- nombre_pais %></span></li>
								<% } %>
							</ul>
						</li>
					</ul>
				</div>	
				<div class="small-4 columns">
					<ul id="buttons-connect-friendship" class="stages-friendship-user right">
						{{-- Render buttoms follows --}}
					</ul>
				</div>
			</div>
		@endif
	</script>
@stop
