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
			{{-- banner new desight  --}}
			<div id="header-new-design" class="rows">
				<div id="gradient-header-new-design">
				</div>
			</div>
			{{-- seccion 1  --}}
			<div id="section1-new-design" class="row">
				<div class="small-4 columns">
					<div class="center-block circle-new-design">
						<i class="mdi mdi-share-variant white-text mdi-36px"></i>
					</div>
					<p class="text-center text-icon">¿Tu emprendimiento es innovador, <br> empleas la tecnología para crear <br> nuevas soluciones y creces de <br> manera acelerada, rentable y  <br> sostenida?</p>
				</div>
				<div class="small-4 columns">
					<div class="center-block circle-new-design">
						<i class="mdi mdi-apple-safari white-text mdi-36px"></i>
					</div>
					<p class="text-center text-icon">¿Tienes un equipo heterogéneo y <br> multidisciplinario? <br> <br> ¿Sueñas con llegar a nuevos <br> mercados nacionales e <br> internacionales?</p>
				</div>
				<div class="small-4 columns">
					<div class="center-block circle-new-design">
						<i class="mdi mdi-face white-text mdi-36px"></i>
					</div>
					<p class="text-center text-icon">¿No solo te motiva generar impacto <br> económico para tu empresa, sino que <br> además, te inspira generar empleos <br> de calidad y respetar al medio <br> ambiente?</p>
				</div>
			</div>
			{{-- seccion2  --}}
			<div id="section2-new-design" class="small-12">
				<h2 class="text-center title-red-new-design">Si la respuesta es si, entonces eres un:</h2>
				<div class="small-6 small-offset-3 columns text-center" id="container-section2">
					<h1 id="title1-section2">EMPRENDEDOR</h1> <br><h2 id="title2-section2"> DE ALTO IMPACTO<h2>
					<p>Si quieres participar</p>
					<button style="font-weight: bold;border-radius: 15px;padding: 15px 21px;font-family: 'Montserrat Medium';"><a href="https://emprendimientoinnpulsa.com/convocatoria/aldea-20" style="color: #FFD535;">Aplicación Aldea</a></button>
				</div>
			</div>

		</div>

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
						{!! HTML::image((isset($parameters['imagen_footer']) ? $parameters['imagen_footer'] : Config::get('tuproyecto.logo')), 'Logo', array('id' => 'logo-bottom-inst')) !!}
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
