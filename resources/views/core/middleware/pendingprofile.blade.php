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
<section id="confirm-profile-section" class="wrapper-signin">
	<script type="text/template" id="step-profile-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div id="confirm-profile-content" class="inner-signin panel-info">
					<div class="row">
						<div class="small-12 tablet-7 tablet-centered columns">
							<div class="confirm-profile-inner">
							{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-step-profile') ) !!}
								<div class="text-center">
									<h5>
										<span class="field-text">Para continuar completa los siguientes datos.</span>
									</h5>
								</div>
								</br></br>
								<div class="row collapse">
									<div class="tablet-4 columns">
										<div id="step-profile-main-image" class="wrapper-image-edit image-area-drop">
											{{-- Render image template--}}
										</div>
									</div>

									<div class="tablet-8 columns">
										<div class="row">
											<div class="columns small-12">
												<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" placeholder="Nombre" required pattern="[a-zA-Z]+">
											</div>
										</div>
										<div class="row">
											<div class="small-6 columns">
												<input type="text" name="primer_apellido_persona" value="<%- primer_apellido_persona %>" placeholder="Primer apellido" required pattern="[a-zA-Z]+">
											</div>
											<div class="columns small-6">
												<input type="text" name="segundo_apellido_persona" value="<%- segundo_apellido_persona %>" placeholder="Segundo apellido" pattern="[a-zA-Z]+">
											</div>
										</div>
										<div class="row">
											<div class="columns small-12">
												<select name="genero_persona" class="chosen-select-nosearch" required data-placeholder="Seleccione genero">
													<option value=""></option>
													@foreach( App\Usuario::$gender as $key => $value)
														<option value="{{ $key }}" <%- genero_persona == '{{ $key }}' ? 'selected': ''%> >{{ $value }}</option>
													@endforeach
												</select>
											</div>
										</div>
										<div class="row">
											<div class="columns small-12">
												<select name="codigo_ciudad" class="chosen-select-deselect" required data-placeholder="Seleccione una ubicación">
													<option value=""></option>
													@foreach( App\Ciudad::getCities() as $city)
														<option value="{{ $city->key }}" <%- codigo_ciudad == '{{ $city->key }}' ? 'selected': ''%> >{{ $city->value }}</option>
													@endforeach
												</select>
											</div>
										</div>
									</div>
								</div>
								</br></br>
									@if(empty(Auth::user()->correo_electronico))
										<div class="row collapse">
											<div class="small-1 columns">
												<span class="prefix" title="correo electrónico" data-tooltip aria-haspopup="true"><i class="fa fa-envelope"></i></span>
											</div>
											<div class="small-11 columns">
												{!! Form::text('correo_electronico', Auth::user()->correo_electronico,
													array(
														'required' => 'required',
														'placeholder' => 'Correo electrónico',
														'pattern' => 'email'
												)) !!}
												<small class="error">E-mail incorrecto.</small>
											</div>
										</div>
									@endif

									<div class="row collapse">
										<div class="small-1 columns">
											<span class="prefix" title="Fecha de nacimiento" data-tooltip aria-haspopup="true"><i class="mdi mdi-cake"></i></span>
										</div>
										<div class="small-11 columns">
											<div class="row collapse">

												<div class="small-4 columns">
													<select name="year" class="chosen-select" required data-placeholder="{{ Lang::choice('app.year', 1) }}">
														<option value=""></option>
														@foreach( TuProyecto::getPastYears() as $key => $value)
															<option value="{{ $key }}" {{ $birthdate->year == $key ? 'selected': '' }}> {{ $value }}</option>
														@endforeach
													</select>
												</div>
												<div class="small-5 columns">
													<select name="month" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.month', 1) }}">
														<option value=""></option>
														@foreach( TuProyecto::getMonths() as $key => $value)
															<option value="{{ $key }}" {{ $birthdate->month == $key ? 'selected': '' }}> {{ $value }}</option>
														@endforeach
													</select>
												</div>
												<div class="small-3 columns">
													<select name="day" class="chosen-select-nosearch" required data-placeholder="{{ Lang::choice('app.day', 1) }}">
														<option value=""></option>
														@for($i = 1; $i <= 31; $i++)
															<option value="{{ $i  }}" {{ $birthdate->day == $i ? 'selected': '' }}> {{ $i }}</option>
														@endfor
													</select>
												</div>
											</div>
												<small class="error">El formato de fecha es incorrecto (yyyy-mm-dd)</small>
										</div>
									</div>

									{{-- @if(isset($typeConcept) && !empty($typeConcept))
										<div class="row">
											<div class="columns small-12">
												<select name="codigo_concepto_institucion" class="choice-select-autocomplete" required data-ajax--url="{{ URL::route('usuario.conceptos.index', ['type' => $typeConcept]) }}" data-placeholder="Seleccione institución" placeholder="Seleccione institución" >
													<option value=""></option>
												</select>
											</div>
										</div>
									@endif --}}

									<div class="row collapse">
										<div class="small-12 tablet-6 tablet-centered columns">
											{!! Form::submit('Continuar', ['class' => 'button xmedium sky-blue expand btn-shadow radius']) !!}
										</div>
									</div>
								{!! Form::close() !!}
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	<script type="text/template" id="step-profile-entity-tpl">
		<div class="row">
			<div class="small-12 columns">
				<div id="confirm-profile-content" class="inner-signin panel-info">
					<div class="row">
						<div class="small-12 tablet-9 tablet-centered columns">
							<div class="confirm-profile-inner">
							{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-step-profile') ) !!}
								<div class="text-center">
									<h5>
										<span class="field-text">Para continuar completa los siguientes datos.</span>
									</h5>
								</div>
								</br></br>
								<div class="row collapse">
									<div class="tablet-3 columns">
										<div id="step-profile-main-image" class="wrapper-image-edit image-area-drop">
											{{-- Render image template--}}
										</div>
									</div>

									<div class="tablet-4 columns">
										<div class="row">
											<div class="columns small-12">
												<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" placeholder="Nombre" required pattern="[a-zA-Z]+">
											</div>
										</div>
										<div class="row">
											<div class="columns small-12">
												<select id="codigo_clase_emprendimiento" name="codigo_clase_emprendimiento" class="chosen-select-deselect choice-filter-class" required data-placeholder="Seleccione una clase">
													<option value=""></option>
													@foreach( App\ClaseEmprendimiento::getClasses() as $value)
														<option value="{{ $value->codigo_clase_emprendimiento }}">
															{{ $value->nombre_clase_emprendimiento }}
														</option>
													@endforeach
												</select>
											</div>
										</div>
										<div class="row">
											<div id="class-complementary-container">
												{{-- Render info complementary --}}
											</div>
										</div>
									</div>
									<div class="tablet-5 columns">
										<div class="row">
											<h5>
												<span class="field-text">Descripción Entidad</span>
											</h5>
										</div>
										<div class="row">
											<div id="class-detail-container">
												{{-- Render info detail --}}
											</div>
										</div>
									</div>
								</div>
								<hr>
								<div class="row">
									<div class="columns small-6">
										<h5>
											<span class="field-text">Información Adicional</span>
										</h5>
									</div>
								</div>
								<div class="row collapse">
									<div class="tablet-6 columns">
										<div class="row">
											<div class="columns small-12">
												<textarea placeholder="Describe tu entidad en x palabras" required="required" name="texto_discucion" id="texto_discucion" cols="50" rows="4" pattern="max_char_textarea"></textarea>
											</div>
										</div>
									</div>

									<div class="tablet-6 columns">
										<div class="row">
											<div class="columns small-12">
												<span class="field-text">Sector economico</span>		
											</div>
										</div>
									</div>
								</div>

								<hr>
								<div class="row">
									<div class="columns small-6">
										<h5>
											<span class="field-text">Contacto Principal</span>
										</h5>
									</div>
								</div>
								<div class="row collapse">
									<div class="tablet-12 columns">
										<div class="row">
											<div class="columns small-6">
												{!! Form::text('correo_electronico', null, [
													'id' => 'fld-email-register',
													'required' => 'required',
													'pattern' => 'email',
													'placeholder' => 'E-mail'
												]) !!}
											</div>
											<div class="columns small-6">
												{!! Form::text('nombre_usuario', null, ['required' => 'required', 'placeholder' => 'Nombre']) !!}
											</div>
										</div>

										<div class="row">
											<div class="columns small-6">
												{!! Form::text('primer_apellido_persona', null, ['required' => 'required', 'placeholder' => 'Primer apellido']) !!}
											</div>
											<div class="columns small-6">
												{!! Form::text('segundo_apellido_persona', null, ['placeholder' => 'Segundo apellido']) !!}
											</div>
										</div>
										<div class="row">
											<div class="columns small-6">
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
											<div class="small-6 medium-4 columns end">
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
											</div>
										</div>
										<br>
										<div class="row">
											<em class="text-md light-text">Esta es la información de la persona que administrara y sera el contacto principal para los procesos de la plataforma.</em>
										</div>	
									</div>
								</div>

								<div class="row collapse">
									<div class="small-12 tablet-6 tablet-centered columns">
										{!! Form::submit('Continuar', ['class' => 'button xmedium sky-blue expand btn-shadow radius']) !!}
									</div>
								</div>
								{!! Form::close() !!}
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</script>

	{{-- Image Profile template --}}
	<script type="text/template" id="main-image-profile-tpl">
		<img src="<%- imagen_usuario %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="image-user-profile" onerror="if (this.src != '{{ config('tuproyecto.no_image') }}') this.src = '{{ config('tuproyecto.no_image') }}';">
		<% if(owner){ %>
			<button id="change-image-step-profile" class="edit-photo change-photo small">
				<div class="edit-photo-content">
					<i class="mdi mdi-camera mdi-24 vcenter"></i>
					<span>Añadir una Imagen</span>
					<span class="editing-photo-message">Cambiar Imagen</span>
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

	<% if(typeclass == window._tp.getClassEntrepreneurship['company'] ){ %>
		<input type="text" name="nombre_usuario" value="" placeholder="Nit" required >
	<% } %>

	<% if(typeclass == window._tp.getClassEntrepreneurship['group'] || typeclass == window._tp.getClassEntrepreneurship['company']){ %>
		<select id="codigo_categoria_clase_emprendimiento" name="codigo_categoria_clase_emprendimiento" class="choice-select-deselect" required data-placeholder="Seleccione una categoria">
			<option value=""></option>
				@foreach( App\CategoriaClaseEspacio::listCategoryClassSpace() as $value)
					<% if(typeclass == '{{ $value->codigo_clase_emprendimiento }}' ){ %>
						<option value="{{ $value->codigo_categoria_clase_emprendimiento }}">
							{{ $value->nombre_categoria_clase_espacio }}
						</option>
					<% } %>	
				@endforeach
		</select>
	<% } %>

	</script>

</section>
@stop
