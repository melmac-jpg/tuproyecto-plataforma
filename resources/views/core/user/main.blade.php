@extends('core.user.user')

@section('user.content')

<script type="text/template" id="user-profile-tpl">
	{{-- header profile --}}
	<div id="profile-header-content" class="<%- owner ? 'editable' : '' %>">
		<div class="row">
			<div class="small-12 columns">
				<div class="profile-basic-info">
					<div class="row">
						<div class="tablet-2 columns">
							<div id="profile-picture-avatar">
								<img src="<%- imagen_usuario %>" alt="<%- nombre_usuario %>" title="<%- nombre_usuario %>" class="image-user-profile">
								<% if(owner){ %>
									<button id="change-photo-user" class="edit-photo change-photo small">
										<div class="edit-photo-content">
											<i class="mdi mdi-camera"></i>
											<span>Añadir una foto</span>
											<span class="editing-photo-message">Cambiar foto</span>
										</div>
									</button>
								<% } %>
							</div>
						</div>

						<div class="tablet-10 columns">
							<div class="profile-info-detail">
								<div class="row col-equal-height">
									<div class="mobile-9 columns">
										<div id="user-name-container" class="editable-item">
											<h4 class="name-user-profile purple-blue edit-field bold-header" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="name">
												<span class="field-text"><%- [nombre_usuario, primer_apellido_usuario, segundo_apellido_usuario].join(' ') %></span>
												<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
											</h4>
										</div>

										<div id="user-location-container" class="editable-item clearfix">
											<span class="location-user-profile edit-field left" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location">
												<a href="#" class="nickname-user-profile"><%- window.Misc.strToNickname(nickname_usuario) %></a>

												<span>&frasl;</span>

												<% if(!_.isUndefined(nombre_ciudad) && !_.isNull(nombre_ciudad)) { %>
													<span class="text-location light-text field-text"><%- nombre_ciudad %>, <%- nombre_pais %></span>
												<% } %>
												<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
											</span>
										</div>

										<% if( (!_.isUndefined(profesion_usuario) && !_.isNull(profesion_usuario) ) || owner) { %>
											<div id="user-sector-container" class="editable-item">
												<span class="sector-user-profile edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="location">
													<span class="field-text"><%- profesion_usuario %></span>
													<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
												</span>
											</div>
										<% } %>

										<div id="user-biography-container" class="editable-item">
											<div class="content-description-profile field-for-edit edit-field clearfix" data-edit-template="biography">
												<p class="block-text-xmedium"><%- window.Misc.maxLen(biografia_usuario, 235) %></p>
												<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
											</div>
											<div class="field-editing">
												{{-- Render template edit form--}}
											</div>
										</div>
									</div>
									<div class="mobile-3 columns">
										@if (Auth::check())
											<% if(!owner && mentor){ %>
												<a href="#" title="" id="request-mentoring" class="button small sky-blue bold-btn radius btn-lowerc btn-shadow"  area-title="¡Solicitar Mentoría!">
													<i class="mdi mdi-presentation icon-btn"></i>
													Solicitar una mentoría
												</a>
											<% } %>
										@endif
									</div>
								</div>

								<hr>
								<div class="row">
									<div class="small-12 columns">
										<div id="user-entrepreneurship-container" class="editable-item left">
											<div class="content-entrepreneurship-profile edit-field clearfix" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="rol">
												<ul class="list-circles-entrepreneurship">
													@foreach(App\RolInstitucion::getRoles() as $rol)
														<% if( $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 || owner ){ %>
															<li class="rol-type-{{ $rol->id }} <%- $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ? 'has-rol' : '' %>">
																<span class="circle-entrepreneurship">
																	<i class="{{ $rol->icono_rol ?: 'mdi mdi-checkbox-blank-circle' }}"></i>
																</span>
																<em>{{ $rol->title }}</em>
															</li>
														<% } %>
													@endforeach
												</ul>
												<button class="edit-field-button"><i class="mdi mdi-pencil"></i></button>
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
							<li class="tab-title <%- tab=='muro' ? 'active' : '' %>">
								<a href="#user-wall" title="Muro" class="get-wall-user" aria-controls="user-wall">Muro</a>
							</li>
						@endif
						<li class="tab-title <%- tab=='basico' ? 'active' : '' %>">
							<a href="#user-data" title="Datos personales" class="get-databasic-user" aria-controls="user-data">Datos personales</a>
						</li>
						@if (Auth::check())
							<li class="tab-title <%- tab=='proyectos' ? 'active' : '' %>">
								<a href="#user-projects" title="Emprendimientos" class="get-projects-user" aria-controls="user-projects">Emprendimientos</a>
							</li>
							<li class="tab-title  <%- tab=='contactos' ? 'active' : '' %>">
								<a href="#user-contacts" title="Contactos" class="get-contacts-user" aria-controls="user-contacts">Contactos</a>
							</li>
						@endif
						<% if(owner){ %>
							<!-- <li class="tab-title  <%- tab=='mensajes' ? 'active' : '' %>">
								<a href="#user-messages" title="Mensajes" class="get-messages-user" aria-controls="user-messages">Mensajes</a>
							</li> -->
							<!-- <li class="tab-title <%- tab=='grupos' ? 'active' : '' %>">
								<a href="#user-teams" title="Grupos" class="get-teams-user" aria-controls="user-teams">Grupos</a>
							</li> -->
							<!--<li class="tab-title <%- tab=='encuestas' ? 'active' : '' %>">
								<a href="#user-surveys" title="Encuestas" class="get-surveys-user" aria-controls="user-surveys">Encuestas</a>
							</li>-->
							<li class="tab-title <%- tab=='calendario' ? 'active' : '' %>">
								<a href="#user-calendar" title="Calendario" class="get-calendar-user" aria-controls="user-calendar">Calendario</a>
							</li>
						<% } %>
					</ul>
				</div>
			</div>
		</div>
	</div>

	{{-- content profile --}}
	<div id="user-profile-content">
		<div class="row">
			<div class="small-2 columns">
				<aside class="data-aside data-aside-left">
					<div id="profile-settings" class="inner-data-side sticky-aside panel-info with-title <%- owner ? 'editable' : '' %>">
						<h6 class="title-panel"><%- window.Misc.strToNickname(nickname_usuario) %></h6>
						<ul class="list-separator no-bullet">
							<li class="clearfix">
								<div id="user-socials-container" class="left text-left" >
									<ul class="socials-user-profile">
										<li>
											<a href="<%- twitter_usuario %>" title="Twitter" class="<%- twitter_usuario ? 'twitter' : 'disabled' %>" target="_blank"><i class="mdi mdi-twitter mdi-18 <%- twitter_usuario ? 'twitter' : '' %>"></i></a>
										</li>
										<li>
											<a href="<%- facebook_usuario %>" title="Facebook" class="<%- facebook_usuario ? 'facebook' : 'disabled' %>" target="_blank"><i class="mdi mdi-facebook mdi-18 <%- facebook_usuario ? 'facebook' : '' %>"></i></a>
										</li>
										<li>
											<a href="<%- linkedin_usuario %>" title="Linkedin" class="<%- linkedin_usuario ? 'linkedin' : 'disabled' %>" target="_blank"><i class="mdi mdi-linkedin mdi-18 <%- linkedin_usuario ? 'linkedin' : '' %>" ></i></a>
										</li>
									</ul>
									<button class="edit-field-button edit-field" data-dropdown="drop-edit-form" aria-controls="drop-edit-form" data-options="align:right" aria-expanded="false" data-edit-template="socials"><i class="mdi mdi-pencil"></i></button>
								</div>
							</li>
							<% if(owner){ %>
							<li>
								<a href="#user-preferences" class="light-text text-xmd get-preferences-user" aria-controls="user-preferences">
									<i class="mdi mdi-settings mdi-21 vcenter"></i>
									Ajustes
								</a>
							</li>
							<% } %>
						</ul>
					</div>
				</aside>
			</div>
			<div class="small-10 columns">
				<div class="tabs-content">
					{{-- content data basic profile--}}
					<div class="content <%- tab=='basico' ? 'active' : '' %>" id="user-data">
						<div class="row">
							<div class="small-12 columns">
								<div class="row">
									<div class="small-12 columns">
										<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
											<div id="user-basic-container" class="editable-item clearfix">
												<h5 class="title-panel text-left">
													<span class="field-text">Datos</span>
													<button class="edit-field-button edit-field right" data-dropdown="drop-edit-form-alt" aria-controls="drop-edit-form-alt" aria-expanded="false" data-options="align:left;" data-edit-template="basic"><i class="mdi mdi-pencil"></i></button>
												</h5>
											</div>
											<ul class="data-basic-profile tablet-block-grid-2">
												<li>
													<div class="item-basic-profile">
														<span class="icon-data-basic"><i class="mdi mdi-web"></i></span>
														<em>
															<% if (!_.isUndefined(pagina_web_usuario) && !_.isNull(pagina_web_usuario) && window.Misc.isUrl(pagina_web_usuario)) { %>
																<a href="<%- pagina_web_usuario %>" target="_blank"><%- pagina_web_usuario %></a>
															<% } %>
														</em>
													</div>
												</li>
												<li>
													<div class="item-basic-profile">
														<span class="icon-data-basic"><i class="mdi mdi-cake"></i></span>
														<em><%- window.moment(fecha_nacimiento_usuario, "YYYY MM DD").format("Do MMMM") %></em>
													</div>
												</li>

												</li>
												<% if(owner) { %>
													<li>
														<div class="item-basic-profile">
															<span class="icon-data-basic"><i class="mdi mdi-email"></i></span>
															<em><%- correo_electronico %></em>
															<span class="right light-text"><i class="mdi mdi-lock"></i></span>
														</div>
													</li>
													<li>
														<div class="item-basic-profile">
															<span class="icon-data-basic"><i class="mdi mdi-home"></i></span>
															<em><%- direccion_usuario %> <%- barrio_usuario %></em>
															<span class="right light-text"><i class="mdi mdi-lock"></i></span>
														</div>
													</li>
													<li>
														<div class="item-basic-profile">
															<span class="icon-data-basic"><i class="mdi mdi-cellphone-android"></i></span>
															<em><%- movil_usuario %></em>
															<span class="right light-text"><i class="mdi mdi-lock"></i></span>
														</div>
													</li>
													<li>
														<div class="item-basic-profile">
															<span class="icon-data-basic"><i class="mdi mdi-phone"></i></span>
															<em><%- telefono_usuario %></em>
															<span class="right light-text"><i class="mdi mdi-lock"></i></span>
														</div>
													</li>
													<li>
														<div class="item-basic-profile">
															<span class="icon-data-basic"><i class="mdi mdi-gender-male-female"></i></span>
															<em><%- nombre_genero %></em>
															<span class="right light-text"><i class="mdi mdi-lock"></i></span>
														</div>
													</li>
													<li>
														<div class="item-basic-profile">
															<span class="icon-data-basic"><i class="mdi mdi-human-male-female"></i></span>
															<em><%- nombre_estado_civil %></em>
															<span class="right light-text"><i class="mdi mdi-lock"></i></span>
														</div>
													</li>
													<li>
														<div class="item-basic-profile">
															<span class="icon-data-basic"><i class="mdi mdi-account-key"></i></span>
															<em><%- identificacion_usuario %></em>
															<span class="right light-text"><i class="mdi mdi-lock"></i></span>
														</div>
													</li>
												<% } %>
											</ul>
											<% if(owner) { %>
												<br>
												<em class="text-md light-text">Los campos marcados con (<i class="mdi mdi-lock"></i>) no son visibles al público y son de uso exclusivo para programas y convocatorias.</em>
											<% } %>
										</div>
									</div>
								</div>

								<% if ( (!_.isUndefined(experiencia_usuario) && !_.isNull(experiencia_usuario) && experiencia_usuario.length) || owner ) { %>
									<div class="row">
										<div class="small-12 columns">
											<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
												<div id="user-experience-container" class="editable-item" >
													<h5 class="title-panel text-left">
														<span class="field-text">Experiencia</span>
														<button class="edit-field-button right edit-field" data-edit-template="experience"><i class="mdi mdi-pencil"></i></button>
													</h5>
													<div class="content-experience-profile field-for-edit edit-field clearfix" data-edit-template="experience">
														<p class="text-md"><%- experiencia_usuario %></p>
													</div>
													<div class="field-editing">
														{{-- Render template edit form--}}
													</div>
												</div>
											</div>
										</div>
									</div>
								<% } %>

								@if (Auth::check())
									<div class="row">
										<div class="small-12 columns">
											<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
												<div id="user-education-container" class="editable-item">
													<h5 class="title-panel text-left">
														<span class="field-text">Educación</span>
														<button class="edit-field-button right edit-field" data-edit-template="education"><i class="mdi mdi-pencil"></i></button>
													</h5>
													<div class="field-editing content-form-editing">
														{{-- Render template edit form--}}
													</div>
													<ul class="list-info-profile list-education-profile disc text-md">
														{{-- Render views item of reason --}}
													</ul>
												</div>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="small-12 columns">
											<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
												<div id="user-reasons-container" class="editable-item">
													<h5 class="title-panel text-left">
														<span class="field-text">Razones</span>
														<button class="edit-field-button right edit-field" data-edit-template="reasons"><i class="mdi mdi-pencil"></i></button>
													</h5>
													<div class="field-editing content-form-editing">
														{{-- Render template edit form--}}
													</div>
													<ul class="list-info-profile list-reasons-profile disc text-md">
														{{-- Render views item of reason --}}
													</ul>
												</div>
											</div>
										</div>
									</div>


									<div class="row">
										<div class="small-6 columns">
											<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
												<div id="user-specialities-container" class="editable-item" >
													<h5 class="title-panel text-left">
														<span class="field-text">Especialidades</span>
														<button class="edit-field-button right edit-field" data-edit-template="specialities"><i class="mdi mdi-pencil"></i></button>
													</h5>
													<div class="field-editing content-form-editing">
														{{-- Render template edit form--}}
													</div>
													<ul class="list-info-profile list-specialities-profile disc text-md">
														{{-- Render views item of reason --}}
													</ul>
												</div>
											</div>
										</div>

										<div class="small-6 columns">
											<div class="panel-info with-title <%- owner ? 'editable' : '' %>">
												<div id="user-interests-container" class="editable-item">
													<h5 class="title-panel text-left">
														<span class="field-text">Sectores de interés</span>
														<button class="edit-field-button right edit-field" data-edit-template="interests"><i class="mdi mdi-pencil"></i></button>
													</h5>
													<div class="field-editing content-form-editing">
														{{-- Render template edit form--}}
													</div>
													<ul class="list-info-profile list-interests-profile disc text-md">
														{{-- Render views item of reason --}}
													</ul>
												</div>
											</div>
										</div>
									</div>
								@endif

								{{-- <div class="row">
									<div class="small-12 columns">
										<div class="panel-info with-title">
											<h5 class="title-panel">Educación</h5>
											<ul class="list-skill-profile text-md">
												<li>
													<div class="item-skill-profile">
														<h6 class="title-skill-profile">Universidad de Bogotá Jorge Tadeo Lozano</h6>
														<span class="dark-text">Nombre del programa académico</span>
														<span class="light-text">2008-2012</span>
													</div>
												</li>
											</ul>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="small-12 columns">
										<div class="panel-info with-title">
											<h5 class="title-panel">Experiencia</h5>
											<ul class="list-skill-profile text-md">
												<li>
													<div class="item-skill-profile">
														<h6 class="title-skill-profile">Universidad de Bogotá Jorge Tadeo Lozano</h6>
														<span class="dark-text">Nombre del programa académico</span>
														<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eum neque, exercitationem aperiam temporibus repellat libero nisi nihil</p>
														<span class="light-text">2008-2012</span>
													</div>
												</li>
											</ul>
										</div>
									</div>
								</div> --}}
							</div>
						</div>
					</div>

					@if (Auth::check())
					{{-- Content user wall --}}
					<div class="content <%- tab=='muro' ? 'active' : '' %>" id="user-wall">

						<div class="row">
							<div class="small-12 columns">
								{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-post-wall-user') ) !!}
									<div class="textarea-post clearfix">
										<div class="row">
											<div class="small-12 columns">
												{!! Form::textarea('texto_muro', null,
													array(
														'class' => 'wysiwyg-postwall',
														'placeholder' => 'Escribe algo...',
														'required' => 'required',
														'pattern' => '^(.){2,}[^\s]*',
														'rows' => '2'
													))
												!!}
											</div>
										</div>
										<div class="row">
											<div class="tablet-2 tablet-offset-10 columns">
												{!! Form::submit('Publicar', array('class' => 'right button tiny purple-blue expand')) !!}
											</div>
										</div>
									</div>
								{!! Form::close() !!}

								<div id="wrapper-preview-post"></div>

								@include('public.noresults')
								<section id="wall-posts-wrap">
									{{-- Render post templates --}}
								</section>
							</div>
						</div>

					</div>

					{{-- Content user projects --}}
					<div class="content content-project-list <%- tab=='proyectos' ? 'active' : '' %> " id="user-projects">

						<div class="row">
							<div class="small-12 columns">
								<div id="content-projects-list" class="content-data-list">
									@include('public.noresults')
									<ul id="browse-projects-list" class="small-block-grid-1 browse-list-piece browse-list-projects">
										{{-- Render project list --}}
									</ul>
								</div>
							</div>
						</div>

					</div>

					{{-- Content user contacts --}}
					<div class="content <%- tab=='contactos' ? 'active' : '' %>" id="user-contacts">

						<% if(owner) { %>
						<div id="pending-users-confirm" >
							<div class="row">
								<div class="small-12 columns">
									<div class="content-contacts-list">
										<div class="panel-info with-title content-requests-contacts">
											<h5 class="title-panel text-left">Solicitudes de contacto</h5>
											<ul id="pending-friendship-wrap" class="list-separator no-bullet">
												{{-- Render contacs list --}}
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<% } %>

						<div id="contacts-users-friendship">
							<div class="row">
								<div class="small-12 columns">
									<div class="content-contacts-list">
										<div class="panel-info with-title ">
											<h5 class="title-panel text-left">
												<span class="field-text">Red de contactos</span>
												<a href="<%- Route.route('usuario.index') %>" title="Buscar Amigos" class="text-xmd link-search-friends right"><i class="mdi mdi-account-search mdi-24 vcenter"></i>Buscar más contactos</a>
											</h5>
											<div class="section-events-filter">
												{!! Form::open(array('route' => null, 'id' => 'form-conctacts-filter')) !!}
													<div class="row">
														<div class="small-4 columns">
															{!! Form::select("city",['' => ''] + App\Ciudad::getCitiesList(),null, ['class'=>'chosen-select-deselect choice-filter-contacts', 'id'=>'filter-contacts-city', 'data-placeholder' => "Seleccione una ciudad"] )!!}
														</div>
														<div class="small-4 columns">
															<select name="rol" id="filter-contacts-rol" class="chosen-select-deselect choice-filter-contacts" data-placeholder="Seleccione un rol">
																<option value=""></option>
																@foreach(App\RolInstitucion::getRoles() as $rol)
																	<option value="{{ $rol->id }}">{{ $rol->title }}</option>
																@endforeach
															</select>
														</div>
														<div class="small-4 columns">
															{!! Form::text('username', null,
																array(
																	'placeholder' => 'Escribe un nombre',
																	'id' => 'username',
																	'pattern' => '^(.){2,}[^\s]*'
																))
															!!}
														</div>
													</div>
												{!! Form::close() !!}
												</a>
											</div>
											@include('public.noresults', ['message' => 'No hay contactos'])
											<ul id="user-network-wrap" class="tablet-block-grid-2">
												{{-- Render contacs list --}}
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					{{-- Content user Messages --}}
					<div class="content <%- tab=='mensajes' ? 'active' : '' %> " id="user-messages">
						<div class="row">
							<div class="small-12 columns">
								<div id="wrapper-messages-profile" class="panel-info with-title ">
									<h5 class="title-panel text-left">Tus mensajes</h5>

									{{-- messages lists --}}
									<div id="container-messages-profile">
										<div class="row collapse">
											<div class="small-4 columns">
												<div id="content-users-message" class="scroll-general-v">
													@include('public.noresults', ['message' => 'No hay mensajes'])
													<ul id="user-message-wrap" class="list-separator no-bullet">
														{{-- Render contacs list --}}
													</ul>
												</div>
											</div>
											<div class="small-8 columns">
												<div id="user-discussion-message-wrap">
													{{-- Render contacs list --}}
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					{{-- Content user calendar --}}
					<div class="content <%- tab=='calendario' ? 'active' : '' %> " id="user-calendar">

						<div class="row">
							<div class="small-12 columns">
								{{-- <div class="row">
									<div class="small-12 medium-6 columns">
										<select id="chosen-calendar" class="chosen-select" data-placeholder="Seleccione calendario...">
											<option value=""></option>
										</select>
									</div>
								</div> --}}
								<div id="calendar-user" class="calendar-user"></div>
							</div>
						</div>

					</div>

					{{-- Content user preferences --}}
					<div class="content <%- tab=='preferencias' ? 'active' : '' %> " id="user-preferences">
						<div class="small-12 columns">
							<div class="row">
								<div class="small-12 tablet-6 tablet-centered columns">
									<div class="panel-info with-title">
										<a href="<%= window.Misc.urlFull(Route.route( 'usuario.confirmdeactivation'))%>" title="Desactivar mi cuenta">Desactivar mi cuenta</a>
									</div>
								</div>
							</div>
						</div>
					</div>

					{{-- Content user teams --}}
					<!-- <div class="content content-data-list <%- tab=='grupos' ? 'active' : '' %>" id="user-teams">
						<div class="row collapse">
							<div class="small-12 columns wrap-pagination">
								{{-- Render Pagination--}}
							</div>
						</div>
						<ul class="small-block-grid-2 medium-block-grid-3 browse-list-data browse-list-teams">
							{{-- Render team list --}}
						</ul>
						@include('public.noresults')
					</div> -->

					{{-- Content user surveys --}}
					<!-- <div class="content content-surveys-list <%- tab=='encuestas' ? 'active' : '' %>" id="user-surveys">
						<div class="row">
							<div class="small-12 columns">
								<div class="row collapse">
									<div class="small-12 columns wrap-pagination">
										{{-- Render Pagination--}}
									</div>
								</div>
								<div id="content-surveys-list" class="content-data-list">
									@include('public.noresults')
									<ul class="small-block-grid-1 browse-list-piece browse-list-surveys">
										{{-- Render team list --}}
									</ul>
								</div>
								<div class="row collapse">
									<div class="small-12 columns wrap-pagination">
										{{-- Render Pagination--}}
									</div>
								</div>
							</div>
						</div>
					</div> -->
					@endif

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

{{-- item project list user --}}
<script type="text/template" id="project-item-list-tpl">
	@if (Auth::check())
	<div class="item-piece-list item-project-list">
		<div class="row collapse col-equal-height">
			<div class="mobile-3 columns">
				<div class="picture-item-piece">
					<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto',{'proyecto': url_proyecto }))%>" title="<%= nombre_proyecto %>">
						<img src="<%- imagen_proyecto ? imagen_proyecto : 'http://static.tuproyecto.com/images/svg/no-image.svg' %>" alt="<%- nombre_proyecto %>"  title="<%- nombre_proyecto %>" />
					</a>
				</div>
			</div>

			<div class="mobile-9 columns">
				<div class="content-item-piece">
					<h5 class="title-item-piece thin-header">
						<a href="<%= window.Misc.urlFull(Route.route( 'proyecto.proyecto',{'proyecto': url_proyecto }))%>"><%- nombre_proyecto %></a>
					</h5>
					<div class="description-piece-content">
						<p class="block-text-xmedium"><%- window.Misc.maxLen(resumen_proyecto, 285) %></p>
					</div>
					<div class="footer-piece-content">
						<ul class="left text-center post-social-shared">
							<li>
								<span class="text-left light-text">A <a href="#" class="show-user-likes"><span class="data-count-likes"><%- contador_like %></span> emprendedores</a> les gusta esto.</span>
							</li>
						</ul>
						<ul class="right list-icons-browse list-icons-project">

	 						<% if(owner){ %>
		 						<li>
									<a href="#" title="Editar" class="link-edit-project">
										<span class="item-icon xsmall item-icon-project"><i class="mdi mdi-pencil"></i></span>
									</a>
								</li>
		 						<li>
									<a href="#" title="Eliminar proyecto" class="on-remove-project">
										<span class="item-icon xsmall item-icon-project"><i class="mdi mdi-delete"></i></span>
									</a>
								</li>
							<% } %>
							{{-- <li>
								<a href="#" title="Etapa de proyecto ">
									<span class="item-icon xsmall item-icon-project"><i class="icon icon-seed"></i></span>
								</a>
							</li> --}}
 						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	@endif
</script>
{{-- item team list user --}}
<script type="text/template" id="team-item-list-tpl">
	@if (Auth::check())
	<div class="item-project-list">
		<div class="top-item-project">
			<h4 class="left title-item-project"><%- nombre_grupo %></h4>
		</div>
		<div class="img-item-project">
			<a href="http://red.redemprendedoresbavaria.net/teamintegrate?codigo_usuario={{ Auth::user()->codigo_usuario_mysql}}&team=<%= codigo_grupo %>" title="<%- nombre_grupo %>" target="blank">
				<img src="<%- imagen_grupo ? imagen_grupo : 'http://static.tuproyecto.com/images/svg/no-group-image.svg' %>" alt="<%- nombre_grupo %>"  title="<%- nombre_grupo %>" />
			</a>
		</div>
	</div>
	@endif
</script>
{{-- item survey list user --}}
<script type="text/template" id="survey-item-list-tpl">
	@if (Auth::check())
	<div class="item-piece-list">
		<div class="content-item-piece clearfix">
			<ul class="left inline-list">
				<li>
					<span><i class="<%- icono_orientacion_encuesta %> purple-blue mdi-24"></i></span>
				</li>
				<li>
					<span class="title-item-piece text-xmd">
						<strong><a href="<%- redirect ? redirect : '#' %>" title="<%- nombre_encuesta %>" target="blank">
								<%- nombre_encuesta %></a>
						</strong>
						<% if(!_.isUndefined(reference_encuesta) && !_.isNull(reference_encuesta) && reference_encuesta.length) { %>
							<div class="content-item-pice"><span><%- reference_encuesta %></span></div>
						<% } %>

					</span>
					<span class="light-text text-xsm"><%- window.moment(fecha_encuesta).format('LL') %></span>
				</li>
			</ul>
			<ul class="right inline-list">
				<li>
					<span><%- nombre_estado %></span>
				</li>
			</ul>
		</div>
	</div>
	@endif
</script>

{{-- User Network template --}}
<script type="text/template" id="user-network-item-tpl">
	@if (Auth::check())
		<div class="user-network-item">
			<div class="row collapse">
				<div class="small-12 columns">
					<ul class="inline-list-grid network-user-card align-top">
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
											<span><%- nombre_ciudad %>, <%- nombre_pais %></span><span class="vertical-separator">&VerticalSeparator;</span>
										<% } %>
										<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
										</a>
									</span>
								</li>
								<li>
									<ul class="list-circles-entrepreneurship no-bullet">
										@foreach(App\RolInstitucion::getRoles() as $rol)
											<% if( $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ){ %>
												<li class="rol-type-{{ $rol->id }} <%- $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ? 'has-rol' : '' %>">
													<span class="circle-entrepreneurship tiny icon-12" title="{{ $rol->title }}">
														<i class="{{ $rol->icono_rol ?: 'mdi mdi-checkbox-blank-circle' }}"></i>
													</span>
												</li>
											<% } %>
										@endforeach
									</ul>
									<span class="text-xsm "><%- profesion_usuario %></span>
								</li>

							</ul>
						</li>
					</ul>
					<ul id="buttons-contact-friendship" class="stages-friendship-user">
						{{-- Render buttoms follows --}}
					</ul>
				</div>
			</div>
		</div>
	@endif
