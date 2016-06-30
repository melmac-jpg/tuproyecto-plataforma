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
									<div class="small-12 columns">
										<label for="precio_producto" class="title-profile-entity-field sky-blue-text">
											Nombre de la entidad
										</label>
										<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" placeholder="Nombre de la entidad" required pattern="[a-zA-Z]+">
									</div>
								</div>

								<div class="row">
									<div class="tablet-6 columns">
										<div class="row">
											<div class="small-12 columns">
												<label for="precio_producto" class="title-profile-entity-field sky-blue-text">
													Tipo de entidad
												</label>
												<select id="codigo_clase_empre_insti" name="codigo_clase_empre_insti" class="chosen-select-deselect choice-filter-class" required data-placeholder="Seleccione una clase">
													<option value=""></option>
													@foreach( App\ClaseEmprendimiento::getClasses() as $value)
														<option value="{{ $value->codigo_clase_empre_insti }}">
															{{ $value->nombre_clase_emprendimiento }}
														</option>
													@endforeach
												</select>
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
									<div class="tablet-6 columns">
										<div class="row">
											<div class="small-12 columns">
												<label for="precio_producto" class="title-profile-entity-field sky-blue-text">
													Descripción tipo entidad
												</label>
												<div id="class-detail-container" class="light-text">
													{{-- Render info detail --}}
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="small-12 columns">
										<label for="precio_producto" class="title-profile-entity-field sky-blue-text">
											Información adicional
										</label>
										<textarea placeholder="Describe tu entidad en x palabras" required="required" name="biografia_usuario" id="biografia_usuario" cols="50" rows="4" pattern="max_char_textarea"></textarea>
									</div>
								</div>

								<div class="row">
									<div class="small-12 columns">
										<label for="codigo_sector_interes" class="title-profile-entity-field sky-blue-text">
											Sector interés
										</label>
										<div id="profile-interests-container">
											<div class="select-interest-entity">
												{{-- Render template edit form--}}
											</div>
											<div class="content-data-list content-interests-list">
												<ul class="list-info-editing list-interests-profile disc text-md">
													{{-- Render views item of interests --}}
												</ul>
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
	<script type="text/template" id="info-class-complementary-tpl">
		<div class="row">
			<% if(typeclass == window._tp.getClassEntrepreneurship['company'] ){ %>
				<div class="tablet-6 columns">
					<input type="text" name="identificacion_usuario" id="identificacion_usuario" placeholder="Nit" required >
				</div>
			<% } %>
			<div class="tablet-6 columns">
				<% if(_.isArray(opciones) && opciones.length){ %>
					<select name="codigo_categoria_clase_espacio" id="codigo_categoria_clase_espacio" data-placeholder="Selecciona" placeholder="Selecciona" required class="choice-select" >
						<option value=""></option>
							<% _.each(opciones, function (option) { %>
								<option value="<%- option.codigo_categoria_clase_espacio %>" id="<%- option.codigo_categoria_clase_espacio %>" ><%- option.nombre_categoria_clase_espacio %>
								</option>
							<% }) %>
					</select>
				<% } %>	
			</div>
		</div>
	</script>

	{{-- Info new contact template --}}
	<script type="text/template" id="info-new-contact-tpl">
		
		<label for="precio_producto" class="title-profile-entity-field sky-blue-text">
			Contacto principal
		</label>
		<ul class="mobile-block-grid-1 tablet-block-grid-2">
			<li>
				<div class="row">
					<div class="small-12 columns">
						<input type="text" id="email" name="email" placeholder="E-mail" required pattern="email">
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="small-12 columns">
						<input type="text" id="nombre_usuario_contacto" name="nombre_usuario_contacto" placeholder="Nombre" required maxlength="200" class="view-input">
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="small-12 columns">
						<input type="text" id="primer_apellido_persona" name="primer_apellido_persona" placeholder="Apellido" required maxlength="200" class="view-input">
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="small-12 columns">
						{!! Form::text('segundo_apellido_persona', null, ['placeholder' => 'Segundo apellido']) !!}
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="mobile-4 columns">
						<select name="year" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.year', 1) }}" placeholder="{{ Lang::choice('app.year', 1) }}">
							<option value=""></option>
							@foreach( TuProyecto::getPastYears() as $key => $value)
								<option value="{{ $key }}">{{ $value }}</option>
							@endforeach
						</select>
					</div>
					<div class="mobile-4 columns">
						<select name="month" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.month', 1) }}" placeholder="{{ Lang::choice('app.month', 1) }}">
							<option value=""></option>
							@foreach( TuProyecto::getMonths() as $key => $value)
								<option value="{{ $key }}">{{ $value }}</option>
							@endforeach
						</select>
					</div>
					<div class="mobile-4 columns">
						<select name="day" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.day', 1) }}" placeholder="{{ Lang::choice('app.day', 1) }}">
							<option value=""></option>
							@for($i = 1; $i <= 31; $i++)
								<option value="{{ $i  }}">{{ $i }}</option>
							@endfor
						</select>
					</div>
				</div>
			</li>
			<li>
				<ul class="inline-list-grid">
					<li>
						<input type="radio" name="genero_persona" id="genero_male" value="1" class="md-check md-radio" required>
						<label for="genero_male">Hombre</label>
					</li>
					<li>
						<input type="radio" name="genero_persona" id="genero_female" value="2" class="md-check md-radio" required>
						<label for="genero_female">Mujer</label>
					</li>
				</ul>
			</li>
		</ul>
	</script>

	{{-- Info exist contact template --}}
	<script type="text/template" id="info-exist-contact-tpl">
		
		<label for="precio_producto" class="title-profile-entity-field sky-blue-text">
			Contacto Existe
		</label>
		<ul class="mobile-block-grid-1 tablet-block-grid-2">
			<li>
				<div class="row">
					<div class="small-12 columns">
						<input type="text" id="email" name="email" placeholder="E-mail" required pattern="email">
					</div>
				</div>
			</li>
			<li>
				<div class="row">
					<div class="small-12 columns">
						<h5><span class="text-location light-text field-text"><%- data.name %> <%- data.labellastname %></span></h5>
					</div>
				</div>
			</li>
		</ul>
	</script>

</section>

@stop
