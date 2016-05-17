@extends('layout.core.layout')

@section('content')
<div id="register-section" class="wrapper-signin has-bgimage">

	<div class="row">
		<div class="small-12 columns">
			<div class="advise-login text-center">
				<span class="">Si ya te has registrado antes, </span>
				<a href="{{ URL::route('login') }}" class="button tiny sky-blue btn-lowerc btn-shadow radius bold-btn">Inicia sesión</a>
			</div>

			<div id="register-content" class="inner-signin panel-info">

				@if($institution->tipo_registro_institucion == App\Institucion::getTypeRegister('html'))
					{{-- Html redirect external forms --}}
					<div class="register-apply-inner">
						<div class="row">
							<div class="mobile-12 medium-9 tablet-10 tablet-centered columns">
								<div class="wrap-icon-confirm text-center">
									<span class="confirm-circle circle-reflex-bottom">
										<i class="mdi mdi-account-key"></i>
									</span>
								</div>

								<p class="text-center lighter-text gray-base-text">Para ser parte de <span class="sky-blue-text bold-text">{{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}</span>, debes completar un registro y recibir confirmación.</p>

								{!! $institution->contenido_registro_institucion !!}
							</div>
						</div>
					</div>

				@elseif($institution->tipo_registro_institucion == App\Institucion::getTypeRegister('survey'))
					{{-- Internal custom form --}}
					<section id="survey-content" class="survey-content">
						{{-- Render survey --}}
					</section>
					@include('public.surveytemplates')
				@else

					{{-- Default register form --}}
					@if(App\RegistroSesion::getLoginSocial())
						<div class="row">
							<div class="mobile-12 tablet-11 tablet-centered columns">
								<div class="content-social-register text-center">
									<label class="label title text-center text-md lighter-text">Regístrate a través de:</label>

									<ul class="social-login mobile-block-grid-1 tablet-block-grid-3 list-register-social text-center">
										<li>
											<a href="auth/facebook" class="login_facebook button small expand social-btn-facebook btn-lowerc radius btn-shadow btn-bold social-btn-register text-left">
												Facebook
												<i class="right mdi mdi-facebook icon-btn"></i>
											</a>
										</li>
										<li>
											<a href="auth/linkedin" class="login_linkedin button small expand social-btn-linkedin btn-lowerc radius btn-shadow btn-bold social-btn-register text-left">
												Linkedin
												<i class="right mdi mdi-linkedin-box icon-btn"></i>
											</a>
										</li>
										<li>
											<a href="{{ URL::route('auth.twitter') }}" class="login_twitter button small expand btn-lowerc radius btn-shadow btn-bold social-btn-twitter social-btn-register text-left">
												Twitter
												<i class="right mdi mdi-twitter icon-btn"></i>
											</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
					@endif

					<div class="row">
						<div class="small-12 tablet-11 tablet-centered columns">
							{{-- Alerts --}}
							@if($errors->any())
								<div data-alert class="alert-box-tp alert" style="display:block">
									<i class="icon-alert"></i>
									<span>
										<ul>
										@foreach ($errors->all() as $error)
											<li>{{ $error }}</li>
										@endforeach
										</ul>
									</span>
									<a href="#" class="close">&times;</a>
								</div>
							@endif

							<div class="content-register-inner">
								<div class="text-center">
									<label class="label title text-center text-md lighter-text"> Crea una cuenta completando los siguientes campos:</label>
								</div>

								{!! Form::open(array('route' => 'usuario.store', 'id' => 'form-new-account', 'data-abide' => '')) !!}
									<div class="row">
										<div class="small-4 columns">
											{!! Form::text('nombre_usuario', null, ['required' => 'required', 'placeholder' => 'Nombre']) !!}
										</div>
										<div class="small-4 columns">
											{!! Form::text('primer_apellido_persona', null, ['required' => 'required', 'placeholder' => 'Primer apellido']) !!}
										</div>
										<div class="small-4 columns">
											{!! Form::text('segundo_apellido_persona', null, ['placeholder' => 'Segundo apellido']) !!}
										</div>
									</div>
									<div class="row">
										<div class="small-4 columns">
											{!! Form::text('correo_electronico', null, [
												'id' => 'fld-email-register',
												'required' => 'required',
												'pattern' => 'email',
												'placeholder' => 'E-mail'
											]) !!}
										</div>
										<div class="small-4 columns">
											{!! Form::password('password', [
												'id' => 'password',
												'required' => 'required',
												'pattern' => 'alpha_num_dash',
												'placeholder' => 'Contraseña'
											]) !!}
											<small class="error">La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.</small>
										</div>
										<div class="small-4 columns">
											{!! Form::password('password_confirmation', [
												'required' => 'required',
												'placeholder' => 'Confirmar contraseña',
												'pattern' => 'alpha_num_dash',
												'data-equalto' => 'password'
											]) !!}
											<small class="error">Las claves no coinciden</small>
										</div>
									</div>

									<div class="row">
										<div class="small-6 medium-4 columns">
											<label class="label single">Fecha de nacimiento</label>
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
											<small class="error">El formato de fecha es incorrecto (yyyy-mm-dd)</small>
										</div>

										<div class="small-6 medium-4 columns end">
											<label class="label single">Género</label>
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

										@if(isset($chanels) && count($chanels) > 0)
											<div class="small-4 columns">
												{!! Form::select('codigo_canal_registro', ['' => Lang::get('user.select.chanel.register')] + $chanels, '', [
														'class' => 'chosen-select',
														'required' => 'required',
														'data-placeholder' => 'Elige un canal de registro.'
													])
												!!}
											</div>
										@endif
									</div>

									<div class="row">
										<div class="small-12 columns">
											<div id="terms-content" class="terms-content text-center">
												{!! Form::checkbox('aceptacion_terminos', 'yes', false, ['required' => 'required', 'id' => 'aceptacion_terminos']) !!}
												<label for="aceptacion_terminos" class="label-terms dark-text">
													Acepto los {!! link_to_route('terminos', 'Términos de Uso', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} y
													{!! link_to_route('privacidad', 'Políticas de Privacidad', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} de
													<span class="bold-text dark-text">{{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.</span>
												</label>
												<small class="error">Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de {{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.</small>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="small-12 tablet-4 tablet-centered columns">
											{!! Form::submit('Registrarse', ['class' => 'button medium sky-blue expand btn-lowerc btn-shadow radius']) !!}
										</div>
									</div>
									<input type="hidden" id="fecha_nacimiento_usuario" name="fecha_nacimiento_usuario" value="">
								{!! Form::close() !!}
							</div>
						</div>
					</div>
				@endif
			</div>

			@if($institution->modal_registro_datos)
				<div id="modal-base-material" class="reveal-modal-main medium clearfix" data-reveal data-openauto>
					{{-- Content modal info register --}}
					<div class="content-modal">
						{!! $institution->texto_modal_registro_datos !!}
					</div>
					{{-- Footer modal --}}
					<div class="footer-modal">
						<div class="row">
				            <div class="small-12 medium-3 medium-offset-9 columns">
				                <a href="#" class="close-reveal-modal button white tiny btn-shadow expand radius">Aceptar</a>
				            </div>
				        </div>
					</div>
				</div>
			@endif

		</div>
	</div>
</div>
@stop
