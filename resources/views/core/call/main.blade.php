@extends('core.call.call')

@section('call.content')
	{{-- ------------------ Programs Templates JS -------------------- --}}
	{{-- template menu aside filter --}}
	<script type="text/template" id="programs-sidemenu-filter-tpl">
		<a href="#" class="hide-fx-left-btn on">
			<span class="title-side-nav text-sm">Filtrar convocatorias</span>
			<i class="side-nav-arrow"></i>
		</a>
		{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-programs'))  !!}
			<ul class="side-nav-slide">
				<li class="divider"></li>
				<li>
					<input type="radio" name="type" id="type-all" value="" class="check-filter filter-radio"  <%- type == '' ? 'checked' : '' %>>
					<label for="type-all">{{ Lang::choice('app.all', 0) }}</label>
				</li>
				<li>
					<input type="radio" name="type" id="type-internal" value="1" class="check-filter filter-radio" <%- type == '1' ? 'checked' : '' %> >
					<label for="type-internal">{{ Lang::choice('app.internal', 0) }}</label>
				</li>
				<li>
					<input type="radio" name="type" id="type-external" value="2" class="check-filter filter-radio" <%- type == '2' ? 'checked' : '' %> >
					<label for="type-external">{{ Lang::choice('app.external', 0) }}</label>
				</li>
			</ul>
		{!! Form::close() !!}
	</script>
	{{-- template detail view call --}}
	<script type="text/template" id="closed-program-detail-tpl">
		<ul class="format-countdown inline-list-items">
			<li>
				<span class="heavy-text text-bg">2014</span>
				<span class="text-sm light-text">año</span>
			</li>
			<li><span class="text-bg heavy-text light-text">&frasl;</span></li>
			<li>
				<span class="heavy-text text-bg">10</span>
				<span class="text-sm light-text">mes</span>
			</li>
			<li><span class="text-bg heavy-text light-text">&frasl;</span></li>
			<li>
				<span class="heavy-text text-bg">11</span>
				<span class="text-sm light-text">día</span>
			</li>
		</ul>
	</script>
	<script type="text/template" id="countdown-program-detail-tpl">
		<ul class="format-countdown inline-list-items">
			<li>
				<span class="heavy-text digit-date"><%- countdown.format('DD') %></span>
				<span class="text-sm light-text">días</span>
			</li>
			<li><span class="heavy-text light-text">:</span></li>
			<li>
				<span class="heavy-text digit-date"><%- window.moment.duration(countdown.hours(), 'hours').format('hh') %></span>
				<span class="text-sm light-text">hor</span>
			</li>
			<li><span class="heavy-text light-text">:</span></li>
			<li>
				<span class="heavy-text digit-date"><%- window.moment.duration(countdown.minutes(), 'minutes').format('mm') %></span>
				<span class="text-sm light-text">min</span>
			</li>
			<li><span class="heavy-text light-text">:</span></li>
			<li>
				<span class="heavy-text digit-date"><%- window.moment.duration(countdown.seconds(), 'seconds').format('ss') %></span>
				<span class="text-sm light-text">seg</span>
			</li>
		</ul>
	</script>
	<script type="text/template" id="call-detail-tpl">
		<div id="content-program-detail">

			<hr class="no-margin">
			<div class="top-program-detail">
				<div id="content-img-call">
					<div class="row">
						<div class="small-12 columns">
							<figure class="program-main-image">
								<img src="<%= imagen_convocatoria %>" alt="<%= nombre_convocatoria %>" title="<%= nombre_convocatoria %>" />
							</figure>
							<div class="row">
								<div class="small-8 columns">
									<div class="mask-program-header">
										<ul class="inline-list-grid align-top">
											<li class="has-image">
												<i class="icon-program mdi mdi-bullhorn vtop gray-light"></i>
											</li>
											<li>
												<h3 class="program-title dark-text"><%- nombre_convocatoria %></h3>
												<span class="dark-text text-xlg"><%- resumen_convocatoria %></span>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="small-12 columns">
						<div class="row">
							<div class="tablet-3 medium-2 columns">
								<ul class="left program-icons-shared social-box-icons">
									<li>
										<ul id="drop-liked-program" class="post-social-shared program-shared-list clearfix md-dropdown drop-strip radius" data-dropdown-content>
											<li>
												<span class="lighter-text light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
											</li>
										</ul>
										<a href="#" class="button tiny radius btn-shadow btn-resetc data-post-share TPlikelink no-text-like" data-srcparams="<%- srcparams %>" data-csrf-token="{{ csrf_token() }}" title="Me gusta" data-dropdown="drop-liked-program" aria-controls="drop-liked-program" data-options="align:top;is_hover:true;hover_timeout:500">
											<i class="mdi mdi-thumb-up-outline mdi-24 icon-btn"></i>
											<span class="data-count-likes text-md"><%- contador_like %></span>
										</a>
									</li>
								</ul>
							</div>
							<div class="tablet-9 medium-10 columns">
								<div class="row">
									<div class="tablet-5 columns">
										<ul class="right inline-list-grid align-center state-program-info">
											<% if( opened ) { %>
												<li class="has-image">
													<i class="mdi mdi-bullhorn mdi-48 success-text"></i>
												</li>
												<li class="no-warp">
													<span class="dark-text bold-text">Convocatoria <span class="success-text">abierta</span></span><br>
													<span class="text-md gray-base-text">Esta convocatoria se cierra en:</span>
												</li>
											<% }else{ %>
												<li class="has-image">
													<i class="mdi mdi-block-helper mdi-30"></i>
												</li>
												<li class="no-warp">
													<span class="dark-text bold-text">Convocatoria cerrada</span><br>
													<span class="text-md gray-base-text">Esta convocatoria cerro el:</span>
												</li>
											<% } %>
											<li class="no-warp">
												<div class="countdown-program-closing">
													{{-- Render coundown --}}
												</div>
											</li>
										</ul>
									</div>
									<div class="tablet-7 columns text-right">
										<div class="row">
											<div class="small-5 columns">
												<a href="#" class="button white-skyblue xtiny expand radius btn-shadow btn-resetc show-participants-program btn-participants-program" title="Participantes">
													<ul class="inline-list-grid align-center">
														<li><i class="mdi mdi-account-multiple mdi-30 vcenter"></i></li>
														<li>
															<span class="bold-text gray-light-text count-participants"><%- contador_inscritos %></span>
														</li>
														<li class="text-left"><span class="text-xsm thin-text">Participantes Inscritos</span></li>
													</ul>
												</a>
											</div>
											{{-- Other messages --}}
											<% if( registered ) { %>
												<div class="small-4 columns">
													<div class="notice-outline-tp success radius">
														<ul class="inline-list-grid align-center">
															<li class="has-image">
																<i class="mdi mdi-account-check mdi-36 vcenter"></i>
															</li>
															<li class="text-left">
																<span class="text-sm gray-light-text">Eres participante en esta convocatoria</span>
															</li>
														</ul>
													</div>
												</div>
											<% } %>

											{{-- Button apply --}}
											<% if( opened ) { %>
												<div class="small-3 columns">
													<a href="#" id="link-join-call" class="button sky-blue medium expand radius btn-shadow">Participar</a>
												</div>
											<% }else { %>
												<div class="small-3 columns">
													No puedes participar en esta convocatoria
												</div>
											<% } %>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div id="content-stages-call" class="program-schedule panel-content">
					<div class="row">
						<div class="small-12 columns">
		                    <ul class="list-program-stages inline-list-grid">
		                        <% _.each(fases, function(fase, index) { %>
		                            <li style="width: <%- 100 / fases.length %>%">
										<div id="drop-stage-<%- index %>" data-dropdown-content class="md-dropdown radius content" aria-hidden="true">
											<div class="scroll-general-v">
												<h5 class="dark-text"><%- fase.nombre_fase %></h5>
												<div class="text-sm description-stage"><%= fase.descripcion_fase %></div>
											</div>
										</div>
										<% var diffStage = window.moment(fase.fecha_fin_fase).diff(window.moment(), 'days') %>
		                                <div class="item-program-stage <%- (diffStage < 0) ? 'finalized' : '' %>" data-dropdown="drop-stage-<%- index %>" aria-controls="drop-stage-<%- index %>" aria-expanded="false" data-options="is_hover:false;align:top">
		                                    <label class="label single text-lg"><%- fase.nombre_fase %></label>
		                                    <div class="progress progress-stage">
		                                    	<span class="meter meter-progress-stage"></span>
		                                    </div>
		                                    <span class="date-program">Cierra el <%- window.moment(fase.fecha_fin_fase, "YYYY-MM-DD").format('D [de] MMMM') %><br><span><%- window.moment(fase.fecha_fin_fase, "YYYY-MM-DD").format('YYYY') %></span></span>
		                                </div>
		                            </li>
		                        <% }); %>
		                    </ul>
						</div>
					</div>
				</div>

			</div>

			{{-- submenu navigation program --}}
			<div id="call-submenu-nav">
				<div class="row">
					<div class="small-12 columns">
						<div id="call-submenu-tabs" class="clearfix">
							<ul id="call-tabs-filter" class="tabs-sub-nav tabs tabs-route" data-tab>
								<li class="tab-title<%- requirements.success !== false ? ' active' : '' %>">
									<a href="#content-description-call" title="Descripción" class="linkto- inst-color">Descripción</a>
								</li>
								<li class="tab-title">
									<a href="#content-discussion-call" title="Discusiones" class="linkto- inst-color">Discusiones</a>
								</li>
								<% if (!_.isUndefined(terminos_convocatoria) && !_.isNull(terminos_convocatoria)) { %>
									<li class="tab-title">
										<a href="#content-terms-call" title="Términos" class="linkto- inst-color">Términos</a>
									</li>
								<% } %>
								<% if (!_.isUndefined(politicas_convocatoria) && !_.isNull(politicas_convocatoria)) { %>
									<li class="tab-title">
										<a href="#content-policies-call" title="Términos" class="linkto- inst-color">Políticas</a>
									</li>
								<% } %>

								@if (Auth::check())
									<% if(registered){%>
										<li class="tab-title @if (Auth::check()) <%- !requirements.success ? ' active' : '' %> @endif">
											<a href="#content-requirements-call" title="Requisitos" class="linkto- inst-color">Requisitos</a>
										</li>
									<% } %>
								@endif

								<% if(documentos.length) { %>
									<li class="tab-title">
										<a href="#content-documents-call" title="Documentos" class="linkto- inst-color">Documentos</a>
									</li>
								<% } %>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="main-program-detail">
				<div class="row">
					<div class="small-12 columns">
						<div class="tabs-content">

							<div class="content<%- requirements.success !== false ? ' active' : '' %>" id="content-description-call">
								<div class="panel-content with-title">
									<h6 class="title-panel">
										<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-book"></i></span>
										Descripción de la convocatoria
									</h6>
									<div class="call-content-inner"><%= descripcion_convocatoria %></div>
								</div>
							</div>

							<div class="content" id="content-discussion-call">
								<div class="row">
									<div class="small-6 columns">
										<div class="panel-content with-title">
											<div id="user-basic-container" class="editable-item clearfix">
												<h6 class="title-panel text-left">
													<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-help"></i></span>
													Preguntas frecuentes (FAQs)
												</h6>

												<div id="faq-programs">
													@include('public.noresults', ['message' => 'No hay preguntas frecuentes'])
													<ul id="program-faq-wrap" class="list-separator list-ordering light-text no-bullet">
														{{-- Render Attachments template --}}
													</ul>
												</div>
											</div>
										</div>
									</div>
									<div class="small-6 columns">
										<div id="wrapper-program-discussion">
											{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-program') ) !!}
												<div class="textarea-post-discussion clearfix">
													<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea"></textarea>
													<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
													<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
												</div>
												<input type="hidden" name="codigo_convocatoria" value="<%= codigo_convocatoria %>" />
											{!! Form::close() !!}
											@include('public.noresults', ['message' => 'No hay discusiones'])
											<section id="discussion-posts-wrap" class="">
												{{-- Render Tasks template --}}
											</section>
										</div>
									</div>
								</div>
							</div>

							<% if (!_.isUndefined(terminos_convocatoria) && !_.isNull(terminos_convocatoria)) { %>
								<div class="content" id="content-terms-call">
									<div class="panel-content with-title">
										<h6 class="title-panel">
											<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-book"></i></span>
											Términos de la convocatoria
										</h6>
										<div class="call-content-inner"><%= terminos_convocatoria %></div>
									</div>
								</div>
							<% }%>

							<% if (!_.isUndefined(politicas_convocatoria) && !_.isNull(politicas_convocatoria)) { %>
								<div class="content" id="content-policies-call">
									<div class="panel-content with-title">
										<h6 class="title-panel">
											<span class="icon-title icon-circle gray-light medium icon-24 vcenter"><i class="mdi mdi-book"></i></span>
											Políticas de la convocatoria
										</h6>
										<div class="call-content-inner"><%= politicas_convocatoria %></div>
									</div>
								</div>
							<% }%>

							@if (Auth::check())
								<% if(registered){%>
									<div class="content @if (Auth::check()) <%- !requirements.success ? ' active' : '' %> @endif" id="content-requirements-call">
										<div class="call-content-inner">
											<h3 class="title-course-main bold-header h-hollow-bottom">Requisitos de la convocatoria</h3>
											<ul class="list-requirements-call">
												<% _.each(requirements.data, function(requirement) { %>
													<li>
														<% if( requirement.success ) { %>
															<i class="fa fa-check-square check-succes"></i>
														<% }else{ %>
															<span class="fa-stack fa-lg check-error">
																<i class="fa fa fa-square fa-stack-2x"></i>
																<i class="fa fa-times fa-stack-1x fa-inverse"></i>
															</span>
														<% } %>

														<a href="<%- requirement.redirect ? requirement.redirect : '#' %>" class="<%- requirement.success ? 'disabled' : '' %> <%- requirement.class ? requirement.class : '' %>" <% if(requirement.data){ %>data-project="<%- requirement.data %>"<% } %> target="_blank"><%- requirement.name %>
															<% if( !requirement.success ){ %>
																<span class="sub-text">(Completar)</span>
															<% } %>
														</a>

														<% if( !requirement.success ){ %>
															<ul class="sub-list-content">
																<% if( _.isObject(requirement.msg) ){ %>
																	<% _.each(requirement.msg, function (field) { %>

																	<li><%- field[0] %></li>

																	<% }); %>
																<% }else{ %>

																	<li><%- requirement.msg %></li>

																<% } %>
															</ul>
														<% } %>
													</li>
												<% }); %>
											</ul>
										</div>
									</div>
								<% }%>
							@endif

							<% if(documentos.length) { %>
								<div class="content" id="content-documents-call">
									<div class="call-content-inner">
										<h3 class="title-course-main bold-header h-hollow-bottom">Documentos de la convocatoria</h3>
										<ul class="list-content-tabs">
											<% _.each(documentos, function(documento) { %>
												<li>
													<div class="item-content-tabs">
														<a href="<%- documento.direccion_adjunto %>" title="<%- documento.nombre_adjunto %>" target="_blank">
															<%- documento.nombre_adjunto %>
														</a>
													</div>
												</li>
											<% }); %>
										</ul>
									</div>
								</div>
							<% } %>
						</div>
					</div>
				</div>
			</div>
		</div>

	</script>

	{{-- template call list --}}
	<script type="text/template" id="list-call-tpl">
		<div id="content-browse-programs">
			<div class="row">
				<div class="small-12 columns">
					<div class="content-data-list content-programs-list h-hollow-top">
						@include('public.noresults')
						<ul id="browse-list-call" class="mobile-block-grid-1 browse-list-mask browse-list-programs">
							<!-- Render call list -->
						</ul>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- template item call list --}}
	<script type="text/template" id="item-call-list-tpl">
		<div class="item-wrap-list">
			<div class="row collapse col-equal-height">
				<div class="mobile-3 columns">
					<div class="top-item-list no-border">
						<% if(tipo_convocatoria === window._tp.typeProgram.external) { %>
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

						<span class="text-xmd light-text thin-text">
							<% if(tipo_convocatoria === window._tp.typeProgram.internal) { %>
									<% if( opened ) { %>
										<span class="success-text bold-text"><i class="mdi mdi-bullhorn mdi-24 vcenter"></i> Abierta</span> hasta el
										<span class="dark-text thin-text"><%- window.moment([fecha_cierre_registro].join(' '), "DD-MM-AAAA").format("D [{{ Lang::get('app.of') }}] MMMM, YYYY") %></span>
									<% }else { %>
										<span class="thin-text"><i class="mdi mdi-block-helper mdi-14 vcenter"></i> Convocatoria cerrada</span>
									<% } %>
							<% }else{ %>
								<span class="success-text bold-text"><i class="mdi mdi-bullhorn mdi-24 vcenter"></i> Abierta</span> hasta el
								<span class="dark-text thin-text"><%- window.moment([fecha_cierre_convocatoria].join(' '), "DD-MM-AAAA").format("D [{{ Lang::get('app.of') }}] MMMM, YYYY") %></span>
							<% } %>
						</span>

						<% if(tipo_convocatoria === window._tp.typeProgram.internal) { %>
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
						<% } %>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- post Discussion template --}}
	<script type="text/template" id="discussion-program-item-tpl">
		<% if(owner){ %>
			<a href="#" class="close content-close discussion-post-hide" title="Remover Discusión">×</a>
		<% } %>
		<div class="post-user-data-box">
			<div class="row">
				<div class="small-12 columns">
					<ul class="post-user-card">
						<li>
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="post-avatar" title="<%- nombre_usuario %>">
								<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size45">
							</a>
						</li>
						<li>
							<ul class="post-user-data">
								<li>
									<span>
										<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" title="<%- nombre_usuario %>" class="nickname-user-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
									</span>
									<span class="text-xsm light-text">&bull;</span>
									<span class="light-text"><%- window.moment([fecha_discusion_convocatoria].join(' '), "YYYY-MM-DD HH:mm:ss").format("MMMM DD YYYY, h:mm:ss a") %></span>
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
												<div class="small-9 columns">
													<ul class="post-social-shared comment-shared-list">
														<li>
															<span>A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
														</li>
													</ul>
												</div>
												<div class="small-3 columns">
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
								<li>
									{{-- Discussion comments box--}}
									<div class="post-comments-box discussion-comments-box hidesoft">
										@if( Auth::check() )
											<div class="user-comment discussion-user-comment">
												<div class="row">
													<div class="small-12 columns">
														<ul class="post-user-card">
															<li>
																<a href="{{ URL::route('usuario.nickname', Auth::user()->nickname_usuario) }}" class="picture-comment-post" title="{{ Auth::user()->getName() }}">
																	<img src="{{{ Auth::user()->imagen_usuario ? Auth::user()->imagen_usuario :  Config::get('tuproyecto.avatar_image') }}}" alt="{{{ Auth::user()->nickname_usuario }}}" class="rounded-img size35" />
																</a>
															</li>
															<li>
																<div class="comment-post-field textarea-post-discussion ">
																	{!! Form::open( array('action' => null, 'data-abide' => '', 'class' => 'form-comment-discussion') ) !!}
																		<div class="row collapse">
																			<div class="small-10 columns">
																				<textarea name="texto_comentario_discucion" placeholder="Escribe un comentario" rows="1" class="comment-discussion" required="required" autofocus></textarea>
																			</div>
																			<div class="small-2 columns">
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
										@endif

										<section class="comments-discussion-list hidesoft">
											{{-- Render user commnet--}}
										</section>
									</div>
								</li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</script>

	{{-- comment Discussion template --}}
	<script type="text/template" id="comment-discussion-program-tpl">
		<div class="row">
			<div class="small-12 columns">
				<ul class="post-user-card">
					<li>
						<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" title="" class="picture-comment-post">
							<img src="<%- imagen_usuario ? imagen_usuario : window.Misc.dv().avatar %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="rounded-img size35">
						</a>
					</li>
					<li>
						<ul class="post-user-data">
							<li>
								<span>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario}) ) %>" class="nickname-comment-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
								<span>
								<span class="text-xsm light-text">&bull;</span>
								<span class="light-text"><%- window.moment([fecha_comentario, hora_comentario].join(' '), "YYYY-MM-DD HH:mm:ss").format("MMMM DD YYYY, h:mm:ss a") %></span>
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
		<p>{{ Lang::get('marketplace.remove.entry.confirm') }}</p>
	</script>

	{{-- Item Faq program list --}}
	<script type="text/template" id="program-faq-list-tpl">
		<span class="dark-text bold-text text-md">
			<%- texto_preguntas_frecuentes %>
		</span>
		</br>
		<span class="light-text text-sm">
			<%= respuesta_preguntas_frecuentes %>
		</span>
		</br></br>
	</script>

		{{-- Template for projects participants --}}
	<script type="text/template" id="participant-projects-program-item-tpl">
		<div class="row collapse">
			<div class="small-12 columns">
				<ul class="inline-list-grid align-top no-bullet">
					<li class="has-image">
						<a href="<%= window.Misc.urlFull( Route.route('proyecto.proyecto', {'proyecto': url_proyecto}) ) %>" title="<%- nombre_proyecto %>">
							<img src="<%- imagen_proyecto ? imagen_proyecto : window._tp.thumbs.global() %>" alt="<%- nombre_proyecto %>" class="size45">
						</a>
					</li>
					<li>
						<ul class="no-bullet">
							<li>
								<a href="<%= window.Misc.urlFull( Route.route('proyecto.proyecto', {'proyecto': url_proyecto }) ) %>" title="<%- nombre_proyecto %>" class="text-md">
									<%- nombre_proyecto %>
								</a>
							</li>
							<li>
								<span class="light-text text-sm">
									<%- nombre_clase_emprendimiento %>
								</span>
								<span class="light-text text-sm">
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
									</a>
								</span>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</script>

	{{-- Template for Participants --}}
	<script type="text/template" id="participant-program-item-tpl">
		<div class="row collapse info-user-likes">
			<div class="small-9 columns">
				<ul class="inline-list-grid filter-result-user-card align-top no-bullet">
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
										<span><%- nombre_ciudad %>, <%- nombre_pais %></span>&nbsp;<span class="vertical-separator">&VerticalSeparator;</span>
									<% } %>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
									</a>
								</span>
							</li>
							<li>
								<span class="text-xsm "><%- profesion_usuario %></span>
							<li>
						</ul>
					</li>
				</ul>
			</div>
			<div class="small-3 columns">
				<ul id="buttons-connect-friendship" class="stages-friendship-user right">
					{{-- Render buttoms follows --}}
				</ul>
			</div>
		</div>
	</script>

	@if (Auth::check())
		{{-- form apply to project --}}
		<script type="text/template" id="call-apply-project-tpl">
			{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-call-apply-project')) !!}
				<div class="row">
					<div class="small-12 medium-8 medium-centered columns">
						{!! Form::select('codigo_proyecto', ['' => 'Selecciona un emprendimiento o una empresa'] + App\Proyecto::getProyectsUser(), '', [
								'class' => 'chosen-select',
								'required' => 'required',
								'data-placeholder' => 'Selecciona un emprendimiento o una empresa.'
							])
						!!}
					</div>
				</div>

				<div class="row">
					<div class="small-12 medium-8 medium-centered columns">
						{!! Form::submit('Participar', ['class' => 'button tiny expand']) !!}
					</div>
				</div>

				<br />
				<div class="row">
					<div class="small-12 columns text-center">
						<span>Para participar en esta convocatoria debes elegir un emprendimiento o una empresa creados anteriormente. Si no has creado ninguno de los dos, puedes hacerlo aquí:</span>
					</div>
				</div>

				<br />
				<div class="row">
					<div class="small-6 columns">
						<a href="#" id="project" class="create-form">
							<span class="icon-drop icon-circle-o circle-shadow inst-color-invert inst-bgcolor-invert">
								<i class="mdi mdi-clipboard-text"></i>
							</span>
							Crear emprendimiento
						</a>
					</div>
					<div class="small-6 columns text-right">
						<a href="#" id="company" class="create-form">
							<span class="icon-drop icon-circle-o circle-shadow inst-color-invert inst-bgcolor-invert">
								<i class="mdi mdi-briefcase"></i>
							</span>
							Crear empresa
						</a>
					</div>
				</div>

				<div class="row">
					<div class="small-12 medium-10 medium-centered columns text-left terms-content">
						<input type="checkbox" name="aceptacion_terminos" id="aceptacion_terminos" value="yes" required >
						<label for="aceptacion_terminos" class="label-terms">
							Acepto los términos y políticas para esta convocatoria
						</label>
						<small class="error">Para poder participar en esta convocatoria, debes aceptar los términos y políticas de la misma.</small>
					</div>
				</div>

			{!! Form::close() !!}
		</script>

		{{-- form apply to user --}}
		<script type="text/template" id="call-apply-user-tpl">
			{!! Form::open(array('route' => null, 'data-abide' => '', 'id' => 'form-call-apply-user')) !!}
				<div class="row">
					<div class="small-12 medium-10 medium-centered columns text-left terms-content">
						<input type="checkbox" name="aceptacion_terminos" id="aceptacion_terminos" value="yes" required >
						<label for="aceptacion_terminos" class="label-terms">
							Acepto los términos y políticas para esta convocatoria
						</label>
						<small class="error">Para poder participar en esta convocatoria, debes aceptar los términos y políticas de la misma.</small>
					</div>
				</div>

				<div class="row">
					<div class="small-12 medium-8 medium-centered columns">
						{!! Form::submit('Participar', array('class' => 'button tiny expand')) !!}
					</div>
				</div>
			{!! Form::close() !!}
		</script>
	@endif

@stop
