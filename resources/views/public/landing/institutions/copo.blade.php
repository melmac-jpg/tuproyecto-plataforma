@extends('layout.landing.layout')
@section('content')
	<div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">



		{{-- <header id="header-land" class="fixed header">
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
					          			<a class="dropdown-item-menu-anchor" href="#">SelecTrain</a>
					          		</li>
					          		<li class="active">
					          			<a class="dropdown-item-menu-anchor" href="#">Venture Manager</a>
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
		</header> --}}

		{{-- Slider --}}
		<section id="copo-slider">
			<figure class="slick-slider-copo">

				<div class="wrap-img-slider">

					<img class="slider-img" src="http://static.tuproyecto.com/images/copo/copo-landing-banner-bg.jpg" alt="">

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

		{{-- Practice areas  --}}
		<section id="copo-practice-areas" class="section-land block-vpadding-both">
			<div class="row">
		        <div class="medium-12 columns block-vpadding-both">
		            <h2 class="title-section-land text-center">Nuestras áreas de práctica</h2>
		        </div>
		    </div>

			<div class="practice-areas-rows block-vpadding-both">
			    <div class="row">
				    <div class="mobile-12 tablet-6 tablet-push-6 columns">
						<img src="http://static.tuproyecto.com/images/copo/practice-areas/copo-practice-areas-empleabilidad.png" alt="">
					</div>
					<div class="mobile-12 tablet-6 tablet-pull-6 columns small-only-text-center mobile-only-text-center">
						<div class="practice-areas-text-box">
							<h3 class="title-small practice-areas-title black-text">Empleabilidad</h3>
							<p class="text-paragraph-normal practice-areas-text">Conectamos el trabajo y el talento a través de SelecTrain una plataforma de gestión y selección de recursos humanos ideal para profesionales y empresas. <span class="">SelecTrain</span> permite que los procesos de contratación se simplifiquen, para que las empresas puedan centrarse en lo que realmente importa: su equipo de trabajo.</p>
						</div>
						<a target="_blank" href="#" class="copo-practice-areas-button button small radius btn-resetc">Ver más</a>
					</div>
				</div>
			</div>

			<div class="practice-areas-rows block-vpadding-both">
				<div class="row">
					<div class="mobile-12 tablet-6 columns">
						<img src="http://static.tuproyecto.com/images/copo/practice-areas/copo-practice-areas-emprendimiento.png" alt="">
					</div>
					<div class="mobile-12 tablet-6 columns small-only-text-center mobile-only-text-center">
						<div class="practice-areas-text-box">
							<h3 class="title-small practice-areas-title black-text">Emprendimiento</h3>
							<p class="text-paragraph-normal practice-areas-text">Las grandes ideas toman vida con nuestra plataforma enfocada 100% en gestionar y administrar iniciativas de emprendimiento empresarial evaluando la viabilidad de los proyectos postulados por la comunidad, para así mismo asignar recursos económicos para su despegue.</p>
						</div>
						<a target="_blank" href="#" class="copo-practice-areas-button button small radius btn-resetc">Ver más</a>
					</div>
				</div>
			</div>

			<div class="practice-areas-rows block-vpadding-both">
				<div class="row">
					<div class="mobile-12 tablet-6 tablet-push-6 columns">
						<img src="http://static.tuproyecto.com/images/copo/practice-areas/copo-practice-areas-formacion.png" alt="">
					</div>
					<div class="mobile-12 tablet-6 tablet-pull-6 columns small-only-text-center mobile-only-text-center">
						<div class="practice-areas-text-box">
							<h3 class="title-small practice-areas-title black-text">Formación</h3>
							<p class="text-paragraph-normal practice-areas-text">Destaca tus ventajas competitivas con nuestra comunidad de VentureManager una plataforma creada para que mentores se formen y acompañen a empresas y emprendedores en el diseño e implementación de estrategias funcionales y efectivas para su crecimiento.</p>
						</div>
						<a target="_blank" href="#" class="copo-practice-areas-button button small radius btn-resetc">Ver más</a>
					</div>
				</div>
			</div>
			<div class="practice-areas-rows block-vpadding-both">
				<div class="row">
					<div class="mobile-12 tablet-6 columns">
						<img src="http://static.tuproyecto.com/images/copo/practice-areas/copo-practice-areas-innovacion.png" alt="">
					</div>
					<div class="mobile-12 tablet-6 columns small-only-text-center mobile-only-text-center">
						<div class="practice-areas-text-box">
							<h3 class="title-small practice-areas-title black-text">Innovación</h3>
							<p class="text-paragraph-normal practice-areas-text">Reúne en una sola red las tendencias revolucionarias que cambiaran el mundo. Gestiona programas de innovación de tu compañía u organización interactuando con comunidades de aprendizaje que generen ideas novedosas a partir de la ciencia y tecnología.</p>
						</div>
						<a target="_blank" href="#" class="copo-practice-areas-button button small radius btn-resetc">Ver más</a>
					</div>
				</div>
			</div>
		</section>





	</div>
@stop



