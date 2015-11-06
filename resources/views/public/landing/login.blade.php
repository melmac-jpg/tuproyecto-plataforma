<section id="register-wrap-land" class="register-wrap-land gradient-inst-land">
	<div class="md-wrapper">
		<div class="register-title text-center landing-color-primary">
			<h2>{{{ isset($parameters['title_login']) ? $parameters['title_login'] : '' }}}</h2>
		</div>
		<div class="row">
			<div class="mobile-12 tablet-5 medium-12 columns text-center">
				{!! HTML::image((isset($parameters['imagen_login']) ? $parameters['imagen_login'] : Config::get('tuproyecto.logo')), 'only-logo', array('class' => 'logo-inst-social')) !!}
			</div>
			{{-- <div class="mobile-12 tablet-7 medium-12 columns">
				<ul class="mobile-block-grid-1 tablet-block-grid-1 medium-block-grid-3 list-register-social text-center" id="social-login">
					<li>
						<a href="auth/facebook" class="login_facebook button expand social-btn-register social-btn-facebook">
							<i class="fa fa-facebook"></i>
							Ingresa con Facebook
						</a>
					</li>
					<li>
						<a href="auth/linkedin" class="login_linkedin button expand social-btn-register social-btn-linkedin">
							<i class="fa fa-linkedin-square"></i>
							Ingresa con Linkedin
						</a>
					</li>
					<li>
						<a href="{{ URL::route('auth.twitter') }}" class="login_twitter button expand social-btn-register social-btn-twitter">
							<i class="fa fa-twitter"></i>
							Ingresa con Twitter
						</a>
					</li>
				</ul>
			</div>
		</div>
		<div class="note-register-land text-center">
			<span class="separator-middle">&minus;</span>
			<p class="note-register">Ingresa con tu
				<a href="#" class="link-register" data-reveal-id="modal-login-email">e-mail y contraseña</a>
				 o crea una
				<a href="#" class="link-register" data-reveal-id="modal-new-account">cuenta nueva</a>.</p>
			<span class="separator-middle">&minus;</span>
		</div> --}}
	</div>
</section>
