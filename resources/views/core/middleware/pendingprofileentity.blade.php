@extends('layout.core.layout')

@section('content')

<div id="modal-image-step-profile" class="reveal-modal-main xmedium clearfix" data-reveal>
	{{-- Title modal --}}
	{!! Form::open(array('url' => null, 'method' => 'POST', 'id' => 'form-step-profile-crop'))  !!}
		<div class="title-modal-top">
			<h3 class="inner-title-modal text-center">Editar imagen</h3>
		</div>
		{{-- Content modal --}}
		<div class="content-modal">
			<div class="row">
				<div class="tablet-6 columns">
					<label class="label-terms">Ajustar la imagen</label>
					<div id="uploader-image-step-profile" class="uploader-img-group"></div>
				</div>
				<div class="tablet-6 columns">
					<label class="label-terms">Vista previa</label>
				</div>
			</div>
			<div class="row">
				<div class="tablet-6 columns">
					<div id="image-crop-step-profile" class="crop-step-profile-img">
						<img id="image-step-profile-tocrop" src="" class="image-to-crop" />
					</div>

					<input type="hidden" id="crop_type" name="crop_type" />
					<input type="hidden" id="file_name" name="file_name" />
					<input type="hidden" id="file_type" name="file_type" />
					<input type="hidden" class="crop-x" name="x" />
					<input type="hidden" class="crop-y" name="y" />
					<input type="hidden" class="crop-w" name="w" />
					<input type="hidden" class="crop-h" name="h" />
				</div>
				<div class="tablet-6 columns">
					<div id="preview-step-profile-avatar" class="crop-preview-step-profile crop-preview-img">
						<img id="step-profile-preview-tocrop" src="" />
					</div>
				</div>
			</div>
		</div>
		{{-- Footer modal --}}
		<div class="footer-modal">
			<div class="row">
				<div class="tablet-3 tablet-offset-6 columns end">
					<a href="#" class="close-reveal-modal button small expand white btn-shadow radius">Cancelar</a>
				</div>
				<div class="tablet-3 columns">
					<button type="submit" class="button small sky-blue expand btn-shadow radius">Guardar</button>
				</div>
			</div>
		</div>
	{!! Form::close() !!}
	<a class="close content-close close-reveal-modal">&#215;</a>
