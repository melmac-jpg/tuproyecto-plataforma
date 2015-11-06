<div class="footer-info">
	<div class="md-wrapper">
		<div class="row">
			<div class="large-7 columns first-info-footer">
				<ul class="left list-footer-info">
					<li>Con Tecnología</li>
					<li>
						<a href="{{{ Config::get('tuproyecto.url') }}}">
							<img src="{{{ Config::get('tuproyecto.logo') }}}" alt="TuProyecto.com" title="{{{ Config::get('tuproyecto.title') }}}">
						</a>
					</li>
				</ul>
			</div>
			<div class="large-5 columns second-info-footer text-right">
				<ul class="list-footer-social" @if(Auth::check()) style="padding-right:0px" @endif>
					<li>
						<a href="{{{ Config::get('tuproyecto.social_facebook') }}}" target="_blank">
							<i class="fa fa-facebook-official"></i>
							{{-- <i class="social social-facebook-lt"></i> --}}
						</a>
					</li>
					<li>
						<a href="{{{ Config::get('tuproyecto.social_twitter') }}}" target="_blank">
							<i class="fa fa-twitter"></i>
							{{-- <i class="social social-twitter-icon"></i> --}}
						</a>
					</li>
					<li>
						<a href="{{{ Config::get('tuproyecto.social_youtube') }}}" target="_blank">
							<i class="fa fa-youtube"></i>
							{{-- <i class="social social-youtube-icon"></i> --}}
						</a>
					</li>
					<li>
						<a href="{{{ Config::get('tuproyecto.instagram') }}}" target="_blank">
							<i class="fa fa-instagram"></i>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</div>
