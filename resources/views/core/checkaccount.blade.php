<div id="modal-basic-register" class="reveal-modal-main small clearfix" data-reveal @if(Request::segment(1) != 'terminos') data-openauto data-noclose @endif>
	<div class="title-modal-top inst-bgcolor inst-color">
		<h6 class="inner-title-modal text-center">¡Actualiza los siguientes datos!</h6>
	</div>
	<div class="content-modal recovery-pass" style="position:relative;">
		{{-- Alerts --}}
		<div data-alert class="alert-box-tp">
			<i class="fa"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>
		@if( Auth::user()->codigo_estado == App\Estado::getState('confirm') || (empty(Auth::user()->correo_electronico) && App\RegistroSesion::getConfirmEmail()) )
			<div class="row collapse">
				<div class="small-12 columns">
					<span>{!! empty(Auth::user()->correo_electronico) ? Lang::get('app.confirm.mail.empty') : Lang::get('app.confirm.mail', ['mail' => Auth::user()->correo_electronico]) !!}</span>
				</div>
			</div>
			{!! Form::open(['route' => null, 'id' => 'form-forward-confirm', 'data-abide' => '']) !!}
				<br/>
				<div class="row collapse">
					<div class="small-12 columns">
						<small>Puedes cambiar tu dirección de correo electrónico y/o reenviar un nuevo mensaje de confirmación.</small>
					</div> 
				</div>
				<div class="row collapse">
					<div class="small-2 columns">
						<span class="prefix" title="correo electrónico" data-tooltip aria-haspopup="true"><i class="fa fa-envelope"></i></span>
					</div>
					<div class="small-10 columns">
						{!! Form::text('correo_electronico', Auth::user()->correo_electronico,
							array(
								'required' => 'required',
								'placeholder' => 'Correo electrónico',
								'pattern' => 'email'
						)) !!}
						<small class="error">E-mail incorrecto.</small>
					</div>
				</div>
				<div class="row collapse">
					<div class="small-12 columns">
						{!! Form::submit('Reenviar confirmación', array('class' => 'right small button secondary')) !!}
					</div>
				</div>
			{!! Form::close() !!}			
		@elseif(Session::get('_user_status') == App\Estado::getState('pendinginstitution'))
			<div class="row collapse">
				<div class="small-12 columns">
					<span>{{{ Lang::get('app.valid.institution') }}}</span>
				</div>
			</div>
			<div class="row collapse">
				<div class="small-12 columns">
					{!! link_to_route('logout', Lang::get('app.logout'), [], array('class' => 'button small right inst-bgcolor inst-color')) !!}
				</div>
			</div>
		@elseif(Session::get('_user_status') == App\Estado::getState('pending'))
			{!! Form::model(Auth::user(), array('route' => null, 'id' => 'form-basic-register', 'data-abide' => '')) !!}
				@if(empty(Auth::user()->correo_electronico))
					<div class="row collapse">
						<div class="small-2 columns">
							<span class="prefix" title="correo electrónico" data-tooltip aria-haspopup="true"><i class="fa fa-envelope"></i></span>
						</div>
						<div class="small-10 columns">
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
					<div class="small-2 columns">
						<span class="prefix" title="Nickname" data-tooltip aria-haspopup="true"><i class="fa fa-at"></i></span>
					</div>
					<div class="small-10 columns">
						{!! Form::text('nickname_usuario', null, array(
							'required' => 'required',
							'placeholder' => 'Nickname',
							'pattern' => '^([a-zA-Z0-9_-]){1,15}$',
							'maxlength' => '15'
						)) !!}
						<small class="error">El nickname no debe contener espacios, ni caracteres raros</small>
					</div>
				</div>
				<div class="row collapse">
					<div class="small-2 columns">
						<span class="prefix" title="Fecha de nacimiento" data-tooltip aria-haspopup="true"><i class="fa fa-calendar"></i></span>
					</div>
					<div class="small-10 columns">
						{!! Form::text('fecha_nacimiento_usuario', null, array(
							'class' => 'fdatepicker',
							'required' => 'required',
							'placeholder' => 'Fecha de nacimiento',
							'pattern' => 'date'
						)) !!}
						<small class="error">El formato de fecha es incorrecto (yyyy-mm-dd)</small>
					</div>
				</div>

				<div class="row collapse">
					<div class="small-3 small-offset-5 columns">
						{!! link_to_route('logout', Lang::get('app.logout'), [], array('class' => 'button small expand right inst-bgcolor inst-color')) !!}
					</div>
					<div class="small-3 small-offset-1 columns">
						{!! Form::submit('Continuar', array('class' => 'button small expand right inst-bgcolor inst-color')) !!}
					</div>
				</div>
				{!! Form::hidden( 'codigo_usuario', TuProyecto::encryptSrcParams([Auth::user()->codigo_usuario]) ) !!}
			{!! Form::close() !!}
		@endif
	</div>
</div>
