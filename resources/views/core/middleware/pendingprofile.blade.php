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
</section>
@stop