</script>

{{-- Pending Friendship template --}}
<script type="text/template" id="pending-friendship-item-tpl">
	@if (Auth::check())
		<div class="row valign-middle">
			<div class="small-9 columns">
				<ul class="inline-list-grid pending-user-card align-top no-bullet">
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
										<span><%- nombre_ciudad %>, <%- nombre_pais %></span><span class="vertical-separator">&VerticalSeparator;</span>
									<% } %>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
									</a>
								</span>
							</li>
							<li>
								<ul class="list-circles-entrepreneurship no-bullet">
									@foreach(App\RolInstitucion::getRoles() as $rol)
										<% if( $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ){ %>
											<li class="rol-type-{{ $rol->id }} <%- $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ? 'has-rol' : '' %>">
												<span class="circle-entrepreneurship tiny icon-12" title="{{ $rol->title }}">
													<i class="{{ $rol->icono_rol ?: 'mdi mdi-checkbox-blank-circle' }}"></i>
												</span>
											</li>
										<% } %>
									@endforeach
								</ul>
							</li>
						</ul>
					</li>
				</ul>
			</div>
			<div class="small-3 columns">
				<ul id="buttons-contact-pending-friendship" class="stages-friendship-user right">
					{{-- Render buttoms follows --}}
				</ul>
			</div>
		</div>
	@endif
