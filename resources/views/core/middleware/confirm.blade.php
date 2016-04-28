@extends('layout.core.layout')

@section('content')
<div id="verify-account-section" class="wrapper-signin">
	<div class="row">
		<div class="small-12 tablet-4 tablet-centered columns">
			<div id="verify-account-content" class="inner-signin panel-info">
				<div class="row">
					<div class="small-12 columns">
						<div class="content-verify-account-inner">

							<div class="wrap-icon-confirm text-center">
								<span class="confirm-circle circle-reflex-bottom">
									<i class="mdi mdi-email"></i>
								</span>
							</div>

							<p class="text-center text-md lighter-text">{!! empty(Auth::user()->correo_electronico) ? Lang::get('app.confirm.mail.empty') : Lang::get('app.confirm.mail', ['mail' => Auth::user()->correo_electronico, 'institution' => App\RegistroSesion::getInstitutionName()]) !!}</p>

							{!! Form::open(['route' => null, 'id' => 'form-forward-confirm', 'data-abide' => '']) !!}
								<h6 class="inner-title-modal text-center">¡Actualiza los siguientes datos!</h6>
								<br/>

								<div class="row collapse">
									<div class="small-12 columns">
										<small class="text-center">Puedes cambiar tu dirección de correo electrónico y/o reenviar un nuevo mensaje de confirmación.</small>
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
										{!! Form::submit('Reenviar confirmación', ['class' => 'button xmedium sky-blue expand btn-shadow radius']) !!}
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
