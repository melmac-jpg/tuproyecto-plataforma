{!! Form::open(array('route' => 'usuario.store', 'id' => 'form-new-account', 'data-abide' => '')) !!}
	@include ('public.login.registersocial')
	<div class="text-center">
		<label class="label title text-center text-md lighter-text"> Crea una cuenta completando los siguientes campos:</label>
	</div>
	<div class="row">
		<div class="small-6 columns input-field">
			{!! Form::text('nombre_usuario', null, ['required' => 'required', 'class' => 'validate']) !!}
			<label for="nombre_usuario">Nombre</label>
		</div>
		<div class="small-6 columns input-field">
			{!! Form::text('correo_electronico', null, [
				'id' => 'fld-email-register',
				'required' => 'required',
				'class' => 'validate',
				'pattern' => 'email'
			]) !!}
			<label for="correo_electronico" data-error="E-mail incorrecto.">E-mail</label>
		</div>
	</div>
	<div class="row">
		<div class="small-6 columns input-field">
			{!! Form::password('password', [
				'id' => 'password',
				'required' => 'required',
				'class' => 'validate',
				'pattern' => 'alpha_num_dash'
			]) !!}
			<label for="password" data-error="La clave solo acepta caracteres alfanuméricos sin acentos, ni caracteres extraños.">Contraseña</label>
		</div>
		<div class="small-6 columns input-field">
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
			{!! Form::hidden('typeuser',App\Usuario::typeUser('entity'),array("id"=>"typeuser")) !!}
			{!! Form::submit('Registrarse', ['class' => 'button xmedium sky-blue expand btn-lowerc btn-shadow radius']) !!}
		</div>
	</div>
{!! Form::close() !!}
