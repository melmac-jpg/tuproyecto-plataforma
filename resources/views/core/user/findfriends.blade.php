@extends('layout.core.layout')

@section('content')

	<section id="friends-wrapper">
		<section id="friends-content" class="friends-content">
			<div class="content" id="user-contacts">
				<div class="row">
					<div class="tablet-9 tablet-left columns">
						<div id="content-contacts-list" class="content-data-list">
							@include('public.noresults')
							<div class="row">
								<div class="small-12 columns">
									<div class="panel-info with-title ">
										<h5 class="title-panel text-left">
											<span class="field-text">Personas que quizá conozcas</span>
										</h5>
										<ul id="friends-wrap" class="data-basic-profile tablet-block-grid-2">
											{{-- Render contacs list --}}
										</ul>
									</div>
								</div>
							</div>
						</div>	
					</div>
					<div class="tablet-3 tablet-left columns">
						<div id="content-contacts-list" class="content-data-list">
							@include('public.noresults')
							<div class="row">
								<div class="small-12 columns">
									<div class="panel-info with-title ">
										<h5 class="title-panel text-left">
											<span class="field-text">Buscar amigo</span>
										</h5>
									</div>
									<div class="section-events-filter h-hollow-top">
										{!! Form::open(array('route' => null, 'id' => 'form-conctacts-filter')) !!}
											<div class="row">
												<div class="small-4 columns">
													{!! Form::select("city",['' => ''] + App\Ciudad::getCitiesList(),null, ['class'=>'chosen-select-deselect choice-filter-contacts', 'id'=>'filter-contacts-city', 'data-placeholder' => "Seleccione una ciudad"] )!!}
												</div>
												<div class="small-4 columns">
													{!! Form::select("rol",['' => ''] + App\RolInstitucion::getRoleList(),null, ['class'=>'chosen-select-deselect choice-filter-contacts', 'id'=>'filter-contacts-rol', 'data-placeholder' => "Seleccione un rol"] )!!}
												</div>
												<div class="small-4 columns">
													{!! Form::text('nombre_usuario', null,
														array(
															'placeholder' => 'Escribe un nombre',
															'id' => 'nombre_usuario',
															'pattern' => '^(.){2,}[^\s]*'
														))
													!!}
												</div>
											</div>
										{!! Form::close() !!}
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
