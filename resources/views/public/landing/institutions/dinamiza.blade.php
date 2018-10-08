@extends('layout.landing.layout')
@section('content')

    <div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">

        <div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>
		{{-- Header --}}
		@include('public.landing.header')



        <!-- slider -->
		<section id="terpel-slider">
			<figure class="slick-slider-terpel">
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-large" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-banner-votaciones-1920x650.jpg" alt="">
					{{-- <img class="slider-img img-1200x650-medium" src="	https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1200x650/terpel-disenaelcambio-banner-votaciones-1200x650.jpg" alt="">
					<img class="slider-img img-480x650-mobile" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-banner-votaciones-480x650.jpg" alt=""> --}}
					<div class="slick-slider-content">
						<div class="row">
							<div class="tablet-8 columns small-centered">
								<div class="slider-content text-center">
                                    <img class="terpel-dfc-like" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/terpel-disenaelcambio-like.png" alt="">
									<h2 class="slick-title-2">ES HORA DE VOTAR POR TU PROYECTO FAVORITO</h2>
									<h1 class="slick-title-1 paragraph-hpadding-both">Busca y selecciona tu proyecto favorito, haz click en el botón <span>Me gusta</span>, completa la información y súmale tu voto.</h1>
                                    <a href="https://disenaelcambio.fundacionterpel.org/proyecto?program=177" class="button large sky-blue radius terpel-vote-button">VOTA AQUÍ</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				{{-- <div class="wrap-img-slider">
					<img class="slider-img img-1920x650-large" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-2-1920x650.jpg" alt="">
					<img class="slider-img img-1200x650-medium" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1200x650/terpel-disenaelcambio-slider-2-1200x650.jpg" alt="">
					<img class="slider-img img-480x650-mobile" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-2-480x650.jpg" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-large" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-3-1920x650.jpg" alt="">
					<img class="slider-img img-1200x650-medium" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1200x650/terpel-disenaelcambio-slider-3-1200x650.jpg" alt="">

					<img class="slider-img img-480x650-mobile" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-3-480x650.jpg" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-large" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-4-1920x650.jpg" alt="">
					<img class="slider-img img-1200x650-medium" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1200x650/terpel-disenaelcambio-slider-4-1200x650.jpg" alt="">
					<img class="slider-img img-480x650-mobile" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-4-480x650.jpg" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-large" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-5-1920x650.jpg" alt="">
					<img class="slider-img img-1200x650-medium" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1200x650/terpel-disenaelcambio-slider-5-1200x650.jpg" alt="">
					<img class="slider-img img-480x650-mobile" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-5-480x650.jpg" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-large" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-6-1920x650.jpg" alt="">
					<img class="slider-img img-1200x650-medium" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1200x650/terpel-disenaelcambio-slider-6-1200x650.jpg" alt="">
					<img class="slider-img img-480x650-mobile" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-6-480x650.jpg" alt="">
				</div> --}}
			</figure>
		</section>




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
					</div>
				</div>
			</div>
		</footer>



	</div>
@stop