@eeextends('core.learn.learn')

@section('learn.content')

	{{-- ------------------ Course Templates JS -------------------- --}}
	<script type="text/template" id="learn-sidemenu-filter-tpl">
		<div class="wrapper-side-nav radius sticky-side-nav">
			<a href="#" class="toggle-slide-collapse button-collapse hide-for-tablet-up" data-activates="slide-out">
				<i class="mdi mdi-filter mdi-21 vcenter gray-base"></i>
				<span class="title-side-nav text-sm">Filtrar</span>
			</a>
			<a href="#" class="toggle-slide-drop show-for-tablet-up">
				<i class="mdi mdi-filter mdi-21 vcenter gray-base"></i>
				<span class="title-side-nav text-sm">Filtrar el contenido</span>
			</a>

			<div id="slide-out" class="content-filters-sidemenu scroll-general-v">
				<ul class="side-nav-slide">
					<li class="<%- category == '' ? 'active' : '' %>" >
						<a href="<%= Route.route('aprende.tipo', {'type': type}) %>" title="Todas" class="mask-thumb">Todas</a>
					</li>
					@foreach( App\CategoriaCurso::getCategoriesCourse() as $category)
						<li class="<%- category == '{{ $category->url_categoria_curso }}' ? 'active' : '' %>" >
							<a href="<%= Route.route( 'aprende.categoria' , { 'type': type, 'category': '{{ $category->url_categoria_curso }}' }) %>" title="{{ $category->nombre_categoria_curso }}">{{ $category->nombre_categoria_curso }}</a>
						</li>
					@endforeach
				</ul>
			</div>
		</div>
	</script>

	{{-- Section Courses --}}
	<script type="text/template" id="course-main-tpl">

		{{-- course content main --}}
		<div id="learn-content-main">

            <!-- module navigation -->
            <div id="learn-menu-nav" class="wrapper-module-menu-section inst-bgcolor-secondary show-for-large-up">
                <div class="row">
                    <div class="small-12 columns">
                        <ul id="learn-tabs-filter" class="learn-submenu-tabs tabs-sub-nav-alt tabs tabs-route text-right" data-tab data-tab-init="is_hover:false">

                            <li class="tab-title <%- type == 'principal' ? 'active' : '' %>">
                                <a href="<%- Route.route('aprende.index')%>" title="Principal" aria-controls="principal-curso">Aprende</a>
                            </li>

                            <li class="tab-title <%- type == 'cursos' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'cursos'})%>" title="{{transtp('learn.type.courses')}}" aria-controls="courses">{{transtp('learn.type.courses')}}</a>
							</li>

							<li class="tab-title <%- type == 'webinars' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'webinars' })%>" title="{{transtp('learn.type.webinars')}}" aria-controls="webinars">{{transtp('learn.type.webinars')}}</a>
							</li>

							<li class="tab-title <%- type == 'conferencias' ? 'active' : '' %>">
								<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="{{transtp('learn.type.conferences')}}" aria-controls="conferencias">{{transtp('learn.type.conferences')}}</a>
							</li>

                            @if(Auth::check())
								<li class="tab-title <%- type == 'micontenido' ? 'active' : '' %>">
									<a class="mdi mdi-school vcenter tab-icon-left" href="<%- Route.route('aprende.tipo', { 'type': 'micontenido' })%>" title="Mi contenido" aria-controls="micontenido">Mi contenido</a>
								</li>
							@endif
                        </ul>
                    </div>
                </div>
            </div>

            <!-- module responsive navigation -->
            <div id="module-responsive-nav-bar" class="wrapper-module-responsive-nav hide-for-large-up inst-bgcolor-secondary">
                <div class="row collapse">
                    <div class="small-12 columns">
                        <dl class="sub-nav">
                            <button data-dropdown="drop-main-menu" aria-controls="drop-main-menu" aria-expanded="false" class="button dropdown right">Aprende<i class="mdi mdi-chevron-down mdi-18 gutter-left vcenter"></i></button>
                            <ul id="drop-main-menu" data-dropdown-content class="f-dropdown dropdown-main inst-bgcolor-secondary" aria-hidden="true">
                                <li class="<%- type == 'principal' ? 'active' : '' %>">
                                    <a href="<%- Route.route('aprende.index')%>" title="Principal" aria-controls="principal-curso">Principal</a>
                                </li>

                                <li class="<%- type == 'cursos' ? 'active' : '' %>">
                                    <a href="<%- Route.route('aprende.tipo', { 'type': 'cursos'})%>" title="{{transtp('learn.type.courses')}}" aria-controls="courses">{{transtp('learn.type.courses')}}</a>
                                </li>

                                <li class="<%- type == 'webinars' ? 'active' : '' %>">
								    <a href="<%- Route.route('aprende.tipo', { 'type': 'webinars' })%>" title="{{transtp('learn.type.webinars')}}" aria-controls="webinars">{{transtp('learn.type.webinars')}}</a>
                                </li>

                                <li class="<%- type == 'conferencias' ? 'active' : '' %>">
                                    <a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="{{transtp('learn.type.conferences')}}" aria-controls="conferencias">{{transtp('learn.type.conferences')}}</a>
                                </li>

                                @if(Auth::check())
                                    <li class="<%- type == 'micontenido' ? 'active' : '' %>">
                                        <a class="mdi mdi-school vcenter tab-icon-left" href="<%- Route.route('aprende.tipo', { 'type': 'micontenido' })%>" title="Mi contenido" aria-controls="micontenido">Mi contenido</a>
                                    </li>
                                @endif
                            </ul>
                        </dl>
                    </div>
                </div>
            </div>

			<div id="learn-inner-content" class="section-inner-content">
				<div class="row mobile-collapse tablet-uncollapse">
					<div class="small-12 columns">

						<div class="fx-main-content">
							<!-- div class="fx-col-left">
								<div id="wrapper-filter-bar" class="sticky-filter-top">
									<div id="side-menu-filter" class="filter-side-nav-left">
									</div>
								</div>
							</div -->

							<div class="fx-col-content">
								<div class="tabs-content section-content-learn">
									<section class="content <%- $.inArray(type,['principal']) != -1 ? 'active' : '' %>" id="principal-curso">
										<div class="row">
											<div class="small-12 columns">
												<div id="contentnav-course-list" class="content-browse-list content-data-list h-hollow-top">
													<h4 class="lighter-header gray-dark-text">{{transtp('learn.type.courses')}}</h4>
													@include('public.noresults', ['message' => 'No hay resultados'])
													<ul id='course-content-list' class="browse-list-learn mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 medium-block-grid-4 xxlarge-block-grid-5 browse-list-mask responsive-browse">
														<!-- Render courses list -->
													</ul>
													<div class="text-right">
														<a href="<%- Route.route('aprende.tipo', { 'type': 'cursos'})%>" title="Ver todo" class="inst-color-secondary">Ver todo</a>
													</div>
												</div>
												<div id="contentnav-webinar-list" class="content-browse-list content-data-list h-hollow-top">
													<h4 class="lighter-header gray-dark-text">{{transtp('learn.type.webinars')}}</h4>
													@include('public.noresults', ['message' => 'No hay resultados'])
													<ul id='webinar-content-list' class="browse-list-learn mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 medium-block-grid-4 xxlarge-block-grid-5 browse-list-mask responsive-browse">
														<!-- Render webinars list -->
													</ul>
													<div class="text-right">
														<a href="<%- Route.route('aprende.tipo', { 'type': 'webinars' })%>" title="Ver todo" class="inst-color-secondary">Ver todo</a>
													</div>
												</div>
												<div id="contentnav-lecture-list" class="content-browse-list content-data-list h-hollow-top">
													<h4 class="lighter-header gray-dark-text">{{transtp('learn.type.conferences')}}</h4>
													@include('public.noresults', ['message' => 'No hay resultados'])
													<ul id='lecture-content-list' class="browse-list-learn mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 medium-block-grid-4 xxlarge-block-grid-5 browse-list-mask responsive-browse">
														<!-- Render lecture list -->
													</ul>
													<div class="text-right">
														<a href="<%- Route.route('aprende.tipo', { 'type': 'conferencias' })%>" title="Ver todo" class="inst-color-secondary">Ver todo</a>
													</div>
												</div>
											</div>
										</div>
									</section>

									<section  id="content-section-courses" class="content <%- $.inArray(type,['cursos']) != -1 ? 'active' : '' %>" id="courses">
										<div class="row">
											<div class="small-12 columns">
												<div class="content-data-list content-course-list">
													@include('public.noresults', ['message' => 'No hay resultados'])
													<ul id='browse-list-courses' class="browse-list-learn mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 medium-block-grid-4 xxlarge-block-grid-5 browse-list-mask browse-list-courses responsive-browse">
														<!-- Render courses list -->
													</ul>
												</div>
											</div>
										</div>
									</section>

									<section  id="content-section-webinars" class="content <%- $.inArray(type,['webinars']) != -1 ? 'active' : '' %>" id="webinars">
										<div class="row">
											<div class="small-12 columns">
												<div class="content-data-list content-course-list h-hollow-both">
													@include('public.noresults', ['message' => 'No hay resultados'])
													<ul id='browse-list-webinars' class="browse-list-learn mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 medium-block-grid-4 xxlarge-block-grid-5 browse-list-mask browse-list-webinars responsive-browse">
														<!-- Render webinars list -->
													</ul>
												</div>
											</div>
										</div>
									</section>

									<section  id="content-section-lectures" class="content <%- $.inArray(type,['conferencias']) != -1 ? 'active' : '' %>" id="conferencias">
										<div class="row">
											<div class="small-12 columns">
												<div class="content-data-list content-course-list h-hollow-both">
													@include('public.noresults', ['message' => 'No hay resultados'])
													<ul id='browse-list-conferencias' class="browse-list-learn mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 medium-block-grid-4 xxlarge-block-grid-5 browse-list-mask browse-list-conferencias responsive-browse">
														<!-- Render lectures list -->
													</ul>
												</div>
											</div>
										</div>
									</section>

									@if(Auth::check())
										<section id="content-section-mycourses" class="content <%- $.inArray(type,['micontenido']) != -1 ? 'active' : '' %>" id="micontenido">
											<div class="row">
												<div class="small-12 columns">
													<div class="content-data-list content-course-list h-hollow-both">
														@include('public.noresults', ['message' => 'No hay resultados'])
														<ul id='browse-list-mycourses' class="browse-list-learn mobile-block-grid-1 small-block-grid-2 tablet-block-grid-3 medium-block-grid-4 xxlarge-block-grid-5 browse-list-mask browse-list-mycourses responsive-browse">
															<!-- Render micontenido list -->
														</ul>
													</div>
												</div>
											</div>
										</section>
									@endif
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>

	</script>

	{{-- item Course Browse list --}}
	<script type="text/template" id="browse-course-item-tpl">
		<div class="item-wrap-list radius">
			<div class="top-item-list no-border">
				<% if(codigo_orientacion_curso === window.Misc.getOrientation('external')) { %>
					<a href="<%- url_externa_curso %>" title="<%- nombre_curso %>" target="_blank" class="mask-thumb">
						<img src="<%- imagen_curso %>" alt="<%- nombre_curso %>" onerror="imageDefault(this,'{{ config('tuproyecto.no_project_image') }}')" />
					</a>
				<% }else{ %>
					<a href="<%= Route.route( inscripcion ? 'aprende.contenido' : 'aprende.categoria.curso' , { 'type': url_tipo_curso, 'category': url_categoria_curso, 'course': url_curso }) %>" title="<%- nombre_curso %>" class="mask-thumb">
						<img src="<%= imagen_curso %>" alt="<%= nombre_curso %>">
					</a>

				<% } %>
			</div>
			<div class="content-item-list text-left">
				<h5 class="title-item-list black-text is-hovered ellipsis">
					<% if(codigo_orientacion_curso === window.Misc.getOrientation('external')) { %>
						<a href="<%- url_externa_curso %>" title="<%- nombre_curso %>" target="_blank"><%- nombre_curso %></a>

					<% }else{ %>
						<a href="<%= Route.route(inscripcion ? 'aprende.contenido' : 'aprende.categoria.curso', {'type': url_tipo_curso, 'category': url_categoria_curso, 'course': url_curso}) %>  "><%- nombre_curso %></a>
					<% } %>
				</h5>
				<p class="text-xsm category-list-item upper-text ellipsis is-truncated"><%- nombre_categoria_curso %></p>
				<p class="text-xsm description-list-item gray-dark-text ellipsis is-truncated show-for-tablet-up"><%- descripcion_curso %></p>

				<div class="bottom-item-list no-border">
					<div class="foot-info-mask">
						<% if( curso_gratis ) { %><span class="text-md dark-text">Gratis</span><% } %>
						<ul class="list-icons-mask list-icons-browse">
							@if(Auth::check())
								<% if(inscripcion){ %>
									<li>
										<span class="icon-circle tiny success" title="Ya estás inscrito en este curso">
											<i class="mdi mdi-check"></i>
										</span>
									</li>
								<% } %>
							@endif
						</ul>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Section Detail Course --}}
	<script type="text/template" id="course-detail-tpl">
		<div class="top-detail-course">
			<div class="row">
				<div class="medium-12 columns">
					<h2 class="title-course-main bold-header h-hollow-bottom"><%- nombre_curso %></h2>
				</div>
			</div>

			<div class="row">
				<div class="small-12 columns">
					<div class="course-details panel-content">
						<div class="row">
							<div class="medium-7 columns">
								<div class="det-course-img-wrapper">
									<img src="<%- imagen_curso %>" alt="<%- nombre_curso %>"  title="<%- nombre_curso %>" />
								</div>
							</div>
							<div class="medium-5 columns">
								<h6 class="span-large dark-text about-course">Sobre este curso:</h6>
								<p class="block-text-medium container-more wrap-about-course"><%- descripcion_curso %></p>
								<hr>
								<% if(curso_gratis) { %><span class="course-price dark-text">Gratis</span><% } %>
								<% if(inscripcion){ %>
									<a href="<%- Route.route('aprende.contenido', { 'type': type, 'category': url_categoria_curso, 'course': url_curso }) %>" class="button sky-blue expand radius xmedium">Ir al curso</a>
								<% }else{ %>
									@if(!in_array(App\Institucion::getInstitution('redcoo'), [App\RegistroSesion::getInstitution()]))
										<a href="<%- window.Misc.urlFull( Route.route('aprende.contenido', { 'type': type, 'category': url_categoria_curso, 'course': url_curso }) ) %>" class="button sky-blue expand radius xmedium {{ Auth::check() ? 'register-course' : '' }}">Inscribirme a este curso</a>
									@else
										<% if(curso_gratis) { %>
											<a href="<%- window.Misc.urlFull( Route.route('aprende.contenido', { 'type': type, 'category': url_categoria_curso, 'course': url_curso }) ) %>" class="button sky-blue expand radius xmedium register-course">Inscribirme a este curso</a>
										<% }else{ %>
											<a href="<%- window.Misc.urlFull( Route.route('aprende.contenido', { 'type': type, 'category': url_categoria_curso, 'course': url_curso }) ) %>" class="button sky-blue expand radius xmedium {{ Auth::check() && Auth::user()->hasRole('asociado') ? 'register-course' : '' }}">Inscribirme a este curso</a>
										<% } %>
									@endif
								<% } %>
								<div>
									@if(Auth::check())
										<div class="">
											<% if(inscripcion){ %>
												<span class="icon-circle tiny icon-14 success"><i class="fa fa-check"></i></span>
												<span class="text-xmd">
													Ya estás tomando este curso
													<span class="vertical-separator">&VerticalSeparator;</span>
												</span>
											<% } %>
											<% if(contador_inscritos > 0){ %>
												<span class="text-xmd">
													<a href="#"><%- contador_inscritos %> personas</a> inscritas en este curso
												</span>
											<% } %>
										</div>
										<% if(inscripcion){ %>
											<span class="text-xmd">Si quieres dejar de tomar este curso haz clic <a href="#" class="on-unsubscribe-course">aquí</a></span>
										<% } %>
									@endif
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>

		<div class="content-datail-course">
			<div class="row">
				<div class="tablet-8 columns">
					<div class="panel-content wrapper-themes-course">
						<h6 class="dark-text title-wrap-themes">Temas del curso</h6>
						<ul class="themes-course themes-course-detail accordion-theme-alt ordering">
							<!-- Render course themes list -->
						</ul>
					</div>
				</div>

				<div class="tablet-4 columns">
					<aside class="data-aside data-aside-right">
						<div id="sponsors-course-detail" class="panel-content sticky-aside scroll-aside">
								<h6 class="dark-text">Categoría:</h6>
								<p class="clean-bottom upper-text light-text"><%- nombre_categoria_curso %></p>
								<hr>
							<% if(organizadores.length) { %>
								<div class="sponsors-course">
									<h6 class="dark-text"> Desarrolladores:</h6>
									<ul class="mobile-block-grid-2 list-sponsors-course">
										<% _.each(organizadores, function(sponsor) { %>
											<li>
												<% if (!_.isUndefined(sponsor.url_patrocinador) && !_.isNull(sponsor.url_patrocinador) && sponsor.url_patrocinador.length) { %>
													<a href="<%- sponsor.url_patrocinador %>" title="<%- sponsor.nombre_patrocinador %>" target="_blank">
														<img src="<%- sponsor.imagen_patrocinador %>" alt="<%- sponsor.nombre_patrocinador %>">
													</a>
												<% }else{ %>
													<img src="<%- sponsor.imagen_patrocinador %>" alt="<%- sponsor.nombre_patrocinador %>" title="<%- sponsor.nombre_patrocinador %>">
												<% } %>
											</li>
										<% }); %>
									</ul>
								</div>
							<% } %>
						</div>
					</aside>
				</div>
			</div>
		</div>
	</script>

	{{-- Item detail course theme list --}}
	<script type="text/template" id="course-themes-list-tpl">
		<a><%- nombre_tema_curso %></a>
		<div id="course-theme-<%- codigo_tema_curso %>" class="content-theme active">
			<p class="block-text-xmedium description-course-theme"><%- objetivo_tema_curso %></p>
			<ul class="attached-list-theme">
				<% _.each(adjuntos, function(adjunto) { %>
					<% if( window.Misc.codInDoc(adjunto.codigo_tipo_adjunto) == -1 ) { %>
						<li>
							<span class="left link-attached-theme link-to-theme-video">
								<span class="thumb-icon"><i class="<%- adjunto.codigo_tipo_adjunto != '' && !_.isNull(adjunto.codigo_tipo_adjunto) ? window._tp.getIconTypeAttachment[adjunto.codigo_tipo_adjunto] :  window._tp.getIconTypeAttachment[2]%> vtop"></i></span>
								<span><%= adjunto.nombre_adjunto %></span>
							</span>
							<% if(adjunto.state_review){ %>
								<span class="right icon-circle tiny state-attached-theme <%- adjunto.state_review ? 'success' : 'gray-light' %> disabled"><i class="mdi mdi-check"></i></span>
							<% } %>
						</li>
					<% } %>
				<% }); %>
			</ul>
		</div>
	</script>

	{{-- Content Course response --}}
	<script type="text/template" id="course-contentcourse-tpl">
		<div class="wrapper-content-course">
			<div class="row">
				<div class="medium-12 columns">
					<h2 class="title-course-main bold-header h-hollow-bottom"><%- nombre_curso %></h2>
				</div>
			</div>

			<div class="row">
				<div class="tablet-6 columns">
					<div class="panel-info panel-progress-course">
						<div id="progress-course" class="progress-tooltip small-12 sky-blue radius" data-value-progress="<%- porcentaje_progreso %>">
							<span class="meter has-tip tip-top radius" style="width: <%= porcentaje_progreso %>%" data-tooltip aria-haspopup="true" title="<%= porcentaje_progreso %>% Completado" data-options="disable_for_touch:true;append_to:#progress-course>.meter"></span>
						</div>
					</div>
					<div class="content-themes-course">
						<dl class="themes-course accordion-theme-alt ordering" data-accordion>
							<!-- Render course themes list -->
						</dl>
					</div>
					<div class="panel panel-unsubscribe">
						@if(Auth::check())
							<% if(inscripcion){ %>
								{{-- <span class="span-medium">Ya estás inscrito en este curso</span>
								<ul class="list-icons-browse">
									<li>
										<span class="icon-circle success"><i class="fa fa-check"></i></span>
									</li>
								</ul> --}}
								<span class="text-xmd">Si quieres dejar de tomar este curso haz clic <a href="#" class="on-unsubscribe-course">aquí &nbsp;<i class="mdi mdi-logout vcenter mdi-24 sky-blue"></i></a></span>
							<% } %>
						@endif
					</div>
				</div>
				<div class="tablet-6 columns">
					<div class="course-interactive-nav panel-content radius with-title">
						<ul class="nav-interactive tabs-sub-nav title-panel" data-tab>
							<li class="tab-title active">
								<a href="#wrapper-course-discussion">Discusiones</a>
							</li>
							<li class="tab-title">
								<a href="#side-course-students">Estudiantes</i></a>
							</li>
							<li class="tab-title">
								<a href="#side-course-developer">Desarrolladores</a>
							</li>
						</ul>
						<div class="tabs-content">
							<div class="content active" id="wrapper-course-discussion">
								{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-course') ) !!}
									<div class="textarea-post-discussion clearfix">
										<textarea placeholder="Comenta aquí" required name="texto_discucion" id="texto_discucion" cols="50" rows="2" class="wysiwyg-single materialize-textarea validate"></textarea>
										<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
									</div>
									<input type="hidden" name="codigo_curso" value="<%= codigo_curso %>" />
								{!! Form::close() !!}
								@include('public.noresults', ['message' => 'No hay discusiones'])
								<section id="discussion-posts-wrap" class="">
									{{-- Render discussions template --}}
								</section>
							</div>
							<div class="content" id="side-course-students">
								@include('public.noresults')
								<ul id="students-course-wrap" class="list-separator list-ordering no-bullet">
									{{-- Render Tasks template --}}
								</ul>
							</div>
							<div class="content" id="side-course-developer">
								<% if(organizadores.length) { %>
									<div class="sponsors-course">
										<ul class="list-separator list-ordering list-sponsors-course">
											<% _.each(organizadores, function(sponsor) { %>
												<li>
													<ul class="inline-list-grid align-center">
														<li class="text-left">
															<% if (!_.isUndefined(sponsor.url_patrocinador) && !_.isNull(sponsor.url_patrocinador) && sponsor.url_patrocinador.length) { %>
																<a href="<%- sponsor.url_patrocinador %>" title="<%- sponsor.nombre_patrocinador %>" target="_blank">
																	<img src="<%- sponsor.imagen_patrocinador %>" alt="<%- sponsor.nombre_patrocinador %>">
																</a>
															<% }else{ %>
																<img src="<%- sponsor.imagen_patrocinador %>" alt="<%- sponsor.nombre_patrocinador %>" title="<%- sponsor.nombre_patrocinador %>">
															<% } %>
														</li>
														<li class="text-right">
															<% if (!_.isUndefined(sponsor.url_patrocinador) && !_.isNull(sponsor.url_patrocinador) && sponsor.url_patrocinador.length) { %>
																<a href="<%- sponsor.url_patrocinador %>" target="_blank" class="text-md" ><%- sponsor.nombre_patrocinador %></a>
															<% }else {%>
																<span class="text-md"><%- sponsor.nombre_patrocinador %></span>
															<% } %>
														</li>
													</ul>
												</li>
											<% }); %>
										</ul>
									</div>
								<% } %>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Item course theme list --}}
	<script type="text/template" id="course-theme-item-list-tpl">
		<a href="#course-theme-<%- codigo_tema_curso %>"><%- nombre_tema_curso %></a>
		<div id="course-theme-<%- codigo_tema_curso %>" class="content-theme">
			<p class="block-text-xmedium description-course-theme"><%- objetivo_tema_curso %></p>
			<ul class="attached-list-theme">
				<% _.each(adjuntos, function(adjunto)
				{
				%>
				<li>

					<% if( window.Misc.codInDoc(adjunto.codigo_tipo_adjunto) != -1 ) { %>
					<a href="<%= adjunto.direccion_adjunto %>" title="<%- nombre_tema_curso %>"  class="left link-attached-theme" data-lecture="<%- adjunto.url_adjunto %>">
						<span class="thumb-icon"><i class="mdi mdi-paperclip vtop"></i></span>
						<span><%= adjunto.nombre_adjunto %></span>
					</a>
					<% if(adjunto.state_review){ %>
							<span class="right icon-circle tiny state-attached-theme change-viewed <%- adjunto.state_review ? 'success' : 'gray-light' %>" title="<%- adjunto.state_review ? 'Marcar como incompleto' : 'Marcar como completo' %>"><i class="mdi mdi-check"></i></span>
					<% } %>
					<% }else if(adjunto.codigo_tipo_adjunto == window._tp.getTypeAttached['link']) { %>
						<a href="<%=  adjunto.direccion_adjunto %>" title="<%- nombre_tema_curso %>" target="_blank" class="left link-attached-theme link-to-theme-article" data-lecture="<%- adjunto.url_adjunto %>" >
							<span class="thumb-icon"><i class="<%- adjunto.codigo_tipo_adjunto != '' && !_.isNull(adjunto.codigo_tipo_adjunto) ? window._tp.getIconTypeAttachment[adjunto.codigo_tipo_adjunto] :  window._tp.getIconTypeAttachment[1]%> vtop"></i></span>
							<span><%= adjunto.nombre_adjunto %></span>
						</a>
							<span class="right icon-circle tiny state-attached-theme change-viewed <%- adjunto.state_review ? 'success' : 'gray-light' %>" title="<%- adjunto.state_review ? 'Marcar como incompleto' : 'Marcar como completo' %>"><i class="mdi mdi-check"></i></span>
					<% }else if(adjunto.codigo_tipo_adjunto == window._tp.getTypeAttached['html']) { %>
						<a href="<%= Route.route('aprende.curso.tema.clase', {'type': type, 'category': url_categoria_curso, 'course': url_curso, 'theme': url_tema_curso, 'class': adjunto.url_adjunto}) %>" title="<%- nombre_tema_curso %>" title="<%- nombre_tema_curso %>" class="left link-attached-theme link-to-theme-article link-to-theme-video" data-lecture="<%- adjunto.url_adjunto %>">
							<span class="thumb-icon"><i class="<%- adjunto.codigo_tipo_adjunto != '' && !_.isNull(adjunto.codigo_tipo_adjunto) ? window._tp.getIconTypeAttachment[adjunto.codigo_tipo_adjunto] :  window._tp.getIconTypeAttachment[2]%> vtop""></i></span>
							<span><%= adjunto.nombre_adjunto %></span>
						</a>
						<span class="right icon-circle tiny state-attached-theme change-viewed <%- adjunto.state_review ? 'success' : 'gray-light' %>" title="<%- adjunto.state_review ? 'Marcar como incompleto' : 'Marcar como completo' %>"><i class="mdi mdi-check"></i></span>
					<% }else{ %>
						<a href="<%= Route.route('aprende.curso.tema.clase', {'type': type, 'category': url_categoria_curso, 'course': url_curso, 'theme': url_tema_curso, 'class': adjunto.url_adjunto}) %>" title="<%- nombre_tema_curso %>" title="<%- nombre_tema_curso %>" class="left link-attached-theme link-to-theme-video" data-lecture="<%- adjunto.url_adjunto %>">

							<span class="thumb-icon"><i class="<%- adjunto.codigo_tipo_adjunto != '' && !_.isNull(adjunto.codigo_tipo_adjunto) ? window._tp.getIconTypeAttachment[adjunto.codigo_tipo_adjunto] :  window._tp.getIconTypeAttachment[1]%> vtop"></i></span>
							<span><%= adjunto.nombre_adjunto %></span>
						</a>
						<% if(adjunto.state_review){ %>
							<span class="right icon-circle tiny state-attached-theme <%- adjunto.state_review ? 'success' : 'gray-light' %> disabled"><i class="mdi mdi-check"></i></span>
						<% } %>
					<% } %>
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
							<ul class="left inline-list-items controls-lecture">
								<li>
									<a href="<%= Route.route('aprende.contenido', { 'type': type, 'category': url_categoria_curso, 'course': url_curso }) %>" title="Vover atras" class="btn-control-lecture">
										<i class="mdi mdi-chevron-double-left vcenter"></i>
										Ir al contenido
									</a>
								</li>
							</ul>
						</div>
						<div class="small-6 columns">

						</div>
					</div>
				</div>
				<div id="course-lecture-video" class="flex-player">
					{{-- Render course lecture video--}}
				</div>
				<div class="bottom-lecture-player">
					<div class="row full-width">
						<div class="mobile-6 columns">
							<ul class="left inline-list-items controls-lecture">
								<li>
									<a href="#" title="Vover atras" class="btn-control-lecture prev-video">
										<i class="mdi mdi-skip-previous vcenter"></i>
										Clase anterior
									</a>
								</li>
							</ul>
						</div>
						<div class="mobile-6 columns">
							<ul class="right inline-list-items controls-lecture">
								<li>
									<a href="#" title="Vover atras" class="btn-control-lecture next-video">
										Siguiente clase
										<i class="mdi mdi-skip-next vcenter"></i>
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
				<ul class="tabs-sidemenu" data-tab>
					<li class="tab-title active">
						<a href="#side-course-themes"><i class="mdi mdi-format-list-bulleted mdi-30"></i></a>
					</li>
					<li class="tab-title">
						<a href="#side-course-attachments"><i class="mdi mdi-paperclip mdi-30"></i></a>
					</li>
					<li class="tab-title">
						<a href="#side-course-notes"><i class="mdi mdi-file-document mdi-30"></i></a>
					</li>
					<li class="tab-title">
						<a href="#wrapper-lecture-discussion"><i class="mdi mdi-comment-multiple-outline mdi-30"></i></a>
					</li>
				</ul>
				<div class="tabs-content">
					<div class="content active" id="side-course-themes">
						<dl class="themes-course accordion-theme-alt ordering" data-accordion>
							{{-- Render course themes list --}}
						</dl>
					</div>
					<div class="content" id="side-course-attachments">
						@include('public.noresults', ['message' => 'No hay archivos disponibles para descargar'])
						<ul id="course-attachments-wrap" class="list-separator list-ordering light-text no-bullet">
							{{-- Render Attachments template --}}
						</ul>
					</div>
					<div class="content" id="side-course-notes">
						{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-note-course') ) !!}
							<div class="wrap-field-comment clearfix">
								<textarea placeholder="Escribe una nueva nota aquí" required="required" name="texto_nota_usuario" id="texto_nota_usuario" cols="50" rows="2" pattern="max_char_textarea" class="validate">
								</textarea>
								<label data-error="El campo esta vació o tiene muy pocos caracteres"></label>
								{{-- <button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Guardar</button> --}}
							</div>
							<input type="hidden" name="codigo_curso" value="<%= codigo_curso %>" />
						{!! Form::close() !!}
						<ul id="notes-posts-wrap" class="list-separator list-ordering no-bullet">
							{{-- Render Tasks template --}}
						</ul>
					</div>
					<div class="content" id="wrapper-lecture-discussion">
						{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-course') ) !!}
							<div class="textarea-post-discussion clearfix">
								<textarea placeholder="Comenta sobre el curso" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="3" pattern="max_char_textarea" class="wysiwyg-single">
								</textarea>
								<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
							</div>
							<input type="hidden" name="codigo_curso" value="<%= codigo_curso %>" />
						{!! Form::close() !!}
						@include('public.noresults', ['message' => 'No hay discusiones'])
						<section id="discussion-posts-wrap" class="">
							{{-- Render Tasks template --}}
						</section>
					</div>
				</div>
			</div>
		</div>
	</script>
	{{-- Player for course lecture --}}
	<script type="text/template" id="course-lecture-video-tpl">

		<% if(codigo_tipo_adjunto == window._tp.getTypeAttached['flash'] || codigo_tipo_adjunto == window._tp.getTypeAttached['html']) {%>
			<iframe id="player-video-lecture" src="<%- src %>" width="450" height="225" frameborder="0" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>
		<% }else if(codigo_tipo_adjunto == window._tp.getTypeAttached['youtube']) { %>
			<video id="player-video-lecture" class="{{-- mejs-player --}}" controls preload="auto" width="640" height="264">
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
			<video id="player-video-lecture" class="{{-- mejs-player --}} mejs-vimeo-player" controls preload="auto" width="640" height="264">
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
			<p class="block-text-xmedium description-course-theme"><%- objetivo_tema_curso %></p>
			<ul class="attached-list-theme">
				<% _.each(adjuntos, function(adjunto) { %>
				<li>
					<% if( window.Misc.codInDoc(adjunto.codigo_tipo_adjunto) != -1 ) { %>
					<a href="<%= adjunto.direccion_adjunto %>" title="<%- nombre_tema_curso %>" class="left link-attached-theme" data-lecture="<%- adjunto.url_adjunto %>">
						<span class="thumb-icon"><i class="mdi mdi-paperclip vtop"></i></span>
						<span><%= adjunto.nombre_adjunto %></span>
					</a>
					<% if(adjunto.state_review){ %>
							<span class="right icon-circle tiny state-attached-theme change-viewed <%- adjunto.state_review ? 'success' : 'gray-light' %>" title="<%- adjunto.state_review ? 'Marcar como incompleto' : 'Marcar como completo' %>"><i class="mdi mdi-check"></i></span>
					<% } %>
					<% }else if(adjunto.codigo_tipo_adjunto == window._tp.getTypeAttached['link']) { %>
						<a href="<%=  adjunto.direccion_adjunto %>" title="<%- nombre_tema_curso %>" target="_blank" class="left link-attached-theme link-to-theme-article" data-lecture="<%- adjunto.url_adjunto %>">
							<span class="thumb-icon"><i class="<%- adjunto.codigo_tipo_adjunto != '' && !_.isNull(adjunto.codigo_tipo_adjunto) ? window._tp.getIconTypeAttachment[adjunto.codigo_tipo_adjunto] :  window._tp.getIconTypeAttachment[1]%> vtop"></i></span>
							<span><%= adjunto.nombre_adjunto %></span>
						</a>
						<span class="right icon-circle tiny state-attached-theme change-viewed <%- adjunto.state_review ? 'success' : 'gray-light' %>" title="<%- adjunto.state_review ? 'Marcar como incompleto' : 'Marcar como completo' %>"><i class="mdi mdi-check"></i></span>
					<% }else if(adjunto.codigo_tipo_adjunto == window._tp.getTypeAttached['html']) { %>
						<a href="<%= Route.route('aprende.curso.tema.clase', {'type': type, 'category': url_categoria_curso, 'course': url_curso, 'theme': url_tema_curso, 'class': adjunto.url_adjunto}) %>" title="<%- nombre_tema_curso %>" title="<%- nombre_tema_curso %>" class="left link-attached-theme link-to-theme-article link-to-theme-video" data-lecture="<%- adjunto.url_adjunto %>">
							<span class="thumb-icon"><i class="<%- adjunto.codigo_tipo_adjunto != '' && !_.isNull(adjunto.codigo_tipo_adjunto) ? window._tp.getIconTypeAttachment[adjunto.codigo_tipo_adjunto] :  window._tp.getIconTypeAttachment[2]%> vtop""></i></span>
							<span><%= adjunto.nombre_adjunto %></span>
						</a>
						<span class="right icon-circle tiny state-attached-theme change-viewed <%- adjunto.state_review ? 'success' : 'gray-light' %>" title="<%- adjunto.state_review ? 'Marcar como incompleto' : 'Marcar como completo' %>"><i class="mdi mdi-check"></i></span>
					<% }else { %>
						<a href="<%= Route.route('aprende.curso.tema.clase', {'type': type, 'category': url_categoria_curso, 'course': url_curso, 'theme': url_tema_curso, 'class': adjunto.url_adjunto}) %>" title="<%- nombre_tema_curso %>" title="<%- nombre_tema_curso %>" class="left link-attached-theme link-to-theme-video" data-lecture="<%- adjunto.url_adjunto %>">
							<span class="thumb-icon"><i class="<%- adjunto.codigo_tipo_adjunto != '' && !_.isNull(adjunto.codigo_tipo_adjunto) ? window._tp.getIconTypeAttachment[adjunto.codigo_tipo_adjunto] :  window._tp.getIconTypeAttachment[2]%> vtop""></i></span>
							<span><%= adjunto.nombre_adjunto %></span>
						</a>
						<span class="right icon-circle tiny state-attached-theme change-viewed <%- adjunto.state_review ? 'success' : 'gray-light' %>" title="<%- adjunto.state_review ? 'Marcar como incompleto' : 'Marcar como completo' %>"><i class="mdi mdi-check"></i></span>
					<% } %>
				</li>
				<% }); %>
			</ul>
		</div>
	</script>

{{-- post Discussion Class template --}}
<script type="text/template" id="discussion-post-class-tpl">
@if (Auth::check())
	<% if(owner){ %>
		<a href="#" class="close content-close discussion-post-hide" title="Remover Discusión">×</a>
	<% } %>
	<div class="post-user-data-box">
		<div class="row">
			<div class="small-12 columns">
				<ul class="post-user-card">
					<li>
						<a href="<%= window.Misc.urlFull( url_profile ) %>" class="post-avatar" title="<%- nombre_usuario %>">
							<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size40">
						</a>
					</li>
					<li>
						<ul class="post-user-data">
							<li>
								<span>
									<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="nickname-user-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
								</span>
								<span class="text-xsm light-text">&bull;</span>
								<span class="light-text"><%- window.moment([fecha_discusion].join(' '), "YYYY-MM-DD HH:mm:ss").format("YYYY-MM-DD h:mm a") %></span>
							</li>
							<li>
								{{-- post content box --}}
								<div class="post-content-box">
									<div class="row collapse">
										<div class="small-12 columns">
											<div class="text-description-post container-more"><%= texto_discucion %></div>
										</div>
									</div>
								</div>
							</li>
							<li>
								{{-- footer box --}}
								<div class="post-footer-box">
									<div>
										<div class="row">
											<div class="small-8 columns">
												<ul class="post-social-shared comment-shared-list">
													<li>
														<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
													</li>
												</ul>
											</div>
											<div class="small-4 columns">
												<ul class="right footer-box-icons post-icons-list">
													<li>
														<a href="#" class="data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
															<i class="icon icon-like"></i>
															<span class="data-count-likes"><%- contador_like %></span>
														</a>
													</li>
													<li>
														<a href="#" class="show-comment-field" title="Haz un comentario">
															<i class="icon icon-comment"></i>
															<span class="data-count-comments"><%= contador_comentarios_discucion %></span>
														</a>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</div>

	{{-- Discussion comments box--}}
	<div class="post-comments-box discussion-comments-box hidesoft">

		<div class="user-comment discussion-user-comment">
			<div class="row">
				<div class="small-12 columns">

					<ul class="post-user-card">
						{{-- <li>
							<a href="{{ URL::route('usuario.nickname', Auth::user()->nickname_usuario) }}" class="picture-comment-post" title="{{ Auth::user()->getName() }}">
								<img src="{{{ Auth::user()->imagen_usuario ? Auth::user()->imagen_usuario :  Config::get('tuproyecto.avatar_image') }}}" alt="{{{ Auth::user()->nickname_usuario }}}" class="rounded-img size35" />
							</a>
						</li> --}}
						<li>
							<div class="comment-post-field textarea-post-discussion ">
								{!! Form::open( array('action' => null, 'data-abide' => '', 'class' => 'form-comment-discussion') ) !!}
									<div class="row collapse">
										<div class="small-9 columns">
											<textarea name="texto_comentario_discucion" placeholder="Escribe un comentario" rows="1" class="wysiwyg-commentdiscussion" required="required" autofocus></textarea>
										</div>
										<div class="small-3 columns">
											<button class="right button expand tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
										</div>
									</div>
									<input type="hidden" name="codigo_discucion" value="<%- codigo_discucion %>">
								{!! Form::close() !!}
							</div>
						</li>
					</ul>

				</div>
			</div>
		</div>

		<section class="comments-discussion-list hidesoft">

			{{-- Render user commnet--}}

		</section>

	</div>
@endif
</script>

{{-- comment Discussion Class template --}}
<script type="text/template" id="comment-discussion-class-tpl">
<div class="row">
	<div class="small-12 columns">
		<ul class="post-user-card">
			<li>
				<a href="<%= window.Misc.urlFull( url_profile ) %>" title="" class="picture-comment-post">
					<img src="<%- imagen_usuario ? imagen_usuario : window.Misc.dv().avatar %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size30">
				</a>
			</li>
			<li>
				<ul class="post-user-data">
					<li>
						<span>
							<a href="<%= window.Misc.urlFull( url_profile ) %>" class="nickname-comment-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
						<span>
						<span class="text-xsm light-text">&bull;</span>
						<span class="light-text"><%- window.moment([fecha_comentario, hora_comentario].join(' '), "YYYY-MM-DD HH:mm:ss").format("YYYY-MM-DD h:mm a") %></span>
					</li>
					<li>
						<div class="comment-content-post">
							<div class="text-description-comment container-more">
								<%= texto_comentario %>
							</div>
						</div>
					</li>
					<li>
						<ul class="comment-icons-list">
							<li>
								<a href="#" class="TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta">
									<i class="icon icon-like"></i>
									<span class="data-count-likes"><%- contador_like %></span>
								</a>
							</li>
							<li><span class="text-xsm light-text">&bull;</span></li>
							<li>
								<span><a href="#" class="show-user-likes">A quién le gusta esto.</a></span>
							</li>
						</ul>
					</li>
				</ul>
			</li>
		</ul>
	</div>
</div>
</script>

<script type="text/template" id="discussion-confirm-hide-tpl">
	<p>{{ Lang::get('learn.remove.discussion.confirm') }}</p>
</script>

{{-- Item attached course list --}}
<script type="text/template" id="course-attached-list-tpl">
	<a href="<%= direccion_adjunto %>" title="<%- nombre_adjunto %>" class="link-attached-theme">
		<%= nombre_adjunto %>
	</a>
</script>

{{-- post Notes User template --}}
<script type="text/template" id="note-post-tpl">
	@if (Auth::check())
		<a href="#" class="close content-close note-post-hide" title="Remover Nota">×</a>
		{{-- post content box --}}
		<div class="text-description-post container-more"><%= texto_nota_usuario %></div>
	@endif
</script>

{{-- Registration User Course template --}}
<script type="text/template" id="registration-user-course-tpl">
	@if (Auth::check())
		<div class="item-student-course">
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
						<li>
							<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="nickname-user-post"><span class="text-xmd dark-text"><%- window.Misc.strToNickname(nickname_usuario) %></span></a>
						</li>
						<% if( !_.isUndefined(nombre_ciudad) &&  !_.isNull(nombre_ciudad)) { %>
							<li><span class="light-text text-sm"><%- nombre_ciudad %>, <%- nombre_pais %></span></li>
						<% } %>
					</ul>
				</li>
			</ul>
		</div>
	@endif
</script>

@stop