</script>


{{-- Section Find Friends --}}
<script type="text/template" id="filters-friends-tpl">
	<div id="content-user-results-search">
		<div class="row">
			<div class="tablet-3 columns">
				<div id="" class="panel-info with-title content-contacts-list content-data-list block-filters-choice">
					<h5 class="title-panel text-left">Filtros de usuario</h5>
					<div class="section-events-filter">
						{!! Form::open(array('route' => null, 'id' => 'form-conctacts-filter')) !!}
							<div class="row">
								<div class="small-12 columns">
									<select name="city" class="chosen-select-deselect change-choice" data-placeholder="Seleccione una ciudad">
										<option value=""></option>
										@foreach( App\Ciudad::getCitiesList() as $key => $value)
											<option value="{{ $key }}" <%- dataFilter.city == '{{ $key }}' ? 'selected': ''%>>{{ $value }}</option>
										@endforeach
									</select>
								</div>
								<div class="small-12 columns">
									<select name="rol" class="chosen-select-deselect change-choice" data-placeholder="Seleccione un rol">
										<option value=""></option>
										@foreach(App\RolInstitucion::getRoles() as $rol)
											<option value="{{ $rol->id }}" <%- dataFilter.rol == '{{ $rol->id }}' ? 'selected': ''%>>{{ $rol->title }}</option>
										@endforeach
									</select>
								</div>
								<div class="small-12 columns">
									<input type="text" name="user" value="<%- dataFilter.user %>" placeholder="Escribe un nombre" class="keyup-search" pattern="^(.){2,}[^\s]*">
								</div>
								<div class="small-12 columns">
									<input type="text" name="nickname" value="<%- dataFilter.nickname %>" placeholder="Escribe un nickname" class="keyup-search" pattern="^(.){2,}[^\s]*">
								</div>
							</div>
						{!! Form::close() !!}
					</div>
				</div>
			</div>
			<div class="tablet-9 columns">
				<div id="list-result-users" class="panel-info with-title content-data-list">
					<h5 class="title-panel text-left">Usuarios</h5>
					@include('public.noresults')
					<ul id="friends-wrap" class="list-separator no-bullet browse-list-friends">
						{{-- Render contacs list --}}
					</ul>
				</div>
			</div>
		</div>
	</div>

