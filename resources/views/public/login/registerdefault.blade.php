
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
		<div class="small-4 columns input-field">
			{!! Form::text('correo_electronico', null, [
				'id' => 'fld-email-register',
				'required' => 'required',
				'class' => 'validate',
				'pattern' => 'email'
			]) !!}
			<label for="correo_electronico" data-error="E-mail incorrecto.">E-mail</label>
		</div>
		<div class="small-4 columns input-field">
			{!! Form::password('password', [
				'id' => 'password',
				'required' => 'required',
				'class' => 'validate',
				'pattern' => 'alpha_num_dash'
			]) !!}
			<label for="password" data-error="La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.">Contraseña</label>
		</div>
		<div class="small-4 columns input-field">
			{!! Form::password('password_confirmation', [
				'required' => 'required',
				'class' => 'validate',
				'pattern' => 'alpha_num_dash',
				'data-equalto' => 'password'
			]) !!}
			<label for="password_confirmation" data-error="Las claves no coinciden">Confirmar contraseña</label>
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
		</div>

		<div class="small-6 medium-4 columns">
			<label class="label single">Género</label>
			<ul class="inline-list-grid">
				<li>
					<input type="radio" name="genero_persona" id="genero_male" value="1" class="with-gap" required>
					<label for="genero_male">Hombre</label>
				</li>
				<li>
					<input type="radio" name="genero_persona" id="genero_female" value="2" class="with-gap" required>
					<label for="genero_female">Mujer</label>
				</li>
			</ul>
		</div>

		<div class="small-6 medium-4 columns">
			<select name="codigo_ciudad" class="browser-default choice-select" required data-placeholder="Seleccione una ubicación">
				<option value=""></option>
				@foreach( App\Ciudad::getCities() as $city)
					<option value="{{ $city->key }}">{{ $city->value }}</option>
				@endforeach
			</select>
			<label>Ciudad</label>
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
