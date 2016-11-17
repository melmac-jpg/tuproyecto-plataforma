<div class="strip-sign-up show-for-tablet-up">
	<div class="row">
		<div class="mobile-10 mobile-offset-2 small-8 small-offset-4 tablet-5 tablet-offset-7 medium-3 medium-offset-9 columns text-right">
			<ul class="right inline-list-grid align-center buttons-sign-up">
				<li>
					<a href="#" data-reveal-id="modal-login" class="button expand xsmall white btn-lowerc btn-shadow radius bold-text">Inicia sesión</a>
				</li>
				<li>
					<a href="{{ URL::route('register') }}" class="button expand xsmall sky-blue btn-lowerc btn-shadow radius bold-btn">{{ transtp('register') }}</a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div class="strip-sign-up-mobile hidesoft">
	<div class="row">
		<div class="mobile-6 columns">
			<a href="{{ URL::route('login') }}" class="button xsmall radius inst-secondary-outline color-as-link btn-clean-margin expand btn-resetc lighter-text" data-reveal-id="modal-login">Iniciar Sesión</a>
		</div>
		<div class="mobile-6 columns">
			<a href="{{ URL::route('register') }}" class="button xsmall radius button-inst-secondary btn-clean-margin expand lighter-text">{{ transtp('register') }}</a>
		</div>
	</div>
</div>
