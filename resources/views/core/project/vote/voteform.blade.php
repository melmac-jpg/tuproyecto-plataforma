<div class="content-form-login">
	<div class="row">
        <div class="{{ App\RegistroSesion::getLoginSocial() ? 'tablet-6' : 'small-12' }} columns">
			<div class="content-login-inner">
				<div class="text-center">
					<label class="label title text-center text-md gray-base-text gray-dark-text">Ingresa tus datos para continuar</label>
				</div>
				{!! Form::open(['action' => null, 'id' => 'form-user-vote', 'name' => 'form-user-vote', 'data-abide' => '']) !!}
					<div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-email prefix"></i>
							{!! Form::text('correo_electronico', Input::old('correo_electronico'), [
								'id' => 'correo_electronico_user_vote',
								'class' => 'validate',
								'required' => 'required',
								'pattern' => 'email'
							])
							!!}
							<label for="correo_electronico" data-error="E-mail incorrecto.">E-mail</label>
						</div>
                    </div>
                    <div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-account prefix"></i>
							{!! Form::text('name', Input::old('name'), [
								'id' => 'name_user_vote',
								'class' => 'validate',
								'required' => 'required',
							])
							!!}
							<label for="name_user_vote" data-error="Campo obligatorio.">Nombre</label>
						</div>
					</div>
                    <div class="row">
						<div class="small-12 columns input-field">
							<i class="mdi mdi-phone prefix"></i>
							{!! Form::text('phone', Input::old('phone'),[
                                'id' => 'phone_user_vote',
								'class' => 'validate phone-mask-co',
								'required' => 'required'
							])
							!!}
							<label for="phone_user_vote" data-error="Campo obligatorio.">Celular</label>
						</div>
                    </div>
                    <div class="row">
                        <div id="terms-content" class="terms-content text-left">
                            <input type="checkbox" name="manejo_datos" id="manejo_datos" value="yes" required="" class="validate">
                            <label for="manejo_datos" class="label-terms dark-text" data-error="Debes aceptar los los terminos de datos para continuar">
							Acepto los <a href="{{ route('privacidad') }}" target="_blank" rel="noopener noreferrer">términos de manejos de datos</a>
                            </label>
                        </div>
                    </div>

					@if(isset($errors) && $errors->any())
						<br>
						<div class="row">
							<div class="small-12 columns">
								<div data-alert class="notice-box-tp alert" style="display:block;">
									<i class="icon-alert"></i>
									<span>
										<ul>
											@foreach ($errors->all() as $error)
												<li>{!! $error !!}</li>
											@endforeach
										</ul>
									</span>
								</div>
							</div>
						</div>
					@endif

					<div class="row">
						<div class="small-12 columns">
                            <br><br>
							{!! Form::submit(trans('app.vote'), ['class' => 'button xmedium sky-blue expand btn-lowerc btn-shadow radius widget-login-recaptcha', 'data-key-recaptcha' => App\RegistroSesion::getRecaptchaKey()]) !!}
						</div>
					</div>
				{!! Form::close() !!}
			</div>
		</div>
    </div>
</div>
