
{!! Form::open(array('route' => 'usuario.store', 'id' => 'form-new-account', 'data-abide' => '')) !!}
	@include ('public.login.registersocial')
	<div class="text-center">
		<label class="label title text-center text-md lighter-text"> Crea una cuenta completando los siguientes campos:</label>
	</div>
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
 			<input type="hidden" name="outer_field" value="success" />
			{!! Form::hidden('typeuser',App\Usuario::typeUser('person'),array("id"=>"typeuser")) !!}
			{!! Form::submit('Registrarse', ['class' => 'button medium sky-blue expand btn-lowerc btn-shadow radius']) !!}
		</div>
	</div>
	<input type="hidden" id="fecha_nacimiento_usuario" name="fecha_nacimiento_usuario" value="">
{!! Form::close() !!}