</script>


{{-- Template for friends --}}
<script type="text/template" id="find-friends-tpl">
	@if (Auth::check())
		<div class="row valign-middle">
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
										<span><%- nombre_ciudad %>, <%- nombre_pais %></span><span class="vertical-separator">&VerticalSeparator;</span>
									<% } %>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="dark-text"><%- window.Misc.strToNickname(nickname_usuario) %>
									</a>
								</span>
							</li>
							<li>
								<ul class="list-circles-entrepreneurship no-bullet">
									@foreach(App\RolInstitucion::getRoles() as $rol)
										<% if( $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ){ %>
											<li class="rol-type-{{ $rol->id }} <%- $.inArray({{ $rol->id }}, JSON.parse(rol_usuario_institucion)) != -1 ? 'has-rol' : '' %>">
												<span class="circle-entrepreneurship tiny icon-12" title="{{ $rol->title }}">
													<i class="{{ $rol->icono_rol ?: 'mdi mdi-checkbox-blank-circle' }}"></i>
												</span>
											</li>
										<% } %>
									@endforeach
								</ul>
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
	@endif
</script>

{{-- User Message template --}}
<script type="text/template" id="user-message-item-tpl">
	@if (Auth::check())
		<div class="item-message-user">
			<ul class="inline-list-grid align-top card-user-message no-bullet">
				<li class="has-image">
					<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': emisor ? nickname_usuario_receptor : nickname_usuario_emisor }) ) %>" title="<%- emisor ? nombre_usuario_receptor : nombre_usuario_emisor %>" class="avatar">
						<img src="<%- emisor ? imagen_usuario_receptor : imagen_usuario_emisor %>" alt="<%- emisor ? nombre_usuario_receptor : nombre_usuario_emisor %>" class="rounded-img size40">
					</a>
				</li>
				<li>
					<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname.tab', {'nickname': nickname_usuario, 'tab': 'mensajes', 'user': emisor ? nickname_usuario_receptor : nickname_usuario_emisor }) ) %>" title="<%- emisor ? nombre_usuario_receptor : nombre_usuario_emisor %>" class="data-message" title="Ver mensaje">
						<ul class="no-bullet">
							<li>
								<span class="text-xmd dark-text">
								<%- emisor ? [nombre_usuario_receptor, primer_apellido_receptor, segundo_apellido_receptor].join(' ') : [nombre_usuario_emisor, primer_apellido_emisor, segundo_apellido_emisor].join(' ')  %>
								</span>
							</li>
							<li>
								<p class="block-text-xmedium light-text clean-bottom"><%- window.Misc.maxLen(lastcomment, 25) %></p>
							</li>
						</ul>
					</a>
				</li>
			</ul>
		</div>
	@endif
