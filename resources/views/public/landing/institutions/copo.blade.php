
@extends('layout.landing.layout')

@section('content')
	<div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">
		<header id="header-land" class="fixed header">
			<div id="nav-header" class="copo-header">
			  	<nav class="top-bar" data-topbar role="navigation">
					<div class="left wrap-inst-logo show-for-medium-up">
						<a href="" class="left inst-logo">
						  	<img class="inst-logo-img" src="http://static.tuproyecto.com/images/copo/copo-logo-header.png" alt="">
						</a>
					</div>
					<section class="top-bar-section">
					    <ul class="menu-list">
					     	<li class="menu-item active">
					     		<a class="menu-anchor" href="#">Sobre nosotros</a>
					     	</li>
					      	<li class="menu-item has-dropdown">
					        	<a class="menu-anchor" href="#">Productos</a>
					        	<ul class="dropdown">
					          		<li>
					          			<a class="dropdown-item-menu-anchor" href="#">Primer producto</a>
					          		</li>
					          		<li class="active">
					          			<a class="dropdown-item-menu-anchor" href="#">Segundo producto</a>
					          		</li>
					        	</ul>
					     	</li>
					     	<li class="menu-item">
					     		<a class="menu-anchor" href="#">Soluciones</a>
					     	</li>
					     	<li class="menu-item">
					     		<a class="menu-anchor" href="#">Casos de estudio</a>
					     	</li>
					     	<li class="menu-item">
					     		<a class="menu-anchor" href="#">Escríbenos</a>
					     	</li>
					    </ul>
					    <ul class="right list-social-header text-small-right text-mobile-center">
					      <li>
					      	<a href="#" target="_blank" class="medium icon-16 header-social-icons">
					      		<i class="mdi mdi-facebook">
					      		</i>
					      	</a>
					      </li>
					      <li>
					      	<a href="#" target="_blank" class="medium icon-16 header-social-icons">
					      		<i class="mdi mdi-twitter">
					      		</i>
					      	</a>
					      </li>
					      <li>
					      	<a href="#" target="_blank" class="medium icon-16 header-social-icons">
					      		<i class="mdi mdi-youtube-play">
					      		</i>
					      	</a>
					      </li>
					      <li>
					      	<a href="#" target="_blank" class="medium icon-16 header-social-icons">
					      		<i class="mdi mdi-instagram">
					      		</i>
					      	</a>
					      </li>
					    </ul>
					</section>
			  	</nav>
			</div>
		</header>



		<section id="copo-slider">
			<figure class="slick-slider-copo">

				<div class="wrap-img-slider">

					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-landing-banner-bg.jpg" alt="">

					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-8 columns small-centered">
								<div class="slider-content">
									<H1 class="slick-title-1">CREA</H1>
									<H5 class="slick-title-2">Logra tus objetivos en un espacio flexible, con las herramientas necesarias</H5>
								</div>

							</div>
						</div>
					</div>
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-landing-banner-bg.jpg" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-8 columns small-centered">
								<div class="slider-content">
									<H1 class="slick-title-1">COMPARTE</H1>
									<H5 class="slick-title-2">Logra tus objetivos en un espacio flexible, con las herramientas necesarias</H5>
								</div>

							</div>
						</div>
					</div>
				</div>

				<div class="wrap-img-slider">
					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-landing-banner-bg.jpg" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-8 columns small-centered">
								<div class="slider-content">
									<H1 class="slick-title-1">CREE</H1>
									<H5 class="slick-title-2">Logra tus objetivos en un espacio flexible, con las herramientas necesarias</H5>
								</div>
							</div>
						</div>
					</div>
				</div>
			</figure>
		</section>



@stop