</div>
<section id="confirm-profile-entity-section" class="wrapper-signin has-bgimage">
	<script type="text/template" id="step-profile-entity-tpl">
		<div class="row">
			<div class="small-12 tablet-10 tablet-centered columns">
				<div id="confirm-profile-content" class="inner-signin panel-info">
					{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-step-profile-entity') ) !!}
					{{-- header panel --}}
					<div class="header-confirm-profile content-header-panel">

						<div class="row col-equal-height valign-center">
							<div class="mobile-5 small-4 tablet-3 columns">
								<div id="step-profile-main-image" class="wrapper-image-edit image-area-drop image-profile-entity">
									{{-- Render image template--}}
								</div>
							</div>
							<div class="mobile-7 small-8 tablet-9 columns">
								<div class="hpanel-title">
									<h5 class="bold-header white-text">Registro de entidad</h5>
									<p class="clean-bottom text-xmd thin-text white-text">Para finalizar el registro de tu entidad completa los campos.</p>
								</div>
							</div>
						</div>

					</div>
					<div class="row">
						<div class="small-12 columns">
							<div class="confirm-profile-inner">
								<div class="row">
									<div class="small-12 columns input-field">
										<label>
											Nombre de la entidad
										</label>
										<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" required pattern="[a-zA-Z]+">
									</div>
								</div>

								<div class="row">
									<div class="tablet-12 columns">
										<div class="row">
											<div class="tablet-4 columns input-field">
												<select id="codigo_clase_empre_insti" name="codigo_clase_empre_insti" class="browser-default choice-select filter-class" required data-placeholder="Selecciona una tipo de entidad" placeholder="Selecciona una tipo de entidad">
													<option value=""></option>
													@foreach( App\ClaseEmprendimiento::getClasses() as $value)
														<option value="{{ $value->codigo_clase_empre_insti }}">
															{{ $value->nombre_clase_emprendimiento }}
														</option>
													@endforeach
												</select>
												<label>Tipo de entidad:</label>
											</div>
											<div class="tablet-8 columns input-field">
												<select name="codigo_sector_economico" id="codigo_sector_economico" class="choice-select browser-default" required data-placeholder="Seleccione sector económico" placeholder="Seleccione sector económico">
													<option value=""></option>
													@foreach( App\SectorEconomico::getSectors() as $sector)
														<option value="{{ $sector->codigo_sector_economico }}">{{ $sector->nombre_sector_economico }}</option>
													@endforeach
												</select>
												<label>Sector económico:</label>
											</div>
										</div>
										<div class="row">
											<div class="small-12 columns">
												<div id="class-complementary-container">
													{{-- Render info complementary --}}
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="small-12 columns input-field">
										<textarea required name="biografia_usuario" id="biografia_usuario" cols="50" rows="4" pattern="min_char_textarea" class="materialize-textarea validate" data-abide-validator="maxWords" data-maxlen="200"><%- biografia_usuario %></textarea>
										<label for="biografia_usuario">Información adicional</label>
									</div>
								</div>

								<div class="row">
									<div class="small-12 columns input-field">
										<div id="profile-interests-container">
											<div class="select-interest-entity">
												{{-- Render template edit form--}}
											</div>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="small-12 columns">
										<div id="contact-entity-container">
											{{-- Render info contact entity --}}
										</div>
									</div>
								</div>

								<div class="row">
									<div class="small-12 tablet-4 medium-3 tablet-centered columns">
										{!! Form::submit('Continuar', ['class' => 'button small sky-blue expand btn-shadow radius']) !!}
									</div>
								</div>
							</div>
						</div>
					</div>
					{!! Form::close() !!}
				</div>
			</div>
		</div>
	</script>

	{{-- Image Profile template --}}
	<script type="text/template" id="main-image-profile-tpl">
		<img src="<%- imagen_usuario %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="image-user-profile" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
		<% if(owner){ %>
			<button id="change-image-step-profile" class="edit-photo change-photo icon-circle white xsmall icon-21 circle-shadow">
				<div class="edit-photo-content">
					<i class="mdi mdi-pencil gray-light"></i>
				</div>
			</button>
		<% } %>
		<input type="hidden" id="imagen_usuario" name="imagen_usuario" value="<%- imagen_usuario %>">
	</script>

	{{-- Info detail class entrepreneurship template --}}
	<script type="text/template" id="detail-class-tpl">
		@foreach( App\ClaseEmprendimiento::getClasses() as $value)
			<% if(typeclass == '{{ $value->codigo_clase_emprendimiento }}' ){ %>
				{{ $value->descripcion_clase_emprendimiento }}
			<% } %>
		@endforeach
	</script>

	{{-- Info class complementary template --}}
	<script type="text/template" id="complementary-company-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div class="class-detail-container">
					<p class="text-sm gray-light-text">{{ App\ClaseEmprendimiento::getClassEntity()->where('codigo_clase_emprendimiento', App\ClaseEmprendimiento::getClass('company'))->first()->descripcion_clase_emprendimiento }}</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="tablet-6 columns input-field">
				<label>Nit</label>
				<input type="text" name="identificacion_usuario" id="identificacion_usuario" required >
			</div>
			<div class="tablet-6 columns input-field">
				<select id="codigo_categoria_proyecto" name="codigo_categoria_proyecto" class="" placeholder="Elige una clase" required>
					<option value="" disabled selected>Elige una clase</option>
					@foreach(App\CategoriaClaseEspacio::getCategoryClassSpace(App\ClaseEmprendimiento::getClass('company')) as $value )
						<option value="{{ $value->codigo_categoria_clase_espacio }}">{{ $value->nombre_categoria_clase_espacio }}</option>
					@endforeach
				</select>
			</div>
		</div>
	</script>

	{{-- Info class complementary template --}}
	<script type="text/template" id="complementary-entrepreneurship-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div class="class-detail-container">
					<p class="text-sm gray-light-text">{{ App\ClaseEmprendimiento::getClassEntity()->where('codigo_clase_emprendimiento', App\ClaseEmprendimiento::getClass('entrepreneurship'))->first()->descripcion_clase_emprendimiento }}</p>
				</div>
			</div>
		</div>
	</script>

	{{-- Info class complementary template --}}
	<script type="text/template" id="complementary-group-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div class="class-detail-container">
					<p class="text-sm gray-light-text">{{ App\ClaseEmprendimiento::getClassEntity()->where('codigo_clase_emprendimiento', App\ClaseEmprendimiento::getClass('group'))->first()->descripcion_clase_emprendimiento }}</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="tablet-12 columns input-field">
				<select id="codigo_categoria_proyecto" name="codigo_categoria_proyecto" class="" placeholder="Elige una clase" required>
					<option value="" disabled selected>Elige una clase</option>
					@foreach(App\CategoriaClaseEspacio::getCategoryClassSpace(App\ClaseEmprendimiento::getClass('group')) as $value )
						<option value="{{ $value->codigo_categoria_clase_espacio }}">{{ $value->nombre_categoria_clase_espacio }}</option>
					@endforeach
				</select>
			</div>
		</div>
	</script>

	{{-- Info new contact template --}}
	<script type="text/template" id="info-new-contact-tpl">
		<br></br>
		<label class="title-profile-entity-field sky-blue-text">
			Contacto principal
		</label>
		<ul class="mobile-block-grid-1 tablet-block-grid-2">
			<li>
				<div class="row">
					<div class="small-12 columns input-field">
						<input type="text" id="email" name="email" required pattern="email">
						<label for="email">E-mail</label>
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="small-12 columns input-field">
						<input type="text" id="nombre_usuario_contacto" name="nombre_usuario_contacto" required maxlength="200" class="view-input">
						<label for="nombre_usuario_contacto">Nombre</label>
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="small-12 columns input-field">
						<input type="text" id="primer_apellido_persona" name="primer_apellido_persona" required maxlength="200" class="view-input">
						<label for="primer_apellido_persona">Primer Apellido</label>
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="small-12 columns input-field">
						<input type="text" id="segundo_apellido_persona" name="segundo_apellido_persona" required maxlength="200" class="view-input">
						<label for="segundo_apellido_persona">Segundo Apellido</label>
					</div>
				</div>
			</li>
			<li>
				<label class="label single">Fecha de nacimiento</label>
				<div class="row">
					<div class="mobile-4 columns">
						<select name="year" required data-placeholder="{{ Lang::choice('app.year', 1) }}" placeholder="{{ Lang::choice('app.year', 1) }}">
							<option value="" disabled selected>{{ Lang::choice('app.year', 1) }}</option>
							@foreach( TuProyecto::getPastYears() as $key => $value)
								<option value="{{ $key }}">{{ $value }}</option>
							@endforeach
						</select>
					</div>
					<div class="mobile-4 columns">
						<select name="month" required data-placeholder="{{ Lang::choice('app.month', 1) }}" placeholder="{{ Lang::choice('app.month', 1) }}">
							<option value="" disabled selected>{{ Lang::choice('app.month', 1) }}</option>
							@foreach( TuProyecto::getMonths() as $key => $value)
								<option value="{{ $key }}">{{ $value }}</option>
							@endforeach
						</select>
					</div>
					<div class="mobile-4 columns">
						<select name="day" required data-placeholder="{{ Lang::choice('app.day', 1) }}" placeholder="{{ Lang::choice('app.day', 1) }}">
							<option value="" disabled selected>{{ Lang::choice('app.day', 1) }}</option>
							@for($i = 1; $i <= 31; $i++)
								<option value="{{ $i  }}">{{ $i }}</option>
							@endfor
						</select>
					</div>
				</div>
			</li>
			<li>
				<label class="label single">Género</label>
				<select name="genero_persona" required data-placeholder="Seleccione género" placeholder="Seleccione género">
					<option value="" disabled selected>Seleccione género</option>
					@foreach( App\Usuario::$gender as $key => $value)
						<option value="{{ $key }}">{{ $value }}</option>
					@endforeach
				</select>
			</li>
		</ul>
	</script>

	{{-- Info exist contact template --}}
	<script type="text/template" id="info-exist-contact-tpl">
		<ul class="mobile-block-grid-1 tablet-block-grid-2">
			<li>
				<div class="row">
					<div class="small-12 columns input-field">
						<input type="text" id="email" name="email" required pattern="email">
						<label>E-mail</label>
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="small-12 columns">
						<div class="class-detail-container">
							<p class="text-sm gray-light-text"><%- data.name %> <%- data.labellastname %></p>
						</div>
					</div>
				</div>
			</li>
		</ul>
	</script>

</section>

@stop
