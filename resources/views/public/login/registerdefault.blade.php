
@if ($app->environment('production'))
	{!! Form::open(array('route' => 'usuario.store', 'id' => 'form-new-account', 'data-abide' => '')) !!}
		@include ('public.login.registersocial')
		<div class="text-center">
			<label class="label title text-center text-md lighter-text">Crea una cuenta completando los siguientes campos:</label>
		</div>
		<div class="row">
			<div class="small-4 columns input-field">
				{!! Form::text('nombre_usuario', null, ['required' => 'required', 'class' => 'validate']) !!}
				<label for="nombre_usuario">Nombre</label>
			</div>
			<div class="small-4 columns input-field">
				{!! Form::text('primer_apellido_persona', null, ['required' => 'required', 'class' => 'validate']) !!}
				<label for="primer_apellido_persona">Primer apellido</label>
			</div>
			<div class="small-4 columns input-field">
				{!! Form::text('segundo_apellido_persona', null, ['class' => 'validate']) !!}
				<label for="segundo_apellido_persona">Segundo apellido</label>
			</div>
		</div>

		<div class="row">
			<div class="small-6 medium-4 columns">
				<label class="label single">Fecha de nacimiento</label>
				<div class="row">
					<div class="mobile-4 columns">
						<select name="year" required data-placeholder="{{ Lang::choice('app.year', 1) }}" placeholder="{{ Lang::choice('app.year', 1) }}">
							<option value="" disabled selected>{{ Lang::choice('app.year', 1) }}</option>
							@foreach( TuProyecto::getPastYears() as $key => $value)
								<option value="{{ $key }}" {{ $key == old('year') ? 'selected': '' }}>{{ $value }}</option>
							@endforeach
						</select>
					</div>
					<div class="mobile-4 columns">
						<select name="month" required data-placeholder="{{ Lang::choice('app.month', 1) }}" placeholder="{{ Lang::choice('app.month', 1) }}">
							<option value="" disabled selected>{{ Lang::choice('app.month', 1) }}</option>
							@foreach( TuProyecto::getMonths() as $key => $value)
								<option value="{{ $key }}" {{ $key == old('month') ? 'selected': '' }}>{{ $value }}</option>
							@endforeach
						</select>
					</div>
					<div class="mobile-4 columns">
						<select name="day" required data-placeholder="{{ Lang::choice('app.day', 1) }}" placeholder="{{ Lang::choice('app.day', 1) }}">
							<option value="" disabled selected>{{ Lang::choice('app.day', 1) }}</option>
							@for($i = 1; $i <= 31; $i++)
								<option value="{{ $i }}" {{ $i == old('day') ? 'selected': '' }}>{{ $i }}</option>
							@endfor
						</select>
					</div>
				</div>
			</div>

			<div class="small-6 medium-4 columns">
				<label class="label single">Género</label>
				<select name="genero_persona" required data-placeholder="Seleccione género" placeholder="Seleccione género">
					<option value="" disabled selected>Seleccione género</option>
					@foreach( App\Usuario::$gender as $key => $value)
						<option value="{{ $key }}" {{ $key == old('genero_persona') ? 'selected': '' }}>{{ $value }}</option>
					@endforeach
				</select>
			</div>

			<div class="small-6 medium-4 columns">
				<label class="label single">Ciudad</label>
				<select name="codigo_ciudad" class="browser-default choice-select" required data-placeholder="Seleccione una ubicación">
					<option value=""></option>
					@foreach( App\Ciudad::getCities() as $city)
						<option value="{{ $city->key }}" {{ $city->key == old('codigo_ciudad') ? 'selected': '' }}>{{ $city->value }}</option>
					@endforeach
				</select>
			</div>
		</div>

		<div class="row">
			<div class="small-4 columns input-field">
				{!! Form::text('correo_electronico', null, [
					'id' => 'fld-email-register',
					'class' => 'validate',
					'required' => 'required',
					'pattern' => 'email'
				]) !!}
				<label for="correo_electronico" data-error="E-mail incorrecto.">E-mail</label>
			</div>
			<div class="small-4 columns input-field">
				{!! Form::password('password', [
					'id' => 'password',
					'class' => 'validate',
					'required' => 'required',
					'pattern' => 'alpha_num_dash'
				]) !!}
				<label for="password" data-error="La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.">Contraseña</label>
			</div>
			<div class="small-4 columns input-field">
				{!! Form::password('password_confirmation', [
					'required' => 'required',
					'pattern' => 'alpha_num_dash',
					'data-equalto' => 'password'
				]) !!}
				<label for="password_confirmation" data-error="Las claves no coinciden">Confirmar contraseña</label>
			</div>
		</div>

		<div class="row">
			<div class="small-12 columns">
				<div id="terms-content" class="terms-content text-center">
					{!! Form::checkbox('aceptacion_terminos', 'yes', false, ['required' => 'required', 'id' => 'aceptacion_terminos']) !!}
					<label for="aceptacion_terminos" class="label-terms dark-text" data-error="Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de {{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.">
						Acepto los {!! link_to_route('terminos', 'Términos de Uso', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} y
						{!! link_to_route('privacidad', 'Políticas de Privacidad', [], ['target' => '_blank', 'class' => 'sky-blue-text bold-text']) !!} de
						<span class="bold-text dark-text">{{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.</span>
					</label>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="small-12 tablet-4 tablet-centered columns input-field">
	 			<input type="hidden" name="outer_field" value="success" />
				{!! Form::hidden('typeuser',App\Usuario::typeUser('person'),array("id"=>"typeuser")) !!}
				{!! Form::submit('Registrarse', ['class' => 'button xmedium sky-blue expand btn-lowerc btn-shadow radius']) !!}
			</div>
		</div>
		<input type="hidden" id="fecha_nacimiento_usuario" name="fecha_nacimiento_usuario" value="">
	{!! Form::close() !!}
@else
	{!! Form::open(array('route' => 'usuario.store', 'id' => 'form-new-account', 'data-abide' => '')) !!}
		<div class="row">
			@if(App\RegistroSesion::getLoginSocial())
				<div class="tablet-6 columns">
					<div class="content-social-register text-center">
						<label class="label title text-center text-md gray-base-text gray-dark-text">Regístrate a través de:</label>
						<ul class="social-login mobile-block-grid-1 list-register-social text-center">
							<li>
								<a href="auth/facebook" class="login_facebook button xmedium expand social-btn-facebook btn-lowerc radius btn-shadow social-btn-register text-left">
									Facebook
									<i class="right mdi mdi-facebook icon-btn"></i>
								</a>
							</li>
							<li>
								<a href="auth/linkedin" class="login_linkedin button xmedium expand social-btn-linkedin btn-lowerc radius btn-shadow social-btn-register text-left">
									Linkedin
									<i class="right mdi mdi-linkedin-box icon-btn"></i>
								</a>
							</li>
							<li>
								<a href="{{ URL::route('auth.twitter') }}" class="login_twitter button xmedium expand btn-lowerc radius btn-shadow social-btn-twitter social-btn-register text-left">
									Twitter
									<i class="right mdi mdi-twitter icon-btn"></i>
								</a>
							</li>
						</ul>
						<p class="text-info clean-bottom text-center">
							<span class="gray-dark-text text-sm">(Nunca compartiremos tu información con terceros)</span>
						</p>
					</div>
				</div>
			@endif
			<div class="tablet-6 columns">
				<div class="content-login-inner">
					<div class="text-center">
						<label class="label title text-center text-md gray-base-text gray-dark-text">Crea una cuenta completando los siguientes campos:</label>
					</div>
					<div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-email prefix"></i>
							{!! Form::text('correo_electronico', null, [
								'id' => 'fld-email-register',
								'class' => 'validate',
								'required' => 'required',
								'pattern' => 'email'
							]) !!}
							<label for="correo_electronico" data-error="E-mail incorrecto.">E-mail</label>
						</div>
					</div>

					<div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-lock prefix"></i>
							{!! Form::password('password', [
								'id' => 'password',
								'class' => 'validate',
								'required' => 'required',
								'pattern' => 'alpha_num_dash'
							]) !!}
							<label for="password" data-error="La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.">Contraseña</label>
						</div>
					</div>

					<div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-lock prefix"></i>
							{!! Form::password('password_confirmation', [
								'id' => 'password_confirmation',
								'class' => 'validate',
								'required' => 'required',
								'pattern' => 'alpha_num_dash',
								'data-equalto' => 'password'
							]) !!}
							<label for="password_confirmation" data-error="Las claves no coinciden">Confirmar contraseña</label>
						</div>
					</div>

					<div class="row">
						<div class="small-12 columns">
							{!! Form::submit('Registrarse', ['class' => 'button xmedium sky-blue expand btn-lowerc btn-shadow radius']) !!}
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="small-12 columns text-center">
				<span class="gray-dark-text text-sm">
					Al registrarte, aceptas los <a href="{{ route('terminos') }}" target="_blank" class="sky-blue-text" title="Términos de Uso">Términos de Uso</a> y las <a href="{{ route('privacidad') }}" target="_blank" class="sky-blue-text" title="Políticas de Privacidad">Políticas de Privacidad</a>, incluyendo el <a href="{{ route('privacidad') }}#cookies" target="_blank" class="sky-blue-text" title="Uso de Cookies">Uso de Cookies</a>.
				</span>
			</div>
		</div>

	{!! Form::close() !!}
@endif
