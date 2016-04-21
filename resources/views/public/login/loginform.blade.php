@if(App\RegistroSesion::getLoginSocial())
	<div class="row">
		<div class="mobile-12 columns">
			<div class="content-social-register text-center">
				<label class="label title text-center text-md lighter-text">Inicia sesión a través de:</label>

					<ul class="social-login mobile-block-grid-1 list-register-social text-center">
						<li>
							<a href="auth/facebook" class="login_facebook button small expand social-btn-facebook btn-lowerc radius btn-shadow btn-bold social-btn-register text-left">
								Facebook
								<i class="right mdi mdi-facebook icon-btn"></i>
							</a>
						</li>
						<li>
							<a href="auth/linkedin" class="login_linkedin button small expand social-btn-linkedin btn-lowerc radius btn-shadow btn-bold social-btn-register text-left">
								Linkedin
								<i class="right mdi mdi-linkedin-box icon-btn"></i>
							</a>
						</li>
						<li>
							<a href="{{ URL::route('auth.twitter') }}" class="login_twitter button small expand btn-lowerc radius btn-shadow btn-bold social-btn-twitter social-btn-register text-left">
								Twitter
								<i class="right mdi mdi-twitter icon-btn"></i>
							</a>
						</li>
					</ul>
				<p class="text-info clean-bottom">
					<span class="light-text text-xsm">(Nunca compartiremos tu información con terceros)</span>
				</p>
			</div>
		</div>
	</div>
@endif

<div class="row">
	<div class="small-12 columns">
		{{-- Alerts --}}
		@if(Session::has('login_error'))
			<div data-alert class="alert-box-tp alert" style="display:block">
				<i class="icon-alert"></i>
				<span>{!! Session::get('login_error') !!}</span>
				<a href="#" class="close">&times;</a>
			</div>
		@endif

		<div class="content-login-inner">
			<div class="text-center">
				<label class="label title text-center text-md light-text">Ingresa con tu e-mail y contraseña</label>
			</div>
			{!! Form::open(array('route' => 'auth.login','id' => 'form-login-email', 'data-abide' => '')) !!}
				<div class="row collapse">
					<div class="small-2 columns">
				      <span class="prefix"><i class="fa fa-envelope"></i></span>
				    </div>
					<div class="small-10 columns">
						{!! Form::text('correo_electronico', Input::old('correo_electronico'), [
							'id' => 'correo_electronico',
							'required' => 'required',
							'placeholder' => 'E-mail',
							'pattern' => 'email'
						])
						!!}
						<small class="error">E-mail incorrecto.</small>
					</div>
				</div>
				<div class="row collapse">
					<div class="small-2 columns">
				      <span class="prefix"><i class="fa fa-key"></i></span>
				    </div>
					<div class="small-10 columns">
						{!! Form::password('password', [
							'required' => 'required',
							'placeholder' => 'Contraseña'
						])
						!!}
						<small class="error">Campo obligatorio.</small>
					</div>
				</div>
				<div class="row">
					<div class="small-12 columns">
						<div id="terms-policy-login">
							{{-- render terms policy --}}
						</div>
					</div>
				</div>
				<div class="row">
					<div class="small-12 columns">
						{!! Form::submit(Lang::get('app.login'), array('class' => 'button medium sky-blue expand btn-lowerc btn-shadow radius')) !!}
					</div>
				</div>
				<div class="row">
					<div class="small-12 columns text-center">
						{!! link_to('password/email', Lang::get('user.forgot.password'), array(
							'class' => 'text-sm sky-blue-text lighter-text'
						)) !!}
					</div>
				</div>
			{!! Form::close() !!}
		</div>

	</div>
</div>
