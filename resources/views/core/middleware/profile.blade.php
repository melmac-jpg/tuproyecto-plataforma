@extends('core.middleware.steps', ['step' => 'profile'])

@section('step')

<section id="confirm-profile-section" class="wrapper-signin has-bgimage">
	<script type="text/template" id="step-profile-tpl">
		<div class="row">
			<div class="mobile-12 small-12 tablet-12 medium-10 small-centered columns">
				<div id="confirm-profile-content" class="inner-signin panel-info">
					{!! Form::open( array('action' => null, 'data-abide' => '', 'id' => 'form-step-profile') ) !!}
					{{-- header panel --}}
					<div class="header-confirm-profile content-header-panel">
						<div id="step-profile-main-image" class="wrapper-image-edit image-area-drop confirm-profile-circle">
							{{-- Render image template--}}
						</div>

						<div class="hpanel-title">
							<h5 class="bold-header white-text">Registro persona</h5>
							<p class="clean-bottom text-xmd thin-text white-text">Para finalizar tu registro completa los campos.</p>
						</div>
					</div>

					<div class="row">
						<div class="small-12 columns">
							<div class="confirm-profile-inner">
								<div class="row">
									<div class="columns tablet-4 input-field">
										<label>Nombre</label>
										<input type="text" name="nombre_usuario" value="<%- nombre_usuario %>" required pattern="[a-zA-Z]+">
									</div>
									<div class="columns tablet-4 input-field">
										<label>Primer Apellido</label>
										<input type="text" name="primer_apellido_persona" value="<%- primer_apellido_persona %>" required pattern="[a-zA-Z]+">
									</div>
									<div class="columns tablet-4 input-field">
										<label>Segundo Apellido</label>
										<input type="text" name="segundo_apellido_persona" value="<%- segundo_apellido_persona %>" pattern="[a-zA-Z]+">
									</div>
								</div>

								<div class="row">
									<div class="columns tablet-4 input-field">
										<select name="genero_persona" required data-placeholder="Seleccione" placeholder="Seleccione">
											<option value="" disabled selected>Seleccione</option>
											@foreach( App\Usuario::$gender as $key => $value)
												<option value="{{ $key }}" <%- genero_persona == '{{ $key }}' ? 'selected': ''%>>{{ $value }}</option>
											@endforeach
										</select>
										<label>Sexo</label>
									</div>
									<div class="columns tablet-4 input-field">
										<select name="codigo_ciudad" class="browser-default choice-select" required data-placeholder="Seleccione">
											<option value=""></option>
											@foreach( App\Ciudad::getCities() as $city)
												<option value="{{ $city->key }}" <%- codigo_ciudad == '{{ $city->key }}' ? 'selected': ''%> >{{ $city->value }}</option>
											@endforeach
										</select>
										<label>Ciudad</label>
									</div>
									<div class="columns tablet-4 input-field">
										<input type="text" name="nickname_usuario" id="nickname_usuario" value="<%- nickname_usuario %>" pattern="nickname" class="validate change-nickname-profile" data-abide-validator="usernameAvailable" maxlength="15" required>
										<label for="nickname_usuario">Nickname</label>
										<span class="nickname-field-message success-text text-sm hidesoft"></span>
										<span class="nickname-field-path success-text text-sm"><%- window.Misc.urlFull(Route.route('usuario.nickname', {'nickname': !_.isNull(nickname_usuario) ? nickname_usuario : '' })) %></span>
									</div>
								</div>

								<div class="row">
									<div class="tablet-6 columns">
										<label class="label single">Fecha de nacimiento</label>
										<div class="row">
											<div class="mobile-4 tablet-4 columns">
												<select name="year" required data-placeholder="{{ Lang::choice('app.year', 1) }}" placeholder="{{ Lang::choice('app.year', 1) }}">
													<option value="" disabled selected>{{ Lang::choice('app.year', 1) }}</option>
													@foreach( TuProyecto::getPastYears() as $key => $value)
														<option value="{{ $key }}" <%- window.moment(fecha_nacimiento_usuario).format('YYYY') == '{{ $key }}' ? 'selected': ''%>>{{ $value }}</option>
													@endforeach
												</select>
											</div>
											<div class="mobile-4 tablet-4 columns">
												<select name="month" required data-placeholder="{{ Lang::choice('app.month', 1) }}" placeholder="{{ Lang::choice('app.month', 1) }}">
													<option value="" disabled selected>{{ Lang::choice('app.month', 1) }}</option>
													@foreach( TuProyecto::getMonths() as $key => $value)
														<option value="{{ $key }}" <%- window.moment(fecha_nacimiento_usuario).format('M') == '{{ $key }}' ? 'selected': ''%>>{{ $value }}</option>
													@endforeach
												</select>
											</div>
											<div class="mobile-4 tablet-4 end columns">
												<select name="day" required data-placeholder="{{ Lang::choice('app.day', 1) }}" placeholder="{{ Lang::choice('app.day', 1) }}">
													<option value="" disabled selected>{{ Lang::choice('app.day', 1) }}</option>
													@for($i = 1; $i <= 31; $i++)
														<option value="{{ $i  }}" <%- window.moment(fecha_nacimiento_usuario).format('D') == '{{ $i }}' ? 'selected': ''%>>{{ $i }}</option>
													@endfor
												</select>
											</div>
										</div>
									</div>
								</div>

								@if($institution->identificacion_registro)
									<div class="row">
										<div class="columns tablet-4 input-field">
											<select name="tipo_identificacion_usuario" required data-placeholder="Seleccione" placeholder="Seleccione">
												<option value="" disabled selected>Seleccione</option>
												@foreach( App\Usuario::$typesDocument as $key => $value)
													<option value="{{ $key }}" <%- tipo_identificacion_usuario == '{{ $key }}' ? 'selected': ''%>>{{ $value }}</option>
												@endforeach
											</select>
											<label for="tipo_identificacion_usuario">Tipo de identificación</label>
										</div>
										<div class="columns tablet-4 end input-field">
											<label for="identificacion_usuario">Número de identificación</label>
											<input type="text" name="identificacion_usuario" id="identificacion_usuario" value="<%- identificacion_usuario %>" required>
										</div>
									</div>
								@endif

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
		<img src="<%- imagen_usuario %>" alt="<%- nickname_usuario %>" title="<%- nickname_usuario %>" class="image-user-profile" onerror="if (this.src != '{{ config('tuproyecto.avatar_image') }}') this.src = '{{ config('tuproyecto.avatar_image') }}';">
		<% if(owner){ %>
			<button id="change-image-step-profile" class="edit-photo change-photo icon-circle white xsmall icon-21 circle-shadow">
				<div class="edit-photo-content">
					<i class="mdi mdi-pencil gray-light"></i>
				</div>
			</button>
		<% } %>
		<input type="hidden" id="imagen_usuario" name="imagen_usuario" value="<%- imagen_usuario %>">
	</script>

</section>
@stop
