



@extends('layout.landing.layout')

@section('content')
	<div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">

		{{-- Alerts --}}
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		{{-- Header --}}
		@include('public.landing.institutions.innpulsa.header')

		{{-- main land  --}}
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">

			<div id="header-new-design5" class="rows">
				<div id="gradient-header-new-design5">

				</div>
			</div>
			<div id="container-section1-page5">
				<h1 id="title1-page5" class="text-center">NUESTRO IMPACTO</h1>
				<div class="row" id="numers-page5">
					<div class="small-3 large-3 columns">
						<h2 class="text-center text1-page5">28</h2>
						<h4 class="text-center text2-page5">Departamentos cubiertos</h4>
					</div>
					<div class="small-3 large-3 columns">
						<h2 class="text-center text1-page5">800+</h2>
						<h4 class="text-center text2-page5">Emprendimientos atendidos</h4>
					</div>
					<div class="small-3 large-3 columns">
						<h2 class="text-center text1-page5">+30.000</h2>
						<h4 class="text-center text2-page5">Millones invertidos en emprendimientos y aliados</h4>
					</div>
					<div class="small-3 large-3 columns">
						<h2 class="text-center text1-page5">+5.000</h2>
						<h4 class="text-center text2-page5">Millones otorgados en capital semilla</h4>
					</div>
				</div>

				{{-- Porcentajes --}}

				<div class="row" id="container-percentage">
					<div class="small-8 small-offset-2">
						<div class="small-6 large-6 columns">
							<small class="title-percentage">EXPANSIÓN A NUEVOS MERCADOS</small>
							<div class="progress radius">
								<span class="meter meter1"></span>
							</div>
							<p class="text-percentage-page5 right text-right">76%</p>
							<small class="title-percentage">CRECIMIENTO EN VENTAS PROMEDIO</small>
							<div class="progress radius">
								<span class="meter meter2"></span>
							</div>
							<p class="text-percentage-page5 right text-right">11%</p>
						</div>
						<div class="small-6 large-6 columns">
						<small class="title-percentage">CRECIMIENTO EN EMPLEOS</small>
							<div class="progress radius">
								<span class="meter meter2"></span>
							</div>
							<p class="text-percentage-page5 right text-right">20%</p>							
						</div>
					</div>
				</div>
			</div>
			<div id="yellow-bar">

			</div>


			@include('public.landing.institutions.innpulsa.stats')



			{{-- Footer --}}
			<footer class="footer" id="footer-land">
				{{-- Sitemap footer --}}
				@include('public.landing.sitemap')
				{{-- Social and copyright footer --}}
				<div class="copyright-social-footer">
					<div class="row valign-middle">
						<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-left">
							<span class="inst-copyright">Todo el contenido &copy; {{ $institution->nombre_institucion }} {{ date('Y') }}</span>
						</div>
						<div class="mobile-12 tablet-4 columns text-center">

						</div>
						<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-right">
							<ul class="list-social-footer text-small-right text-mobile-center">
								<li>
									<a href="{{{ Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
										<i class="mdi mdi-facebook"></i>
									</a>
								</li>
								<li>
									<a href="{{{ Cookie::get('_inst_twitter', Config::get('tuproyecto.social_twitter')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
										<i class="mdi mdi-twitter"></i>
									</a>
								</li>
								<li>
									<a href="{{{ Cookie::get('_inst_youtube', Config::get('tuproyecto.social_youtube')) }}}" target="_blank" class="icon-circle medium icon-24 footer-social-icons">
										<i class="mdi mdi-youtube"></i>
									</a>
								</li>
							</ul>
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/mintic-logo.png" alt="Mintic logo">
						</div>
					</div>
				</div>
			</footer>
		</div>
@stop