</script>

{{-- post Discussion Message template --}}
<script type="text/template" id="discussion-message-user-tpl">
	<div class="user-discussion-item">
		<div class="row collapse">
			<div class="small-12 columns">
				<ul class="inline-list-grid discussion-user-card align-top">
					<li class="has-image">
						<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': emisor ? nickname_usuario_receptor : nickname_usuario_emisor }) ) %>" class="post-avatar" title="<%- emisor ? nombre_usuario_receptor : nombre_usuario_emisor %>">
							<img src="<%- emisor ? imagen_usuario_receptor : imagen_usuario_emisor %>" alt="<%- emisor ? nombre_usuario_receptor : nombre_usuario_emisor %>" class="rounded-img size40">
						</a>
					</li>
					<li>
						<ul class="no-bullet">
							<li>
								<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': emisor ? nickname_usuario_receptor : nickname_usuario_emisor }) ) %>" title="<%- emisor ? [nombre_usuario_receptor, primer_apellido_receptor].join(' ') : [nombre_usuario_emisor, primer_apellido_emisor].join(' ') %>" class="name-user text-md">
									<%- emisor ? [nombre_usuario_receptor, primer_apellido_receptor, segundo_apellido_receptor].join(' ') : [nombre_usuario_emisor, primer_apellido_emisor, segundo_apellido_emisor].join(' ') %>
								</a>
							</li>
							<li>
								<span class="light-text text-sm">
									<% if( emisor ? !_.isUndefined(nombre_ciudad_receptor) &&  !_.isNull(nombre_ciudad_receptor) : !_.isUndefined(nombre_ciudad_emisor) &&  !_.isNull(nombre_ciudad_emisor) ) { %>
											<span><%- emisor ? nombre_ciudad_receptor : nombre_ciudad_emisor %>, <%- emisor ? nombre_pais_receptor : nombre_pais_emisor %></span><span class="vertical-separator">&VerticalSeparator;</span>
									<% } %>
									<a href="<%= window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': emisor ? nickname_usuario_receptor : nickname_usuario_emisor }) ) %>" class="dark-text"><%- window.Misc.strToNickname(emisor ? nickname_usuario_receptor : nickname_usuario_emisor) %>
									</a>
								</span>
							</li>
							<li>
								<ul class="list-circles-entrepreneurship no-bullet">
									@foreach(App\RolInstitucion::getRoles() as $rol)
										<% if( $.inArray({{ $rol->id }}, JSON.parse(emisor ? rol_receptor : rol_emisor)) != -1 ){ %>
											<li class="rol-type-{{ $rol->id }} <%- $.inArray({{ $rol->id }}, JSON.parse(emisor ? rol_receptor : rol_emisor)) != -1 ? 'has-rol' : '' %>">
												<span class="circle-entrepreneurship tiny icon-12" title="{{ $rol->title }}">
													<i class="{{ $rol->icono_rol ?: 'mdi mdi-checkbox-blank-circle' }}"></i>
												</span>
											</li>
										<% } %>
									@endforeach
								</ul>
								<span class="text-xsm "><%- emisor ? profesion_usuario_receptor : profesion_usuario_emisor %></span>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</div>

	<hr />

	{{-- Discussion comments box--}}
	<section class="comments-discussion-list scroll-general-v">
		{{-- Render user discussion--}}

	</section>

	<div class="textarea-post-message">
		{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-comment-discussion') ) !!}
			<div class="row collapse">
				<div class="small-11 columns">
					{{-- <textarea name="texto_comentario_discucion" placeholder="Escribe un mensaje" rows="1" class="wysiwyg-commentdiscussion" required="required" autofocus></textarea> --}}
					<input type="text" name="texto_comentario_discucion" value="" placeholder="Escribe un mensaje" autofocus required="required" class="wysiwyg-commentdiscussion">
				</div>
				<div class="small-1 columns">
					<button class="postfix" type="submit"><i class="mdi mdi-send mdi-24"></i></button>
				</div>
			</div>
			<input type="hidden" name="codigo_discucion" value="<%- codigo_discucion %>">
		{!! Form::close() !!}
	</div>

</script>

{{-- comment Discussion template --}}
<script type="text/template" id="comment-discussion-tpl">
	<ul class="inline-list-grid post-message-card align-top" data-owner="<%= owner %>">
		<% if(!owner){ %>
			<li class="has-image">
				<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="post-avatar" title="">
					<img src="<%- imagen_usuario %>" alt="" class="rounded-img size35">
				</a>
			</li>
		<% } %>
		<li>
			<div class="content-message-post">
				<p class="text-description-message"><%- texto_comentario %></p>
				<span class="text-xsm light-text"><%- window.moment([fecha_comentario, hora_comentario].join(' '), "YYYY-MM-DD HH:mm:ss").format("MMM D, h:mm a") %></span>
				<% if(owner){ %>
					<a class="options-message right" data-dropdown="drop-message-opts-<%- id_comentario %>" aria-controls="drop-message-opts-<%- id_comentario %>" data-options="align:left"><i class="mdi mdi-chevron-down mdi-21"></i></a>
					<ul id="drop-message-opts-<%- id_comentario %>" data-dropdown-content class="friendship-dropdown radius no-arrow" aria-hidden="true">
						<li>
							<a href="#" title="Eliminar mensaje" class="on-remove-comment">
								Eliminar mensaje
								<i class="mdi mdi-eraser mdi-24 vcenter"></i>
							</a>
						</li>
					</ul>
				<% } %>
			</div>
		</li>
		<% if(owner){ %>
			<li class="has-image">
				<a href="<%- window.Misc.urlFull( Route.route('usuario.nickname', {'nickname': nickname_usuario }) ) %>" class="post-avatar" title="">
					<img src="<%- imagen_usuario %>" alt="" class="rounded-img size35">
				</a>
			</li>
		<% } %>
	</ul>
</script>

{{-- Templates for user wall --}}

{{-- section Confirm Remove Project --}}
<script type="text/template" id="project-confirm-remove-tpl">
	<p>{{ Lang::get('project.close.confirm') }}</p>
</script>

<script type="text/template" id="reason-item-user-tpl">
	<em><%- nombre_razon_registro %></em>
	<a href="#" title="Borrar" class="close remove-reason">&#215;</a>
</script>

<script type="text/template" id="education-item-user-tpl">
	<em><%- nombre_nivel_educacion %></em>
	<em><%- disciplina %></em>

	<a href="#" title="Borrar" class="close remove-education">&#215;</a>
</script>

<script type="text/template" id="speciality-item-user-tpl">
	<em><%- nombre_especialidad %></em>
	<a href="#" title="Borrar" class="close remove-speciality">&#215;</a>
</script>

<script type="text/template" id="interest-item-user-tpl">
	<em><%- nombre_sector_interes %></em>
	<a href="#" title="Borrar" class="close remove-interest">&#215;</a>
</script>

<script type="text/template" id="user-confirm-contact-tpl">
	<p>{{ Lang::get('user.contact.remove.confirm') }}</p>
</script>

<script type="text/template" id="confirm-remove-discussion-tpl">
	<p>{{ Lang::get('user.confirm.remove.comment.discussion') }}</p>
</script>

@stop
