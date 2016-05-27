{!! Form::open(array('route' => 'usuario.store', 'id' => 'form-new-account', 'data-abide' => '')) !!}
	@include ('public.login.registersocial')
	<div class="text-center">
		<label class="label title text-center text-md lighter-text"> Crea una cuenta completando los siguientes campos:</label>
	</div>
	<div class="row">
		<div class="small-6 columns">
			{!! Form::text('nombre_usuario', null, ['required' => 'required', 'placeholder' => 'Nombre']) !!}
		</div>
		<div class="small-6 columns">
			{!! Form::text('correo_electronico', null, [
				'id' => 'fld-email-register',
				'required' => 'required',
				'pattern' => 'email',
				'placeholder' => 'E-mail'
			]) !!}
		</div>
	</div>
	<div class="row">
		<div class="small-6 columns">
			{!! Form::password('password', [
				'id' => 'password',
				'required' => 'required',
				'pattern' => 'alpha_num_dash',
				'placeholder' => 'Contraseña'
			]) !!}
			<small class="error">La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.</small>
		</div>
		<div class="small-6 columns">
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
			{!! Form::hidden('typeuser',App\Usuario::typeUser('entity'),array("id"=>"typeuser")) !!}
			{!! Form::submit('Registrarse', ['class' => 'button medium sky-blue expand btn-lowerc btn-shadow radius']) !!}
		</div>
	</div>
{!! Form::close() !!}