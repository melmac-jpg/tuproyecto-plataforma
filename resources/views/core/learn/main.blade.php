@extends('core.learn.learn')

@section('learn.content')

	{{-- ------------------ Course Templates JS -------------------- --}}
	{{-- Section Courses --}}
	<script type="text/template" id="course-list-tpl">
		<div id="content-learn-courses">
			<div class="row">
				<div class="small-6 columns">
					<ul class="buttons-sub-nav">
						<li class="<%= type.toLowerCase() =='cursos' ? 'active':'' %>">
							<a href="<%= Route.route('aprende.tipo', {'type': 'cursos'}) %>" title="Cursos" class="button radius"><i class="mdi mdi-school"></i>Cursos</a>
						</li>
						{{-- <li class="<%= type.toLowerCase() =='webinars' ? 'active':'' %>">
							<a href="#" title="Mis Cursos" class="button radius">Webinars</a>
						</li> --}}
						@if(Auth::check())
						<li class="<%= type.toLowerCase() =='miscursos' ? 'active':'' %>">
							<a href="<%= Route.route('aprende.tipo', {'type': 'miscursos'}) %>" title="Mis Cursos" class="button radius"><i class="icon icon-profile-courses"></i>Mis Cursos</a>
						</li>
						@endif
					</ul>
				</div>
				<div class="small-6 columns">
					<div class="wrap-pagination">
						<!-- Render Pagination-->
					</div>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<div class="content-data-list content-course-list h-hollow-both">
						@include('public.noresults')
						<ul class="small-block-grid-3 medium-block-grid-4 large-block-grid-5 browse-list-mask browse-list-courses">
							<!-- Render course list -->
						</ul>
					</div>
					<div class="wrap-pagination">
						<!-- Render Pagination-->
					</div>
				</div>
			</div>
		</div>
	</script>
	{{-- item Course list --}}
	<script type="text/template" id="course-item-list-tpl">
		<div class="item-mask-list">
			<div class="top-item-mask">
				<% if(codigo_orientacion_curso === window.Misc.getOrientation('external')) { %>
					<a href="<%- url_externa_curso %>" title="<%- nombre_curso %>" target="_blank" class="mask-thumb">
						<img src="<%- imagen_curso %>" alt="<%- nombre_curso %>" />
					</a>
				<% }else{ %>
					<a href="<%= Route.route('aprende.categoria.curso', {'type': type, 'category': url_categoria_curso, 'course': url_curso}) %>" title="<%- nombre_curso %>" class="mask-thumb">
						<img src="<%= imagen_curso %>" alt="<%= nombre_curso %>">
					</a>
				<% } %>
			</div>
			<div class="content-item-mask text-left">
				<% if(codigo_orientacion_curso === window.Misc.getOrientation('external')) { %>
					<a href="<%- url_externa_curso %>" title="<%- nombre_curso %>" target="_blank">
						<h5 class="title-item-mask"><%- nombre_corto_curso %></h5>
					</a>
				<% }else{ %>
					<a href="<%= Route.route('aprende.categoria.curso', {'type': type, 'category': url_categoria_curso, 'course': url_curso}) %>">
						<h5 class="title-item-mask"><%- nombre_corto_curso %></h5>
					</a>
				<% } %>

			</div>
			<div class="bottom-item-mask">
				{{-- <ul class="list-info-data list-info-mask">
					<li>Patrocinador: <span class="dark-text">Carlos Perez</span></li>
					<li>Profesor: Carlos Perez</li>
				</ul> --}}
				<div class="assessment-stars">
					<ul class="list-stars-assessment">
						<li><i class="fa fa-star"></i></li>
						<li><i class="fa fa-star"></i></li>
						<li><i class="fa fa-star"></i></li>
						<li><i class="fa fa-star"></i></li>
						<li><i class="fa fa-star-o"></i></li>
					</ul>
				</div>
				<div class="foot-info-mask">
					<span class="dark-text">Gratis</span>
					<ul class="list-icons-mask list-icons-browse">
						@if(Auth::check())
							<% if(inscripcion){ %>
								<li>
									<span class="icon-circle success" title="Ya estás inscrito en este curso"><i class="fa fa-check"></i></span>
								</li>
							<% } %>
						@endif
					</ul>
				</div>
			</div>
		</div>
	</script>

	{{-- Section Detail Course --}}
	<script type="text/template" id="course-detail-tpl">
		<div class="top-detail-course h-hollow-top">
			<div class="row">
				<div class="medium-12 columns">
					<h3 class="title-course-main thin-header"><%- nombre_curso %></h3>
				</div>
			</div>

			<div class="course-details">
				<div class="row">
					<div class="medium-8 columns">
						<div class="det-course-img-wrapper">
							<img src="<%- imagen_curso %>" alt="<%- nombre_curso %>"  title="<%- nombre_curso %>" />
						</div>
						<div class="row">
							<div class="medium-6 columns">
								<% if(contador_inscritos > 0){ %>
									<span class="span-medium">
										<a href="#" title="Bases"><%- contador_inscritos %> personas</a> inscritas en este curso
									</span>
								<% } %>
							</div>
							<div class="medium-6 columns text-right">
								@if(Auth::check())
									<% if(inscripcion){ %>
										{{-- <span class="span-medium">Ya estás inscrito en este curso</span>
										<ul class="list-icons-browse">
											<li>
												<span class="icon-circle success"><i class="fa fa-check"></i></span>
											</li>
										</ul> --}}
										<span class="text-xmd">Si quieres dejar de tomar este curso haz clic <a href="#" class="on-unsubscribe-course">aquí</a></span>
									<% } %>
								@endif
							</div>
						</div>
					</div>
					<div class="medium-4 columns">
						<span class="span-large dark-text span-course">Sobre este curso:</span>
						<p class="block-text-medium"><%- descripcion_curso %></p>
						<table>
							<tr>
								<th>Categoria:</th>
								<td><%- nombre_categoria_curso %></td>
							</tr>
							<% if (!_.isUndefined(fecha_apertura_curso) && !_.isNull(fecha_apertura_curso)) { %>
								<tr>
									<th>Fecha de apertura:</th>
									<td><%- fecha_apertura_curso %></td>
								</tr>
							<% } %>

							<% if (!_.isUndefined(fecha_cierre_curso) && !_.isNull(fecha_cierre_curso)) { %>
								<tr>
									<th>Fecha finalización:</th>
									<td><%- fecha_cierre_curso %></td>
								</tr>
							<% } %>
						</table>
						<h3 class="course-price dark-text">Gratis</h3>
						<hr>
						@if(Auth::check())
							<% if(inscripcion){ %>
								<a href="<%= Route.route('aprende.contenido', { 'type': type, 'category': url_categoria_curso, 'course': url_curso }) %>" class="button purple-blue expand radius medium">Ir al curso</a>
							<% }else{ %>
								<a href="#" class="button purple-blue expand radius medium register-course">Inscribirme en este curso</a>
							<% } %>
						@endif
					</div>
				</div>
			</div>
		</div>

		<hr class="no-margin" />

		<div class="content-datail-course h-hollow-bottom">
			<div class="row">
				<div class="small-12 columns">
					<h5 class="dark-text">Temas del curso</h5>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<ul class="themes-course themes-course-detail no-bullet">
						<!-- Render course themes list -->
					</ul>
				</div>
			</div>
		</div>
	</script>

	{{-- Item detail course theme list --}}
	<script type="text/template" id="course-themes-list-tpl">
		<h6><%- nombre_tema_curso %></h6>
		<p class="course-description"><%- objetivo_tema_curso %></p>
	</script>

	{{-- Content Course response --}}
	<script type="text/template" id="course-contentcourse-tpl">
		<div class="wrapper-content-course h-hollow-both">
			<div class="row">
				<div class="medium-12 columns">
					<h2 class="title-course-main thin-header"><%- nombre_curso %></h2>
				</div>
			</div>

			<div class="row">
				<div class="small-6 columns">
					<div class="content-themes-course">
						<h5 class="dark-text">Clases del curso</h5>
						<dl class="themes-course accordion-theme" data-accordion>
							<!-- Render course themes list -->
						</dl>
					</div>
				</div>
				<div class="small-6 columns">
					<h5 class="dark-text">Discusiones</h5>
					<div data-alert class="notice-box-tp text-center secondary">
						<span>próximamente</span>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Item course theme list --}}
	<script type="text/template" id="course-theme-item-list-tpl">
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
	{{-- section Confirm Unsubscribe --}}
	<script type="text/template" id="course-confirm-unsubscribe-tpl">
		<p>{{ Lang::get('learn.unsubscribe.confirm') }}</p>
	</script>

	{{-- Themes Course response --}}
	<script type="text/template" id="course-course-theme-lecture-tpl">
		<div id="lecture-course" class="fx-main-content full-width">

			<div class="course-lecture-main fx-col-content">
				<div class="top-lecture-player">
					<div class="row full-width">
						<div class="small-6 columns">
							<ul class="left inline-list-items">
								<li>
									<a href="#" title="Vover atras">
										<i class="mdi mdi-chevron-double-left"></i>
										Volver a
									</a>
								</li>
							</ul>
						</div>
						<div class="small-6 columns">

						</div>
					</div>
				</div>
				<div id="course-lecture-video" class="">
					{{-- Render course lecture video--}}
				</div>
				<div class="bottom-lecture-player">
					<div class="row full-width">
						<div class="small-6 columns">
							<ul class="left inline-list-items controls-lecture">
								<li>
									<a href="#" title="Vover atras" class="btn-control-lecture">
										<i class="mdi mdi-skip-previous"></i>
										Clase anterior
									</a>
								</li>
							</ul>
						</div>
						<div class="small-6 columns">
							<ul class="right inline-list-items controls-lecture">
								<li>
									<a href="#" title="Vover atras" class="btn-control-lecture">
										Siguiente clase
										<i class="mdi mdi-skip-next"></i>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div id="sidemenu-course-lecture" class="sidemenu-course-lecture fx-col-right">
				<a href="#" class="hide-fx-right-btn">
					<i class="side-nav-arrow"></i>
				</a>
				<ul class="tabs" data-tab>
					<li class="tab-title active">
						<a href="#side-course-themes"><i class="mdi mdi-format-list-bulleted"></i></a>
					</li>
					<li class="tab-title">
						<a href="#side-course-attachments"><i class="mdi mdi-paperclip"></i></a>
					</li>
					<li class="tab-title">
						<a href="#side-course-notes"><i class="mdi mdi-file-document"></i></a>
					</li>
					<li class="tab-title">
						<a href="#side-course-conversations"><i class="mdi mdi-comment"></i></a>
					</li>
				</ul>
				<div class="tabs-content">
					<div class="content active" id="side-course-themes">
						<dl class="themes-course accordion-theme" data-accordion>
							{{-- Render course themes list --}}
						</dl>
					</div>
					<div class="content" id="side-course-attachments">
						<p>This is the second panel of the basic tab example. This is the second panel of the basic tab example.</p>
					</div>
					<div class="content" id="side-course-notes">
						<p>This is the third panel of the basic tab example. This is the third panel of the basic tab example.</p>
					</div>
					<div class="content" id="side-course-conversations">
						<p>This is the third panel of the basic tab example. This is the third panel of the basic tab example.</p>
					</div>
				</div>
			</div>

		</div>
	</script>
	<script type="text/template" id="course-lecture-video-tpl">

		<% if(codigo_tipo_adjunto == window._tp.getTypeAttached['flash'] || codigo_tipo_adjunto == window._tp.getTypeAttached['html']) {%>
			<iframe id="player-video-lecture" src="<%- src %>" width="450" height="225" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>
		<% }else if(codigo_tipo_adjunto == window._tp.getTypeAttached['youtube']) { %>
			<video id="player-video-lecture" class="mejs-player" controls preload="auto" width="640" height="264">
				<source type="video/youtube" src="<%- src %>" />
				<object class="" width="640" height="264" type="application/x-shockwave-flash"
					data="{!! asset('js/vendor/flashmediaelement.swf') !!}">
					<param name="movie" value="{!! asset('js/vendor/flashmediaelement.swf') !!}" />
					<param name="allowfullscreen" value="true" />
					<param name="allowScriptAccess" value="always">
					<param name="allowNetworking" value="all">
					<param name="wmode" value="opaque">
					<param name="bgcolor" value="#000000">
					<param name="flashvars" value="" />

					{{-- <img src="http://video-js.zencoder.com/oceans-clip.png" width="640" height="264" alt="Poster Image" title="No video playback capabilities." /> --}}
				</object>
			</video>
		<% }else if(codigo_tipo_adjunto == window._tp.getTypeAttached['vimeo']) { %>
			<video id="player-video-lecture" class="mejs-player" controls preload="auto" width="640" height="264">
				<source type="video/vimeo" src="<%- src %>" />
				<object class="" width="640" height="264" type="application/x-shockwave-flash"
					data="{!! asset('js/vendor/flashmediaelement.swf') !!}">
					<param name="movie" value="{!! asset('js/vendor/flashmediaelement.swf') !!}" />
					<param name="allowfullscreen" value="true" />
					<param name="allowScriptAccess" value="always">
					<param name="allowNetworking" value="all">
					<param name="wmode" value="opaque">
					<param name="bgcolor" value="#000000">
					<param name="flashvars" value="" />

					{{-- <img src="http://video-js.zencoder.com/oceans-clip.png" width="640" height="264" alt="Poster Image" title="No video playback capabilities." /> --}}
				</object>
			</video>
		<% } %>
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
						<a href="<%= adjunto.direccion_adjunto %>" title="<%- nombre_tema_curso %>" class="link-to-theme-video" data-lecture="<%- adjunto.direccion_adjunto %>">
							<span class="thumb-icon"><i class="mdi mdi-paperclip"></i></span>
								<%= adjunto.nombre_adjunto %>
						</a>
					<% }else { %>
						<a href="<%= Route.route('aprende.curso.tema.clase', {'type': type, 'category': url_categoria_curso, 'course': url_curso, 'theme': url_tema_curso, 'class': adjunto.url_adjunto}) %>" title="<%- nombre_tema_curso %>" class="link-to-theme-video" data-lecture="<%- adjunto.url_adjunto %>">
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
