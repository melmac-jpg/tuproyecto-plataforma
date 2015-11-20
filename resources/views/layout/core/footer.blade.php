<div class="footer-info">
	<div class="md-wrapper">
		<div class="row">
			<div class="mobile-12 mobile-text-center tablet-7 columns">
				<ul class="left info-footer-copy">
					<li><span class="light-text bold-text text-md">&copy; 2014-2015 Fundación Bavaria - Todos los derechos reservados</span></li>
				</ul>
			</div>
			<div class="mobile-12 mobile-text-center tablet-5 columns">
				<ul class="right list-footer-social" @if(Auth::check()) style="padding-right:0px" @endif>
					<li>
						<a href="{{{ Cookie::get('_inst_youtube', Config::get('tuproyecto.social_youtube')) }}}" target="_blank" class="circle-social youtube">
							<i class="mdi mdi-youtube-play"></i>
						</a>
					</li>
					<li>
						<a href="{{{ Cookie::get('_inst_twitter', Config::get('tuproyecto.social_twitter')) }}}" target="_blank" class="circle-social twitter">
							<i class="mdi mdi-twitter"></i>
						</a>
					</li>
					<li>
						<a href="{{{ Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook')) }}}" target="_blank" class="circle-social facebook">
							<i class="mdi mdi-facebook"></i>
						</a>
					</li>
					{{-- <li>
						<a href="{{{ Config::get('tuproyecto.instagram') }}}" target="_blank">
							<i class="fa fa-instagram"></i>
						</a>
					</li> --}}
				</ul>
			</div>
		</div>
	</div>
</div>
