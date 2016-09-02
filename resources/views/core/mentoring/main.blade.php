@extends('core.mentoring.mentoring')

@section('mentoring.content')

	{{-- ------------------ Mentoring Templates JS -------------------- --}}
	{{-- layout mentoring views --}}
	<script type="text/template" id="rol-switch-mentoring-tpl">

		{{-- Sub menu nav --}}
		<div class="row">
			<div class="small-12 columns">
				<div class="top-nav-mentoring h-hollow-top">
					<% if( jQuery.inArray(tab, ['preguntas','sesiones', 'disponibilidad','mentores']) !== -1 ) { %>
						<div class="row">
							<div class="small-9 columns">
								<ul class="buttons-sub-nav">
									<li class="<%- rol == 'emprendedor' ? 'active' : '' %>">
										<a href="<%- Route.route('mentoria.index', {'rol':'emprendedor'}) %>" title="{{ Lang::get('mentoring.view.entrepreneur') }}" class="button radius"><i class="mdi mdi-lightbulb"></i><%- rol == 'emprendedor' ? '{{ Lang::get('mentoring.rol.entrepreneur') }}' : '{{ Lang::get('mentoring.view.entrepreneur') }}' %></a>
									</li>
									<li class="<%- rol == 'mentor' ? 'active' : '' %>">
										<a href="<%- Route.route('mentoria.index', {'rol':'mentor'}) %>" title="{{ Lang::get('mentoring.view.mentor') }}" class="button radius"><i class="mdi mdi-tie"></i><%- rol == 'mentor' ? '{{ Lang::get('mentoring.rol.mentor') }}' : '{{ Lang::get('mentoring.view.mentor') }}' %></a>
									</li>
								</ul>
							</div>
						</div>
						{{-- content create mentor --}}
						@if( Auth::check() && Auth::user()->hasRole(['mentor']) === false )
							<div id="content-create-mentor">
								<div class="row">
									<div class="small-12 columns">
										<p class="text-md clean-bottom text-center">
											Aún no eres mentor. <a href="<%- Route.route('mentoria.mentores.create', {'user': '{{TuProyecto::encryptSrcParams([Auth::user()->codigo_usuario])}}' }) %>" class="button xtiny sky-blue radius btn-shadow btn-lowerc btn-bold">Conviértete en mentor</a> y obtén beneficios apoyando a emprendedores a lograr sus metas.
										</p>
									</div>
								</div>
							</div>
						@endif
					<% } %>
				</div>
			</div>
		</div>

		{{-- main content mentoring --}}
		<div class="row">
			<div class="small-12 columns">
				<div id="container-sections-mentoring">
					<% if( jQuery.inArray(tab, ['preguntas','sesiones', 'disponibilidad','mentores']) !== -1 ) { %>
						<div class="row">
							<div class="small-12 columns">
								<ul class="tabs-sub-nav tabs tabs-route" data-tab data-tab-init="is_hover:false">
									<li class="tab-title <%- tab == 'mentores' ? 'active' : '' %>">
										<a href="<%- Route.route('mentoria.mentores.index') %>" title="Mentores" aria-controls="mentoring-mentors">Mentores</a>
									</li>
									<li class="tab-title <%- tab == 'preguntas' ? 'active' : '' %>">
										<a href="<%- Route.route('mentoria.{rol?}.preguntas.index', { 'rol' : rol }) %>" title="Preguntas" aria-controls="mentoring-questions">Preguntas</a>
									</li>
									<!--<li class="tab-title <%- tab == 'sesiones' ? 'active' : '' %>">
										<a href="<%- Route.route('mentoria.{rol?}.sesiones.index', { 'rol' : rol }) %>" title="Sesiones" aria-controls="mentoring-sessions">Sesiones</a>
									</li>-->
									<!--<% if(rol == 'mentor') { %>
										<li class="tab-title <%- tab == 'disponibilidad' ? 'active' : '' %>">
											<a href="<%- Route.route('mentoria.{rol?}.disponibilidad.index', { 'rol' : 'mentor' }) %>" title="Disponibilidad" aria-controls="mentoring-availability">Disponibilidad</a>
										</li>
									<% } %>-->
								</ul>
							</div>
						</div>

						<div class="row">
							<div class="small-12 columns">
								<div class="tabs-content section-content-mentoring">

									<section class="content <%- tab == 'mentores' ? 'active' : '' %>" id="mentoring-mentors">
										{{-- render mentoring mentors --}}
									</section>

									<section class="content <%- tab == 'preguntas' ? 'active' : '' %>" id="mentoring-questions">
										{{-- render mentoring questions --}}
									</section>

									<!--<section class="content <%- tab == 'sesiones' ? 'active' : '' %>" id="mentoring-sessions">
										{{-- render mentoring sessions --}}
									</section>-->

									<section class="content <%- tab == 'disponibilidad' ? 'active' : '' %>" id="mentoring-availability">
										{{-- render mentoring availability --}}
										<div id="calendar-availability" class="calendar-availability"></div>
									</section>

								</div>
							</div>
						</div>
					<% } %>
				</div>
			</div>
		</div>
	</script>

	{{--  mentor list view --}}
	<script type="text/template" id="mentor-list-tpl">
		<div class="row">
			<div class="small-3 columns">
				<div class="block-filters-choice">
					{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-filters-mentor'))  !!}
						<label class="label single text-left">Filtra tu búsqueda</label>
						<div class="row">
							<div class="small-12 columns input-field">
								<select name="city" class="browser-default choice-select-deselect change-choice" required data-placeholder="Seleccione una ubicación" placeholder="Seleccione una ubicación">
									<option value=""></option>
									@foreach( App\Ciudad::getCities() as $city)
										<option value="{{ $city->key }}" <%- dataFilter.city == '{{ $city->key }}' ? 'selected': ''%>>{{ $city->value }}</option>
									@endforeach
								</select>
								<label>Ciudad:</label>
							</div>
						</div>
						<div class="row">
							<div class="small-12 columns input-field">
								<select name="specialty" id="specialty" class="browser-default choice-select-deselect change-choice" required data-placeholder="Seleccione una especialidad">
									<option></option>
									@foreach( App\Especialidad::getSpecialties() as $key => $value)
										<option value="{{ $key }}" <%- dataFilter.specialty == '{{ $key }}' ? 'selected': ''%>>{{ $value }}</option>
									@endforeach
								</select>
								<label>Especialidad:</label>
							</div>
						</div>
					{!! Form::close() !!}
				</div>
			</div>

			<div class="small-9 columns">
				<div class="content-data-list">
					<ul id="list-mentoring-mentor" class="mobile-block-grid-1 tablet-block-grid-3 browse-list-carduser">
					</ul>
				</div>
			</div>
		</div>
	</script>

	{{-- view mentor item --}}
	<script type="text/template" id="mentor-item-tpl">
		<div class="item-carduser-list">
			<div class="top-item-carduser">
				<ul class="carduser-info-basic">
					<li>
						<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>">
							<img src="<%= imagen_usuario %>" alt="<%- nombre_usuario %>" class="img-carduser">
						</a>
					</li>
					<li>
						<ul class="no-bullet">

							<li>
								<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>"><h6 class="bold-header carduser-name inst-color-secondary bold-text"><%- nombre_usuario %></h6></a>
							</li>
							<li>
								<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>"><span class="text-sm dark-text"><%= window.Misc.strToNickname(nickname_usuario) %></span></a>
							</li>
							<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad) && nombre_ciudad.length) { %>
								<li><span class="light-text text-xsm"><i class="mdi mdi-map-marker-radius"></i><%- nombre_ciudad %>, <%- nombre_pais %></span></li>
							<% } %>
						</ul>
					</li>
				</ul>
			</div>

			<div class="content-item-carduser">
				<dl class="inner-sections-carduser">
					<dd>
						<p class="block-text-small"><%- nombre_especialidad %></p>
					</dd>
					<dd>
						<div class="section-description-card section-footer">
							<label class="text-sm clearfix">
								En qué puedo ayudar:
							</label>
							<% if(specialties.length) { %>
								<ul class="no-bullet">
									<% _.each(specialties, function (specialty) { %>
										<li><p class="block-text-small"><%- specialty.nombre_especialidad %></p></li>
									<% }) %>
								</ul>
							<% } %>
						</div>
						<br>
					</dd>
					<dd>
						<label class="text-sm clearfix">
							Última actividad hace 5 días
						</label>
						<br>
						<div class="small-12 tablet-4 medium-7 tablet-centered columns">
							<a href="<%- Route.route('mentoria.mentores.show', {'mentores': nickname_usuario}) %>" class="centered button small radius btn-shadow btn-lowerc">Ver más</a>
						</div>
					</dd>
				</dl>
			</div>
	    </div>
	</script>

	{{--  mentoring questions view --}}
	<script type="text/template" id="mentoring-viewquestions-tpl">
		<div class="row">
			<div class="small-3 columns">
				<div class="block-filters-choice">
					<label class="label single text-left">Filtra tu búsqueda</label>
					{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-filter-questions') ) !!}

						<% if(rol == 'mentor') { %>
							<ul class="views-sub-nav">
								<li class="<%- dataFilter.v == 'list' ? 'active' : '' %>">
									<a href="<%- Route.route( 'mentoria.{rol?}.preguntas.index', jQuery.extend({}, dataFilter, {'rol': 'mentor', 'v': 'list'}) ) %>" title="Ver en lista" class="button xtiny radius btn-bold">
										<i class="mdi mdi-view-list"></i>
										Lista
									</a>
								</li>
								<li class="<%- dataFilter.v == 'grid' ? 'active' : '' %>">
									<a href="<%- Route.route( 'mentoria.{rol?}.preguntas.index', jQuery.extend({}, dataFilter, {'rol': 'mentor', 'v': 'grid'}) ) %>" title="Ver en grilla" class="button xtiny radius btn-bold">
										<i class="mdi mdi-view-grid"></i>
										Grilla
									</a>
								</li>
							</ul>
						<% } %>

						<div class="list-filters-container">
							<ul class="v-list-filters no-bullet">
								<li>
									<select name="theme" class="browser-default choice-select-deselect change-choice" data-placeholder="Tema">
										<option value=""></option>
										@foreach( App\TemaMentoria::getThemes() as $key => $value)
											<option value="{{ $key }}" <%- dataFilter.theme == '{{ $key }}' ? 'selected': ''%>>{{ $value }}</option>
										@endforeach
									</select>
								</li>
								<% if(rol == 'emprendedor') { %>

								<% } else if(rol == 'mentor') { %>

									<li>
										<select name="city" class="browser-default choice-select-deselect change-choice" data-placeholder="Ciudad">
											<option value=""></option>
											@foreach( App\Ciudad::getCitiesList() as $key => $value)
												<option value="{{ $key }}" <%- dataFilter.city == '{{ $key }}' ? 'selected': ''%>>{{ $value }}</option>
											@endforeach
										</select>
									</li>
								<% } %>
							</ul>
						</div>

					{!! Form::close() !!}
				</div>
			</div>

			<div class="small-9 columns">
				<div class="wrap-pagination">
					{{-- Render Pagination--}}
				</div>

				<% if(dataFilter.v !== undefined && dataFilter.v == 'grid') { %>
					<div class="content-data-list">
						<ul id="list-mentoring-questions" class="mobile-block-grid-1 tablet-block-grid-3 browse-list-carduser">
						</ul>
					</div>
				<% } else { %>
					<table role="grid" class="table-content" id="mentoring-questions-data">
						<thead>
							<tr>
								<th width="60%" colspan="2">Necesito ayuda en</th>
								<th width="15%" class="text-center">Tema</th>
								<th width="25%" class="text-center">Evaluación</th>
							</tr>
						</thead>
						<tbody>
							<!-- Render view id:mentoring-question-tpl -->
						</tbody>
					</table>
				<% }%>

				<div class="wrap-pagination">
					{{-- Render Pagination--}}
				</div>
			</div>
		</div>
	</script>
	{{-- view mentoring questions on grid --}}
	<script type="text/template" id="mentoring-question-tpl">
	    <td class="vcenter"><i class="mdi <%- is_open ? 'mdi-lock-open-outline' : 'mdi-lock' %>"></i></td>
	    <td>
	    	<ul class="inline-list-grid">
	    		<li class="has-image">
	    			<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>">
	    				<img src="<%= imagen_usuario_emprendedor %>" alt="<%- nombre_usuario_emprendedor %>" class="rounded-img size50">
	    			</a>
	    		</li>
	    		<li>
	    			<a href="<%- mentor || emprendedor ? Route.route('mentoria.{rol?}.preguntas.show', { 'rol' : rol, 'preguntas': url_asesoria }) : '#' %>" title="<%- descripcion_asesoria %>" class="link-title"><%- window.Misc.maxLen(descripcion_asesoria, 100) %>
	    			</a>
			        <span class="thin-text text-sm">Creado 
			        	<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>"><%= window.Misc.strToNickname(nickname_usuario_emprendedor) %></a>
			        	<%- window.moment([fecha_asesoria, hora_asesoria].join(''), "YYYY MM DD HH mm ss").format("D MMMM YYYY, h:mm a") %>
			        </spa>
	    		</li>
	    	</ul>
	    </td>
	    <td class="text-center">
	    	<%- nombre_tipo_asesoria %>
	    </td>
	    <td class="text-center">
	    	<% if(mentor && !evaluation_mentor || emprendedor && !evaluation_entrepreneur ){ %>
				<a href="<%- Route.route('mentoria.preguntas.evaluacion.mentor.create', {'user': codigo_asesoria}) %>" class="centered button small radius btn-shadow btn-lowerc">Finalizar Preguntas
				</a>
			<% } %>	
	    </td>
	</script>
	{{-- view mentoring questions on list --}}
	<script type="text/template" id="mentoring-question-list-tpl">
		<div class="item-carduser-list">
			<div class="top-item-carduser">
				<ul class="carduser-info-basic">
					<li>
						<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>">
							<img src="<%= imagen_usuario_emprendedor %>" alt="<%- nombre_usuario_emprendedor %>" class="img-carduser">
						</a>
					</li>
					<li>
						<ul class="no-bullet">
							<li>
								<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>"><h6 class="bold-header carduser-name is-hovered"><%- nombre_usuario_emprendedor %></h6></a>
							</li>
							<li>
								<a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario_emprendedor %>"><span class="text-sm dark-text"><%= window.Misc.strToNickname(nickname_usuario_emprendedor) %></span></a>
							</li>
							<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad) && nombre_ciudad.length) { %>
								<li><span class="light-text text-xsm"><%- nombre_ciudad %>, <%- nombre_pais %></span></li>
							<% } %>
						</ul>
					</li>
				</ul>
			</div>

			<div class="content-item-carduser">
				<dl class="inner-sections-carduser">
					<dd>
						<div class="section-description-card section-detail">
							<label class="text-sm clearfix">
								<span class="light-text">Tema:</span>
								<span class="dark-text upper-text"><%- nombre_tipo_asesoria %></span>
								<i class="right mdi <%- is_open ? 'mdi-lock-open-outline' : 'mdi-lock' %>"></i>
							</label>
							<p class="block-text-small"><%- window.Misc.maxLen(descripcion_asesoria, 120) %></p>
						</div>
					</dd>
					{{-- <dd>
						<i class="mdi mdi-tag-outline secondary mdi-18 icon-info-card"></i>
						<span>Mercadeo, Finanzas, Informática, Innvación.</span>
					</dd> --}}
					<dd>
						<i class="mdi mdi-clipboard-text secondary mdi-18 icon-info-card"></i>
						<div class="section-description-card section-footer">

						</div>
					</dd>
				</dl>
			</div>

			<div class="bottom-item-carduser clearfix">
				<ul class="inline-list-grid">
					<li class="clearfix text-left">
						<i class="mdi mdi-calendar secondary mdi-18 icon-info-card vcenter"></i>
						<span class="light-text text-sm"><%- window.moment([fecha_asesoria, hora_asesoria].join(''), "YYYY MM DD HH mm ss").format("DD-MM-YYYY h:mm a") %></span>
					</li>
					<li class="clearfix">
						<a href="<%- Route.route('mentoria.{rol?}.preguntas.show', { 'rol' : rol, 'preguntas': url_asesoria }) %>" class="right button small white-skyblue btn-shadow btn-lowerc radius is-hovered">Ver más</a>
					</li>
				</ul>
			</div>
	    </div>
	</script>

	{{-- Section Feedback Mentoring --}}
	<script type="text/template" id="mentoring-feedback-tpl">
		<section id="becoming-mentor-section" class="with-header">
			<div id="mentor-header-content">

				{{-- header panel --}}
				<div class="header-becoming-a-mentor content-header-panel">
					<div class="small-12 tablet-4 medium-8 tablet-centered columns">	
						<ul class="inline-list-grid align-center">
							<li class="has-image">
								<div id="mentor-profile-main-image" class="wrapper-image-edit image-area-drop editable-profile-circle">
									<img src="<%- imagen_usuario_mentor %>" alt="<%- nickname_usuario_mentor %>" title="<%- nickname_usuario_mentor %>" class="image-user-profile" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
								</div>
							</li>
							<li class="has-image">
								<div id="mentor-profile-main-image" class="wrapper-image-edit image-area-drop editable-profile-circle">
									<img src="<%- imagen_usuario_emprendedor %>" alt="<%- nickname_usuario_mentor %>" title="<%- nickname_usuario_mentor %>" class="image-user-profile" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
								</div>
							</li>
							<li>
								<div class="row col-equal-height">
									<div class="mobile-9 columns">
										<ul class="carduser-info-basic">
											<li>
												<div class="hpanel-title">
													<p class="thin-header white-text">conversación de mentoría con:</p>
													<h5><span class="bold-text white-text"><%- nombre_usuario_mentor %></span></h5>
												</div>
											</li>
										</ul>
									</div>
									<div class="mobile-3 columns">
										@if (Auth::check())
											<% if(!owner){ %>
												<ul class="carduser-info-basic">
													<li>
														<a href="javascript:history.back()" title="" class="button small sky-blue bold-btn radius btn-lowerc btn-shadow"  area-title="¡Volver a preguntas!">
															<i class="mdi mdi-chevron-left icon-btn"></i>
															Volver a preguntas
														</a>
													</li>
													<% if(mentor && !evaluation_mentor || emprendedor && !evaluation_entrepreneur ){ %>
														<li>
															<a href="<%- Route.route('mentoria.preguntas.evaluacion.mentor.create', {'user': codigo_asesoria}) %>" title="" class="button small sky-blue bold-btn radius btn-lowerc btn-shadow"  area-title="¡Finalizar conversación!">
																<i class="mdi mdi-export icon-btn"></i>
																Finalizar conversación
															</a>
														</li>
													<% } %>
												</ul>
											<% } %>
										@endif
									</div>
								</div>
							</li>
						</ul>
					</div>	
				</div>
				<br></br>
				<div class="row">
					<div class="small-6 columns">
						<p class=" text-center"> Última actividad de <strong><%- short_name_mentor %></strong> hace 5 días </p>
						<div id="container-sections-mentoring">
							<br>
							<p class=" text-center">
								Creaste esta conversación de mentoría con <strong><%- short_name_mentor %></strong>, el día <%- window.moment([fecha_asesoria, hora_asesoria].join(''), "YYYY MM DD HH mm ss").format("D MMMM YYYY, h:mm a") %>
							</p>
							<p>
								<span class="bold-text gray-text">
									Emprendimiento:
								</span>
							</p>
								
							</p>
							<br>
							<h4 class="clean-header sky-blue-text">
								Documentos Adjuntos
							</h4>
							<div class="row">
								<section id="wrap-documents" class="">
									{{-- Render  Documents --}}
								</section>
							</div>
						</div>
					</div>
					<div class="small-6 columns">
						<p class=" text-center"> Última actividad de <strong><%- short_name_emprendedor %></strong> hace 4 días</p>	
						<div class="small-12 columns">
							<div class="panel-content" id="wrapper-posts-discussion">
								@if(Auth::check())
									{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-discussion-advice') ) !!}
										<div class="textarea-post-discussion clearfix">
											<textarea placeholder="Comenta aquí" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="2" pattern="max_char_textarea" class="materialize-textarea validate"></textarea>
											<label for="texto_discucion" data-error="El campo esta vació o tiene muy pocos caracteres"></label>
											<button class="right button tiny sky-blue radius btn-shadow btn-lowerc" type="submit">Comentar</button>
										</div>
										<input type="hidden" name="codigo_asesoria" value="<%= codigo_asesoria %>" />
									{!! Form::close() !!}
								@endif
								@include('public.noresults', ['message' => 'No hay discusiones'])
								<section id="discussion-posts-wrap" class="">
									{{-- Render Tasks template --}}
								</section>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</script>
	{{-- comment mentoring question --}}
	<script type="text/template" id="mentoring-comment-tpl">
		{{-- row post user data box --}}
		<div class="post-user-data-box">
			<div class="row collapse">
				<div class="small-12 columns">
					<ul class="post-user-card">
						<li>
							<a href="<%= window.Misc.urlFull( url_profile ) %>" class="post-avatar" title="<%- nombre_usuario %>">
								<img src="<%- imagen_usuario ? imagen_usuario : window._tp.thumbs.avatar() %>" alt="<%= window.Misc.strToNickname(nickname_usuario) %>" class="size60 rounded-img">
							</a>
						</li>
						<li>
							<ul class="post-user-data">
								<li>
									<a href="<%= window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" class="nickname-user-post"><%- window.Misc.strToNickname(nickname_usuario) %></a>
								</li>
								<li>
									{{-- row post content box --}}
									<div class="post-content-box">
										<div class="row collapse">
											<div class="medium-12 columns">
												<div class="text-description-post container-more"><%= retroalimentacion %></div>
											</div>
										</div>
									</div>
								</li>
								<li>
									<span class="light-text"><%- window.moment([fecha_retroalimentacion, hora_retroalimentacion].join(''), "YYYY MM DD HH mm ss").format("DD MMMM YYYY, h:mm:ss a") %></span>
									{{-- <a href=""><i class="icon icon-add-friend"></i></a> --}}
								</li>
								<% if(owner && mentor && codigo_usuario != user_comment) { %>
								<li>
									<div class="post-bottom-entry">
										<div class="row collapse">
											<div class="small-6 columns">
												<ul class="no-bullet">
													<li>
														<% if( _.isUndefined(estado_solicitud) || _.isNull(estado_solicitud) ){ %>
															<a href="#" title="Solicitar sesión de mentoría" id="request-mentoring" class="button tiny sky-blue bold-btn radius btn-lowerc btn-shadow" area-title="¡Solicitar Mentoría!">
																<i class="mdi mdi-presentation icon-btn"></i>
																Solicitar sesión de mentoría
															</a>
														<% } else if( estado_solicitud == window._tp.getState['confirm'] ) { %>
															<span href="#" title="{{ Lang::get('mentoring.invitation.confirm') }}" class="button tiny white-skyblue bold-btn radius btn-lowerc btn-shadow">
																<i class="mdi mdi-clock icon-btn"></i>
																{{ Lang::get('mentoring.invitation.confirm') }}
															</span>
														<% } %>
													</li>
												</ul>
											</div>

											<div class="small-6 columns">
												<ul class="list-icons-browse text-right">
													<% if( estado_solicitud == window._tp.getState['active'] ){ %>
														<li>
															<span class="sky-blue-text text-sm">
																<span class="bold-text text-sm"><%- window.Misc.strToNickname(nickname_usuario) %></span>
																{{ Lang::get('mentoring.this.mentor') }}
															</span>
															<span class="circle-entrepreneurship mentor small vcenter">
																<i class="mdi mdi-tie mdi-18"></i>
															</span>
														</li>
													<% } %>
												</ul>
											</div>

										</div>
									</div>
								</li>
								<% }%>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</script>
	<script type="text/template" id="mentoring-confirm-close-tpl">
		<p>{{ Lang::get('mentoring.close.confirm') }}</p>
	</script>

	<script type="text/template" id="calendar-mentoring-tpl">
		<div class="row">
			<div class="small-11 small-centered columns">
				<select name="codigo_asesor" class="chosen-select" id="chosen-advisers" data-placeholder="Seleccione un Mentor" data-chosenopts="{'url':'{{ URL::route('proyecto.mentoremprendimiento.index') }}','type':'setitems','setvalue': '','data':{'codigo_proyecto':'<%- codigo_proyecto %>'}}">
					<option value=""></option>
				</select>
			</div>
		</div>
		<div id="calendar-mentoring" class="calendar-mentoring"></div>
	</script>

	<script type="text/template" id="schedule-adviser-tpl">
		{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-schedule-adviser') ) !!}
			<div class="row">
				<div class="small-12 columns">
					<ul class="no-bullet">
						<li><%- start +' hasta '+ end %></li>
						<li><h6 class="inst-color-invert"><%- title %></h6></li>
					</ul>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<% if(stateEvent == 'available') {%>
						<textarea name="descripcion_mentoria" required placeholder="Descripción" row="2" data-abide-validator="maxWords" data-maxlen="200"></textarea>
					<% }else {%>
						<p><%- descripcion_mentoria %></p>
					<% } %>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<label for="">Objetivos</label>
					<% if(stateEvent == 'available') {%>
						<div class="row collapse">
							<div class="small-10 columns">
								<input type="text" id="target_mentoring" value="" placeholder="Agregue un objetivo">
							</div>
							<div class="small-2 columns">
								<a href="#" class="button secondary postfix add-target-schedule">+</a>
							</div>
						</div>
					<% } %>
					<ul class="targets-schedule-mentoring list-data-aside">
						<% _.each(objetivos_mentoria, function (target) { %>
						<li><%- target.texto_tag %></li>
						<% }); %>
					</ul>
				</div>
			</div>
			<div class="row">
				<% if(stateEvent == 'confirm'){ %>
					<div class="small-12 columns">
						<div data-alert class="notice-box-tp text-center warning">
							<span>
								!Pendiente para confirmar mentoría!
							</span>
							<i class="icon-alert"></i>
						</div>
					</div>
				<% }else if(stateEvent== 'available'){ %>
					<div class="small-12 medium-3 medium-offset-9 columns">
						{!! Form::submit('Solicitar', array('class' => 'button tiny expand inst-bgcolor inst-color')) !!}
					</div>
				<% }else if(stateEvent == 'confirmed'){ %>
					<div class="small-12 columns">
						<div data-alert class="notice-box-tp text-center success">
							<span>
								!La mentoría ya fue confirmada!
							</span>
							<i class="icon-alert"></i>
						</div>
					</div>
				<% } %>
			</div>
		{!! Form::close() !!}
	</script>

	{{-- ------------------ Mentoring Evaluation Templates JS -------------------- --}}
	{{-- Section Mentoring Evaluation --}}
	<script type="text/template" id="mentoring-sessions-list-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>
				<table role="grid" class="table-content" id="browse-list-mentoring-sessions" width="100%">
					<thead>
						<tr>
							<th width="30%">Descripción</th>
							<th width="20%">Fecha</th>
							<th width="20%">Estado</th>
							<th width="20%" class="text-right">Evaluación</th>
						</tr>
					</thead>
					<tbody>
						<!-- Render view id:mentoring-evaluation-item-list-tpl -->
					</tbody>
				</table>
				@include('public.noresults')
				<div class="wrap-pagination">
					<!-- Render Pagination-->
				</div>
				{{-- <div class="content-mentoring-evaluation">
				</div> --}}
			</div>
		</div>
	</script>

	{{-- item Mentoring Evaluation --}}
	<script type="text/template" id="mentoring-session-item-list-tpl">
		<td>
			<ul class="inline-list-grid">
	    		<li class="has-image">
	    			<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': mentor ? nickname_usuario_emprendedor : nickname_usuario_mentor }) ) %>" title="<%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %>">
	    				<img src="<%- mentor ? imagen_usuario_emprendedor : imagen_usuario_mentor %>" alt="<%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %>" class="rounded-img size40">
	    			</a>
	    		</li>
	    		<li>
	    			<a href="<%- Route.route('mentoria.{rol?}.sesiones.show', { 'rol' : rol, 'sesiones': url_mentoria }) %>" class="link-title" ><%- window.Misc.maxLen(descripcion_mentoria, 100) %></a>
			        <span class="thin-text text-sm"><%- mentor ? '{{ Lang::get('mentoring.rol.entrepreneur') }}' : '{{ Lang::get('mentoring.rol.mentor') }}' %>
			        	<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': mentor ? nickname_usuario_emprendedor : nickname_usuario_mentor }) ) %>" title="<%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %>"><%= window.Misc.strToNickname(mentor ? nickname_usuario_emprendedor : nickname_usuario_mentor) %></a>
			        </spa>
	    		</li>
	    	</ul>
	    </td>
		<td>
			<span class="light-text text-sm">desde:
				<strong class="dark-text"><%- window.moment(fecha_evento, "YYYY-MM-DD HH:mm:ss").format("YYYY-MM-DD") %></strong>
				<span class="thin-text dark-text"><%- window.moment(hora_inicio_evento, "HH:mm:ss").format("h:mm a") %></span>
			</span>
			<br>
			<span class="light-text text-sm">hasta:
				<strong class="dark-text"><%- window.moment(fecha_fin_evento, "YYYY-MM-DD HH:mm:ss").format("YYYY-MM-DD") %></strong>
				<span class="thin-text dark-text"><%- window.moment(hora_fin_evento, "HH:mm:ss").format("h:mm a") %></span>
			</span>
		</td>
		<td>
		<% if(mentor) { %>
			<% if(estado_evento == window._tp.getState['confirm']) { %>
				<a href="#" id= "button-confirm-sesion" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Confirmar">Confirmar</a>
				<a href="#" id= "button-cancel-sesion" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Cancelar">Cancelar</a>
			<% }else{ %>
				<%- nombre_estado %>
			<% } %>
			{{-- Entrepreneurs --}}
		<% }else { %>
			<% if(estado_evento == window._tp.getState['confirm']) { %>
				<a href="#" id= "button-cancel-sesion" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Cancelar">Cancelar</a>
			<% }else{ %>
				<%- nombre_estado %>
			<% } %>
		<% } %>
		</td>
		<td class="text-right">
			<% if(evaluacion) { %>
				{{-- Mentor Evaluation --}}
				<% if(mentor) { %>
					<% if(_.isUndefined(codigo_evaluacion_tarea) || _.isNull(codigo_evaluacion_tarea)) { %>
						<a href="<%= Route.route( 'mentoria.{rol?}.sesiones.calificacion.create',{'rol' : 'mentor', m: url_mentoria}) %>" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Evaluar emprendedor">Evaluar Emprendedor</a>
					<% }else{ %>
						<span class="button xtiny white disabled btn-shadow btn-lowerc radius disabled">Ya has evaluado a este emprendedor</span>
					<% } %>
				{{-- Entrepreneur Evaluation --}}
				<% } else if(_.isUndefined(codigo_evaluacion_mentoria) || _.isNull(codigo_evaluacion_mentoria)) { %>
					<a href="<%= Route.route( 'mentoria.{rol?}.sesiones.evaluacion.create', {'rol' : 'emprendedor', m: url_mentoria}) %>" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Evaluar emprendedor">Evaluar Mentor</a>
				<% }else{ %>
					<span class="button xtiny white disabled btn-shadow btn-lowerc radius disabled">Ya has evaluado a este mentor</span>
				<% } %>
			<% } %>
		</td>
	</script>

	{{-- item Mentoring Session --}}
	<script type="text/template" id="mentoring-session-tpl">

		<div id="container-mentoring-session" class="container-mentoring-session">
			<a href="javascript:history.back()" title="Regresar" class="right button small white-skyblue btn-shadow btn-lowerc radius"><i class="mdi mdi-arrow-left icon-btn"></i>Regresar</a>

			<div class="top-mentoring-session">

				<div class="container-users-session">
					<div class="row">
						<div class="tablet-8 tablet-centered columns">

							<div class="row valign-middle">
								<div class="mobile-5 columns">
									<ul class="inline-list-grid card-user-evaluated">
										<li class="text-right">
											<span class="bold-text text-md dark-text"><%- nombre_usuario_mentor %></span>
											<% if(emprendedor && evaluacion) { %>
												<% if(_.isUndefined(codigo_evaluacion_mentoria) || _.isNull(codigo_evaluacion_mentoria)) { %>
													<a href="<%= Route.route( 'mentoria.{rol?}.sesiones.evaluacion.create', {'rol' : 'emprendedor', m: url_mentoria}) %>" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Evaluar emprendedor">Evaluar Mentor</a>
												<% }else{ %>
													<span class="button xtiny white disabled btn-shadow btn-lowerc radius disabled">Ya has evaluado a este mentor</span>
												<% } %>
											<% } %>
										</li>
										<li class="has-image">
											<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_mentor }) ) %>" title="<%= window.Misc.strToNickname(nickname_usuario_mentor) %>" class="wrap-avatar-circle-mentoring">
												<img src="<%= imagen_usuario_mentor %>" alt="<%= nombre_usuario_mentor %>" class="rounded-img size50" />
												<span class="circle-entrepreneurship mentor xsmall">
													<i class="mdi mdi-tie"></i>
												</span>
											</a>
										</li>
									</ul>
								</div>
								<div class="mobile-2 columns text-center">
									<span class="icon-circle large sky-blue circle-shadow">
										<i class="mdi mdi-presentation mdi-42"></i>
									</span>
								</div>
								<div class="mobile-5 columns">
									<ul class="inline-list-grid card-user-evaluated">
										<li class="has-image">
											<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_emprendedor }) ) %>" title="<%= window.Misc.strToNickname(nickname_usuario_emprendedor) %>" class="wrap-avatar-circle-mentoring">
												<img src="<%= imagen_usuario_emprendedor %>" alt="<%= nombre_usuario_emprendedor %>" class="rounded-img size50" />
												<span class="circle-entrepreneurship entrepreneur xsmall">
													<i class="mdi mdi-lightbulb"></i>
												</span>
											</a>
										</li>
										<li class="text-left">
											<span class="bold-text text-md dark-text"><%- nombre_usuario_emprendedor %></span>
											<% if(mentor && evaluacion) { %>
												<% if(_.isUndefined(codigo_evaluacion_tarea) || _.isNull(codigo_evaluacion_tarea)) { %>
													<a href="<%= Route.route( 'mentoria.{rol?}.sesiones.calificacion.create',{'rol' : 'mentor', m: url_mentoria}) %>" class="button xtiny sky-blue btn-shadow btn-lowerc radius" title="Evaluar emprendedor">Evaluar Emprendedor</a>
												<% }else{ %>
													<span class="button xtiny white disabled btn-shadow btn-lowerc radius disabled">Ya has evaluado a este emprendedor</span>
												<% } %>
											<% } %>
										</li>
									</ul>
								</div>
							</div>

						</div>
					</div>
				</div>

				<div class="row">
					<div class="tablet-7 tablet-centered columns">
						<p class="light-text text-sm clean-bottom text-center">
							<em>Sesión de mentoría con</em>
							<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': mentor ? nickname_usuario_emprendedor : nickname_usuario_mentor }) ) %>" title="<%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %>" class="bold-text"><%- mentor ? nombre_usuario_emprendedor : nombre_usuario_mentor %></a> <em>Iniciada el
							<span class="dark-text"><%- window.moment([fecha_evento, hora_inicio_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("LLLL") %></span> finaliza el
							<span class="dark-text"><%- window.moment([fecha_fin_evento, hora_fin_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("LLLL") %></span></em>
						</p>
					</div>
				</div>
			</div>

			<hr>

			<div class="row">
				<div class="small-12 columns">
					<h5 class="bold-header dark-text">Descripción de sesión</h5>
					<p><%- descripcion_mentoria %></p>

					<div class="clearfix">
						<h5 class="bold-header dark-text">Objetivos</h5>
						<ol class="list-separator list-ordering light-text">
							<% _.each(objetivos, function (target) { %>
								<li><span class="dark-text bold-text text-md"><%- target.descripcion_objetivo_mentoria %></span></li>
							<% }); %>
						</ol>
					</div>

					<div class="clearfix">
						<h5 class="bold-header dark-text">Acuerdos</h5>

						<% if(mentor){ %>
							<div id="task-mentoring-form">
								{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-task-mentoring') ) !!}
									<div class="row">
										<div class="small-11 columns">
											<input type="text" name="descripcion_tarea_mentoria" value="" placeholder="Ingresa un acuerdo aquí" required="required">
											<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
										</div>
										<div class="small-1 columns">
											<button class="left md-circle inst-bgcolor xsmall" type="submit">
												<i class="mdi mdi-plus mdi-24"></i>
											</button>
										</div>
									</div>
									<input type="hidden" name="codigo_mentoria" value="<%= codigo_mentoria %>" />
								{!! Form::close() !!}
							</div>
						<% } %>

						<ol id="container-task-detail" class="list-separator list-ordering light-text">
							{{-- Render Tasks template --}}
						</ol>
					</div>
				</div>
			</div>

		</div>
	</script>
	{{-- Section Tasks Mentoring --}}
	<script type="text/template" id="mentoring-task-tpl">
		<span class="dark-text bold-text text-md"><%- descripcion_tarea_mentoria %></span>
		<% if(mentor){ %>
			<a href="#" title="Eliminar Tarea" class="right close content-close remove-task-mentoring" >&#215;</a>
		<% } %>
	</script>
	{{-- section Confirm Remove Task --}}
	<script type="text/template" id="task-mentoring-confirm-remove-tpl">
		<p>{{ Lang::get('mentoring.task.remove.confirm') }}</p>
	</script>

	{{-- section Eval Session Mentoring --}}
	<script type="text/template" id="mentoring-eval-session-tpl">
		<div id="container-mentoring-eval-session">
			<div class="row">
				<div class="mobile-7 columns">
					<ul class="inline-list-grid align-top card-user-session">
						<li class="has-image">
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_mentor }) ) %>" title="<%= window.Misc.strToNickname(nickname_usuario_mentor) %>">
								<img src="<%= imagen_usuario_mentor %>" alt="<%= nombre_usuario_mentor %>" class="size60" />
							</a>
						</li>
						<li>
							<h6 class="clean-header bold-header"><a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_mentor }) ) %>"><%- nombre_usuario_mentor %></a></h6>
							<span class="thin-text dark-text text-md"><%- window.Misc.strToNickname(nickname_usuario_mentor) %></span>
							<br>
							<span class="bold-text text-sm"><i class="mdi mdi-tie mdi-18 vbottom"></i>Mentor</span>
						</li>
					</ul>
				</div>
				<div class="mobile-5 columns">
					<a href="javascript:history.back()" title="Regresar" class="right button small white-skyblue btn-shadow btn-lowerc radius"><i class="mdi mdi-arrow-left icon-btn"></i>Regresar</a>
				</div>
			</div>

			<hr>

			<div class="row">

				<div class="small-12 columns">
					<h5 class="bold-header dark-text">Descripción</h5>
					<em class="text-sm">
						<%- window.moment([fecha_evento, hora_inicio_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("dddd, MMMM Do YYYY, h:mm:ss a") %> &#8260;
						<%- window.moment([fecha_fin_evento, hora_fin_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("dddd, MMMM Do YYYY, h:mm:ss a") %>
					</em>
					<p><%- descripcion_mentoria %></p>
					<div class="clearfix">
						<h5 class="bold-header dark-text">Objetivos</h5>
						<ol class="list-separator list-ordering light-text">
							<% _.each(objetivos, function (target) { %>
								<li><span class="dark-text bold-text text-md"><%- target.descripcion_objetivo_mentoria %></span></li>
							<% }); %>
						</ol>
					</div>

					<div class="clearfix">
						<h5 class="bold-header dark-text">Evaluación</h5>

						{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-create-eval') ) !!}
							<div class="row">
								<div class="small-12 columns">
									<label class="label-terms">Comentario</label>
									<textarea placeholder="Comentario Mentoria" required="required" name="comentario__evaluacion_mentoria" cols="50" rows="4" pattern="max_char_textarea"></textarea>
									<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
									<input type="hidden" name="codigo_mentoria" value="<%= codigo_mentoria %>" />
								</div>
							</div>

							<div class="row">
								<div class="small-12 columns">
									<label class="label-terms">Items Mentoria</label>
									<ul id="container-session-items-mentoring" class="list-separator list-ordering light-text no-bullet">
										{{-- Render Tasks template --}}
									</ul>
								</div>
							</div>
							<div class="row">
								<div class="small-2 small-centered columns">
									<button class="button expand medium radius sky-blue btn-shadow" type="submit">Evaluar</button>
								</div>
							</div>
						{!! Form::close() !!}

					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Item Eval Session Mentoring --}}
	<script type="text/template" id="mentoring-session-item-detail-tpl">
		<div class="clearfix">
			<a data-dropdown="drop-evaluation-<%- codigo_item_general_mentoria %>" data-options="align:top;is_hover:true;" aria-expanded="false" class="dark-text bold-text text-md"><%- nombre_item_general_mentoria %>
			</a>
			<ul id="drop-evaluation-<%- codigo_item_general_mentoria %>" class="md-dropdown" data-dropdown-content aria-hidden="true" >
				<%= descripcion_item_general_mentoria %>
			</ul>
			<div class="right stars-rating">
				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_1" value="1" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_1" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_2" value="2" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_2" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_3" value="3" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_3" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_4" value="4" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_4" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>" id="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_5" value="5" required="required" class="check-star">
				<label for="evaluacion_item_mentoria_<%- codigo_item_general_mentoria %>_5" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>
			</div>
		</div>
	</script>

	{{-- section Calification Task Mentoring --}}
	<script type="text/template" id="mentoring-calification-task-tpl">
		<div id="">

			<div class="row">
				<div class="mobile-7 columns">
					<ul class="inline-list-grid align-top card-user-session">
						<li class="has-image">
							<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_emprendedor }) ) %>" title="<%= window.Misc.strToNickname(nickname_usuario_emprendedor) %>">
								<img src="<%= imagen_usuario_emprendedor %>" alt="<%= nombre_usuario_emprendedor %>" class="size60" />
							</a>
						</li>
						<li>
							<h6 class="clean-header bold-header"><a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario_emprendedor }) ) %>"><%- nombre_usuario_emprendedor %></a></h6>
							<span class="thin-text dark-text text-md"><%- window.Misc.strToNickname(nickname_usuario_emprendedor) %></span>
							<br>
							<span class="bold-text text-sm"><i class="mdi mdi-lightbulb mdi-18 vbottom"></i>Emprendedor</span>
						</li>
					</ul>
				</div>
				<div class="mobile-5 columns">
					<a href="javascript:history.back()" title="Regresar" class="right button small white-skyblue btn-shadow btn-lowerc radius"><i class="mdi mdi-arrow-left icon-btn"></i>Regresar</a>
				</div>
			</div>

			<hr>

			<div class="row">

				<div class="small-12 columns">
					<h5 class="bold-header dark-text">Descripción</h5>
					<em class="text-sm">
						<%- window.moment([fecha_evento, hora_inicio_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("dddd, MMMM Do YYYY, h:mm:ss a") %> &#8260;
						<%- window.moment([fecha_fin_evento, hora_fin_evento].join(' '), "YYYY-MM-DD HH:mm:ss").format("dddd, MMMM Do YYYY, h:mm:ss a") %>
					</em>
					<p><%- descripcion_mentoria %></p>

					<div class="clearfix">
						<h5 class="bold-header dark-text">Objetivos</h5>
						<ol class="list-separator list-ordering light-text">
							<% _.each(objetivos, function (target) { %>
								<li><span class="dark-text bold-text text-md"><%- target.descripcion_objetivo_mentoria %></span></li>
							<% }); %>
						</ol>
					</div>

					<div class="clearfix">
						{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-calification-task-mentoring') ) !!}
							<div class="row">
								<div class="small-12 columns">
									<h5 class="bold-header dark-text">Tareas Mentoria</h5>
									<ul id="container-calification-task-detail" class="list-separator list-ordering no-bullet">
										{{-- Render Tasks template --}}
									</ul>
								</div>
							</div>
							<div class="row">
								<div class="small-12 columns">
									<label class="label-terms">Comentario</label>
									<textarea placeholder="Comentario Tarea" required="required" name="comentario_evaluacion_tarea" cols="50" rows="4" pattern="max_char_textarea"></textarea>
									<small class="error">El campo esta vació o tiene muy pocos caracteres</small>
									<input type="hidden" name="codigo_mentoria" value="<%= codigo_mentoria %>" />
								</div>
							</div>
							<div class="row">
								<div class="small-2 small-centered columns">
									<button class="button expand medium radius sky-blue btn-shadow" type="submit">Evaluar</button>
								</div>
							</div>
						{!! Form::close() !!}
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Item Calification Tasks Mentoring --}}
	<script type="text/template" id="mentoring-calification-task-detail-tpl">

		<div class="clearfix">
			<span class="dark-text bold-text text-md"><%- descripcion_tarea_mentoria %></span>
			<div class="right stars-rating">
				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_1" value="1" required="required" >
				<label for="evaluacion_tarea_<%-item %>_1" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_2" value="2" required="required">
				<label for="evaluacion_tarea_<%-item %>_2" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_3" value="3" required="required">
				<label for="evaluacion_tarea_<%-item %>_3" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>


				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_4" value="4" required="required">
				<label for="evaluacion_tarea_<%-item %>_4" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>

				<input type="radio" name="evaluacion_tarea_<%-item %>" id="evaluacion_tarea_<%-item %>_5" value="5" required="required">
				<label for="evaluacion_tarea_<%-item %>_5" class="label-terms"><i class="mdi mdi-star sky-blue"></i></label>
			</div>
		</div>
	</script>

	{{-- section Confirm Remove Mentoring --}}
	<script type="text/template" id="mentoring-confirm-remove-tpl">
		<p>{{ Lang::get('mentoring.remove.mentoring.confirm') }}</p>
	</script>

	{{-- Section Create Mentor --}}
	<script type="text/template" id="mentoring-confirm-remove-tpl">
		<p>{{ Lang::get('mentoring.remove.mentoring.confirm') }}</p>
	</script>
	<script type="text/template" id="profile-mentor-tpl">
		@include('core.mentoring.form.creatementor')
	</script>

	{{-- Image Profile template --}}
	<script type="text/template" id="main-image-profile-mentor-tpl">
		<img src="<%- imagen_usuario %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="image-user-profile" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
		<% if(owner){ %>
			<button id="change-image-mentor-profile" class="edit-photo change-photo icon-circle white xsmall icon-21 circle-shadow">
				<div class="edit-photo-content">
					<i class="mdi mdi-pencil gray-light"></i>
				</div>
			</button>
		<% } %>
		<input type="hidden" id="imagen_usuario" name="imagen_usuario" value="<%- imagen_usuario %>">
	</script>

	{{-- Section Detail Mentor --}}
	<script type="text/template" id="mentor-detail-tpl">
		<% if(owner){ %>
			{{-- dropdown edit form --}}
			<div id="drop-edit-form" data-dropdown-content class="md-dropdown drop-editing content medium" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-alt" data-dropdown-content class="md-dropdown content medium" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
			<div id="drop-edit-form-lg" data-dropdown-content class="md-dropdown content large" aria-hidden="true">
				{{-- Render profile edit form --}}
			</div>
		<% } %>	
		<section id="becoming-mentor-section" class="with-header">
			<div id="mentor-header-content" class="<%- owner ? 'editable' : '' %>">
				{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-mentor-profile') ) !!}
				{{-- header panel --}}
				<div class="header-becoming-a-mentor content-header-panel">
					<div class="small-12 tablet-4 medium-8 tablet-centered columns">	
						<ul class="inline-list-grid align-center">
							<li class="has-image">
								<div id="mentor-profile-main-image" class="wrapper-image-edit image-area-drop editable-profile-circle">
									{{-- Render image template--}}
								</div>
							</li>
							<li>
								<div class="row col-equal-height">
									<div class="mobile-9 columns">
										<ul class="carduser-info-basic">
											<li><h4 class="white-text"> <%- nombre_usuario %></h4> </li>
											<li>
												<p class="white-text"><a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>"><%= window.Misc.strToNickname(nickname_usuario) %></a>
													<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad) && nombre_ciudad.length) { %>
													<%- nombre_ciudad %>, <%- nombre_pais %>
													<% } %>
												</p>
											</li>
											<li>
												<div id="mentor-expertise-container" class="editable-item">
													{{-- Render info expertise --}}
												</div>
											</li>
										</ul>
									</div>
									<div class="mobile-3 columns">
										@if (Auth::check())
											<% if(!owner){ %>
												<ul class="carduser-info-basic">
													<li>
														<a href="#" title="" id="request-mentoring" class="button small sky-blue bold-btn radius btn-lowerc btn-shadow"  area-title="¡Solicitar Mentoría!">
															<i class="mdi mdi-presentation icon-btn"></i>
															Solicitar mentoría
														</a>
													</li>
													<li>
														<a href="#" title="" id="recommendation-mentor" class="button small sky-blue bold-btn radius btn-lowerc btn-shadow"  area-title="¡Solicitar Mentoría!">
															<i class="mdi mdi-human-greeting"></i>
															Recomendar a un colega
														</a>
													</li>
												</ul>
											<% } %>
										@endif
									</div>
								</div>
							</li>
						</ul>
					</div>	
				</div>
				<br></br>
				<div class="row">
					<div class="small-6 columns">
						<p class=" text-center"> Última actividad hace 5 días </p>
						<div id="container-sections-mentoring">
							<br>
							<h4 class="clean-header sky-blue-text">
								En qué puedo ayudar
							</h4>
							<div id="mentor-asisstance-container" class="editable-item">
								{{-- Render info assistance--}}
							</div>
							<br>
							<h4 class="clean-header sky-blue-text">
								Mi experiencia
							</h4>
							<div id="mentor-experience-container" class="editable-item">
								{{-- Render info experience--}}
							</div>
						</div>
					</div>
					<div class="small-6 columns">
						<p class=" text-center"> Ver perfil de <a href="<%- window.Misc.urlFull( url_profile ) %>" title="<%- nombre_usuario %>" target="_blank"><%- nombre_usuario %></a></p>	
						<div id="container-sections-mentoring">
							<br>
							<div id="mentor-specialities-container" class="input-field">
								<h4 class="thin-header sky-blue-text">Especialidades (áreas de experiencia)</h4>
								<% if(owner){ %>
									<select name="codigo_especialidad" id="codigo_especialidad" class="choice-filter-specialities" placeholder="Seleccione una especialidad" data-placeholder="Seleccione una especialidad">
										<option value="" selected disabled>Seleccione una especialidad</option>
										@foreach( App\Especialidad::getSpecialties() as $key => $value)
											<option value="{{ $key }}">{{ $value }}</option>
										@endforeach
									</select>
								<% } %>		
								<div class="content-data-list content-specialities-list">
									<ul class="list-info-editing list-specialities-mentor disc text-md">
										{{-- Render views item of specialities --}}
									</ul>
								</div>
							</div>
							<br>
							<div id="mentor-economic-sector-container" class="input-field">
								<h4 class="thin-header sky-blue-text">Sectores Económicos (industrias)</h4>
								<% if(owner){ %>
									<select name="codigo_sector_economico" id="codigo_sector_economico" class="choice-filter-economic-sector" data-placeholder="Selecciona sector económico" placeholder="Selecciona sector económico">
										<option value="" selected disabled>Seleccione sector económico</option>
										@foreach( App\SectorEconomico::getSectors() as $sector)
											<option value="{{ $sector->codigo_sector_economico }}">{{ $sector->nombre_sector_economico }}</option>
										@endforeach
									</select>
								<% } %>	
								<div class="content-data-list content-economic-sector-list">
									<ul class="list-info-editing list-economic-sector-mentor disc text-md">
										{{-- Render views item of economic-sector --}}
									</ul>
								</div>
							</div>			
						</div>
					</div>
				</div>
				{!! Form::close() !!}
			</div>
		</section>	
	</script>

	<script type="text/template" id="economic-sector-item-tpl">
		<em><%- nombre_sector_economico %></em>ddd
		<% if(owner){ %>
			<a href="#" title="Borrar" class="close remove-economic-sector">&#215;</a>
		<% } %>	
	</script>

	<script type="text/template" id="specialities-item-mentor-tpl">
		<em><%- nombre_especialidad %></em>
		<% if(owner){ %>
			<a href="#" title="Borrar" class="close remove-specialities">&#215;</a>
		<% } %>		
	</script>

	<script type="text/template" id="evaluation-mentor-tpl">
		<div class="row">
			<div class="small-12 columns">
				<section id="becoming-mentor-section" class="panel-content with-header">
					{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-mentor-evaluation') ) !!}
						{{-- header panel --}}
						<div class="header-becoming-a-mentor content-header-panel">
							<ul class="inline-list-grid align-center">
								<li class="has-image">
									<div id="mentor-profile-main-image" class="wrapper-image-edit image-area-drop editable-profile-circle">
										<img src="<%- emprendedor ? imagen_usuario_mentor : imagen_usuario_emprendedor %>" alt="<%- emprendedor ? nickname_usuario_mentor : nickname_usuario_emprendedor %>" title="<%- emprendedor ? nickname_usuario_mentor : nickname_usuario_emprendedor %>" class="image-user-profile" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
									</div>
								</li>
								<li>
									<div class="hpanel-title">
										<p class="thin-header white-text">Evalúa a tu <%- emprendedor ? 'Mentor' : 'Emprendedor' %></p>
										<h5><span class="bold-text white-text"><%- emprendedor ? nombre_usuario_mentor :  nombre_usuario_emprendedor %></span></h5>
									</div>
								</li>
							</ul>
						</div>

						<div class="row">
							<div class="small-12 columns">
								<div class="row">
									<div class="small-12 columns">
										<ul id="" class="list-separator list-ordering light-text no-bullet">
											@foreach(App\ItemGeneralMentoria::getItemMentoriaList() as $itemeval)
												<% if( {{ $itemeval->tipo_item_general_mentoria }} == window._tp.typeItemMentoring[ (emprendedor ? 'mentor' : 'entrepreneurship') ]) {  %>
													<li> 
														<div class="clearfix" data-dropdown="drop-evaluation-{{$itemeval->codigo_item_general_mentoria}}" aria-controls="drop-evaluation-{{$itemeval->codigo_item_general_mentoria}}" data-options="align:top;is_hover:true;" aria-expanded="false">
															<a  class="text-md sky-blue-text">{{ $itemeval->nombre_item_general_mentoria }}</a>
															<div id="drop-evaluation-{{$itemeval->codigo_item_general_mentoria}}" class="md-dropdown content" data-dropdown-content aria-hidden="true" >
																{{ $itemeval->descripcion_item_general_mentoria }}
															</div>
															<div class="right">{{--stars-rating stars-30--}}
																<input type="radio" name="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}" id="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_5" value="5" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_5" class="label-terms"><i class="mdi mdi-star"></i></label>
																<input type="radio" name="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}" id="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_4" value="4" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_4" class="label-terms"><i class="mdi mdi-star"></i></label>
																<input type="radio" name="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}" id="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_3" value="3" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_3" class="label-terms"><i class="mdi mdi-star"></i></label>
																<input type="radio" name="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}" id="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_2" value="2" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_2" class="label-terms"><i class="mdi mdi-star"></i></label>
																<input type="radio" name="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}" id="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_1" value="1" required="required" class="check-star">
																<label for="evaluacion_item_asesoria_{{$itemeval->codigo_item_general_mentoria}}_1" class="label-terms"><i class="mdi mdi-star"></i></label>
															</div>
														</div> 
													</li>
												<% } %>	
											@endforeach
										</ul>	
									</div>
								</div>
								<div class="row">
									<div class="small-8 columns">
										<h4 class="thin-header sky-blue-text">Comentario</h4>
										<div class="input-field">
											<textarea required name="comentario_evaluacion_asesoria" id="comentario_evaluacion_asesoria" cols="50" rows="2" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"></textarea>
											<label for="comentario_evaluacion_asesoria">Descripción</label>
										</div>	
									</div>
									<div class="small-4 columns">
										<select name="tipo_comentario_evaluacion" id="tipo_comentario_evaluacion" class="browser-default choice-select" data-placeholder="Elige si tu comentario es positivo, negativo o neutral" data-abide-validator="requiredOf" data-requiredof="cometario_evaluacion_asesoria">
											<option value=""></option>
				 							@foreach( App\Comentario::$evaluation as $key => $value)
												<option value="{{ $key }}">{{ $value }}</option>
											@endforeach
										</select>
									</div>
								</div>

								<div class="row">
									<div class="small-12 tablet-4 medium-2 tablet-centered columns save-section">
										{!! Form::submit('Evaluar', ['class' => 'button small sky-blue expand btn-shadow radius']) !!}
									</div>
								</div>
							</div>
						</div>
					{!! Form::close() !!}
				</section>
			</div>
		</div>
	</script>

@stop
