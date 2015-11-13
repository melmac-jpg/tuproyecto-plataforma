@extends('layout.core.layout')

@section('content')
<div id="terms-section">
	<div class="row">
		<div class="small-12 columns">
			<div id="verify-account" class="inner-signin panel-info">
				<div class="row">
					<div class="small-12 tablet-11 tablet-centered columns">
						<div class="content-register-inner">
							<div class="row collapse">
								<div class="small-12 columns">
									<span>{!! empty(Auth::user()->correo_electronico) ? Lang::get('app.confirm.mail.empty') : Lang::get('app.confirm.mail', ['mail' => Auth::user()->correo_electronico]) !!}</span>
								</div>
							</div>
							{!! Form::open(['route' => null, 'id' => 'form-forward-confirm', 'data-abide' => '']) !!}
								<h6 class="inner-title-modal text-center">¡Actualiza los siguientes datos!</h6>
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
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@stop