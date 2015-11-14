@extends('layout.core.layout')

@section('content')
<div id="terms-section">
	<div class="row">
		<div class="small-12 columns">
			<div id="register-content" class="inner-signin panel-info">
				<div class="row">
					{{-- Alerts --}}
					@if($errors->terms->first())
						<div data-alert class="alert-box-tp alert" style="display:block">
							<i class="icon-alert"></i>
							<span>{{ $errors->terms->first() }}</span>
							<a href="#" class="close">&times;</a>
						</div>
					@endif
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="content-register-inner">
							{!! Form::open(array('route' => 'step.terminos.store', 'class' => 'form', 'data-abide' => '')) !!}
								<div class="row">
									<div class="text-center">
										<label class="label title text-center text-md lighter-text">
											<strong>Nuestros términos de Uso y Políticas de Privacidad han cambiado</strog>
										</label>
									</div>
									<div class="text-center">
										<label class="label title text-center text-md lighter-text">
											Para poder utilizar nuestros servicios, debes aceptar las condiciones del servicio de  {{{ ucwords( App\RegistroSesion::getInstitutionName() ) }}}.
										</label>
									</div>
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
										{!! Form::submit('Continuar', ['class' => 'button medium sky-blue expand btn-lowerc btn-shadow radius']) !!}
									</div>
								</div>
							{!! Form::close() !!}
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@stop
