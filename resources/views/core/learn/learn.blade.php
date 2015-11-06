@extends('layout.core.layout')

@section('content')

	<section id="course-wrapper">

		<div class="row">
			<div class="small-12 columns">
				<div class="navegation-bc"></div>
			</div>
		</div>

		<section id="course-content" class="course-content">
			{{-- Course dinamic content  --}}
			@yield('learn.content')
		</section>

		<div id="lecture-course">
			{{-- Render course classes templates --}}
		</div>
	</section>

	{{-- Themes Course response --}}
	<script type="text/template" id="course-course-thema-class-tpl">
		<div class="wrapper-content-course">
			<div class="row collapse full-width">
				<div class="small-12 medium-9 columns">
					<div class="flex-video widescreen vimeo">
						<iframe id="player-video-lecture" src="" width="450" height="225" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>
					</div>
				</div>
				<div class="small-12 medium-3 columns">
					<dl class="themes-course accordion-theme" data-accordion>
						<!-- Render course themes list -->
					</dl>
				</div>
			</div>
		</div>
	</script>

	{{-- Item course theme class list --}}
	<script type="text/template" id="course-theme-class-item-list-tpl">
		<a href="#course-theme-<%- codigo_tema_curso %>"><%- nombre_tema_curso %></a>
		<div id="course-theme-<%- codigo_tema_curso %>" class="content-theme">
			<p class="block-text-small dark-text"><%- objetivo_tema_curso %></p>
			<ul class="attached-list-theme">
				<% _.each(adjuntos, function(adjunto) { %>
				<li>
					<% if(adjunto.codigo_tipo_adjunto == window._tp.getTypeAttached['pdf']) { %>
					<a href="<%= adjunto.direccion_adjunto %>" title="<%- nombre_tema_curso %>" title="<%- nombre_tema_curso %>" class="link-to-theme-video">	
						<span class="thumb-icon"><i class="mdi mdi-paperclip"></i></span>
							<%= adjunto.nombre_adjunto %>
					</a>		
					<% }else { %>
						<a href="<%= Route.route('aprende.curso.tema.clase', {'type': type, 'category': url_categoria_curso, 'course': url_curso, 'theme': url_tema_curso, 'class': adjunto.url_adjunto}) %>" title="<%- nombre_tema_curso %>" title="<%- nombre_tema_curso %>" class="link-to-theme-video">
						<span class="thumb-icon"><i class="fa fa-play-circle"></i></span>
							<%= adjunto.nombre_adjunto %>
						</a>
					<% } %>		
					<span class="right icon-circle state-attached-theme <%- adjunto.state_review ? 'success' : 'secondary' %>"><i class="fa fa-check"></i></span>
				</li>
				<% }); %>
			</ul>
		</div>
	</script>
@stop
