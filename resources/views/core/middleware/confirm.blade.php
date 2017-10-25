@extends('layout.core.layout')

@section('content')
<div id="registration-user-wrapper" class="wrapper-signin">
	<div class="row">
		<div class="mobile-12 columns">
			<div class="card">
			    <div class="card-content">
			      <h3 class="registration-process-title">Crea tu perfil en cuatro pasos</h3>
			    </div>
			    <div class="card-tabs registration-process-menu">
			      <ul class="tabs tabs-fixed-width" data-tab>
			        <li class="tab tab-title">
			        	<a class="registration-menu-item" href="#mail-confirmation">
			        		<span class="registration-circle-number icon-circle"><i class="registration-steps-number number-1 registration-check"></i></span>CONFIRMA TU CORREO
			        	</a>
			        </li>
			        <li class="tab tab-title active">
			        	<a class="registration-menu-item active" href="#general-user-info">
			        		<span class="registration-circle-number icon-circle"><i class="registration-steps-number registration-active number-2"></i></span>EDITA TU PERFIL
			        	</a>
			        </li>
			        <li class="tab tab-title">
			        	<a class="registration-menu-item" href="#social-community-channels">
			        		<span class="registration-circle-number icon-circle"><i class="registration-steps-number number-3"></i></span>ELIGE TUS CANALES
			        	</a>
			        </li>
			        <li class="tab tab-title">
			        	<a class="registration-menu-item" href="#entity-creation">
			        		<span class="registration-circle-number icon-circle"><i class="registration-steps-number number-4"></i></span>CREA UNA ENTIDAD
			        	</a>
			        </li>
			      </ul>
			    </div>
			    <div class="card-content tabs-content grey lighten-4">

			      	<section id="mail-confirmation" class="content">

						<div class="row col-equal-height">
							<div class="small-12 tablet-4 columns">
								<div class="registration-process-border">
									<div class="reg-process-info-box">
										<small class="reg-process-info-steps">PASO 1 DE 4</small>
										<h5 class="reg-process-info-title">Confirma tu dirección de correo electrónico</h5>
									</div>

								</div>
							</div>

							<div class="small-12 tablet-8 columns">
								<div class="reg-content-box">

										<p class="mail-confirmation-text">¡Gracias por unirte a nuestra red!</p>
										<p class="mail-confirmation-text">Confirma tu correo electrónico para tener acceso a las funciones de la plataforma <b>(nombre plataforma)</b>. Un mensaje de confirmación fue enviado a <b>elcorreodelusuario@email.com</b></p>
										<span class="mail-confirmation-note">* Puedes cambiar tu dirección de correo electrónico y/o reenviar un nuevo mensaje de confirmación.</span>

										<div class="row">
											<div class="small-12 columns">
												<form class="registration-process-form" action="">
													<div class="row">
														<div class="small-12 columns input-field">
															<input type="text" id="email_confirm">
															<label for="email_confirm">Correo electrónico de confirmación</label>
														</div>
													</div>

													<input type="submit" class="registration-confirm-email-button button small btn-shadow radius btn-resetc" value="REENVIAR MENSAJE DE CONFIRMACIÓN">
												</form>
											</div>
										</div>
								</div>
							</div>

						</div>
			      	</section>


			      	<section id="general-user-info" class="content active">


						<div class="row col-equal-height">
							<div class="small-12 tablet-4 columns">
								<div class="registration-process-border">
									<div class="reg-process-info-box">
										<small class="reg-process-info-steps">PASO 2 DE 4</small>
										<h5 class="reg-process-info-title">Datos generales</h5>
										<p class="reg-process-info-text">Completa los siguientes datos para continuar con el proceso de registro.</p>

										<div class="upload-profile-img-main">
											<div class="upload-profile-img-box">
												<img class="upload-profile-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/general/no-profile-image.svg" alt="">
											</div>
											<a class="upload-img-icon-circle btn-floating btn-small waves-effect waves-light button-inst-secondary"><i class="mdi mdi-plus"></i></a>
										</div>
										<span class="upload-image-note">Sube una imagen de perfil</span>
									</div>

								</div>

							</div>

							<div class="small-12 tablet-8 columns">
								<div class="reg-content-box">

									<div class="medium-6 columns">
										<div class="row">
											<div class="small-12 columns">
												<form class="registration-process-form" action="">
													<div class="row">
														<div class="small-12 columns input-field">
															<input type="text" id="email_confirm">
															<label for="email_confirm">Nombre</label>
														</div>
													</div>

												</form>
											</div>
										</div>
									</div>

									<div class="medium-6 columns">
										<div class="row">
											<div class="small-12 columns">
												<form class="registration-process-form" action="">
													<div class="row">
														<div class="small-12 columns input-field">
															<input type="text" id="email_confirm">
															<label for="email_confirm">Primer apellido</label>
														</div>
													</div>

													<input type="submit" class="registration-next-email-button right button small btn-shadow radius btn-resetc" value="SIGUIENTE">
												</form>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

			      	</section>





			      	<section id="social-community-channels" class="content">Elige tus canales</section>
			      	<section id="entity-creation" class="content">Crea una entidad</section>
			    </div>
			  </div>
		</div>
	</div>
</div>

{{-- <div id="verify-account-section" class="wrapper-signin">
	<div class="row">
		<div class="mobile-12 small-11 tablet-7 medium-5 small-centered columns">
			<div id="verify-account-content" class="inner-signin panel-info radius">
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

								<div class="row">
									<div class="small-12 columns">
										<small class="text-center">Puedes cambiar tu dirección de correo electrónico y/o reenviar un nuevo mensaje de confirmación.</small>
									</div>
								</div>
								<div class="row">
									<div class="small-12 columns input-field">
										{!! Form::text('correo_electronico', Auth::user()->correo_electronico,
											array(
												'required' => 'required',
												'class' => 'validate',
												'pattern' => 'email'
										)) !!}
										<label for="correo_electronico" data-error="E-mail incorrecto.">E-mail</label>
									</div>
								</div>
								<div class="row">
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
</div> --}}
@stop
