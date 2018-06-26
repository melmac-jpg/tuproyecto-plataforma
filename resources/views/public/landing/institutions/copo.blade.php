@extends('layout.landing.layout')
@section('content')


<div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">
		<header id="header-land" class="fixed header">
			<div class="contain-top-bar sticky-top-menu">
				<nav class="top-bar" data-topbar role="navigation">
				  	<ul class="title-area">
				    	<li class="name">
				    		<h1 class="hide-for-medium-up">
				    			<a class="copo-inst-logo" href="#">
				      				<img class="inst-logo-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-logo-header.png" alt="">
				      			</a>
				    		</h1>
				    	</li>
				    	<li class="toggle-topbar menu-icon"><a href="#"><span></span></a></li>
				  	</ul>
				 	<section class="left top-bar-section">
				    	<ul class="inline-list-grid no-spacing clearfix">
				    		<li class="show-for-medium-up">
					    		<div>
					      			<a class="copo-inst-logo" href="#">
					      				<img class="inst-logo-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-logo-header.png" alt="">
					      			</a>
					    		</div>
				    		</li>
				    		<li class="copo-menu">
				    			<ul class="copo-menu-list inline-list-grid no-spacing clearfix">
							      	<li class="item-list active">
							      		<a href="#">Sobre nosotros</a>
							      	</li>
							      	<li class="has-dropdown item-list">
							        	<a href="#">Productos</a>
							        	<ul class="dropdown copo-menu-dropdown">
								          	{{-- <li>
								          		<a href="#">SelecTrain</a>
								          	</li>
								          	<li>
								          		<a href="#">VentureManager</a>
								          	</li> --}}
								          	<li>
								          		<a href="#">Emprendimiento</a>
								          	</li>
								          	{{-- <li>
								          		<a href="#">Innovación</a>
								          	</li>
								          	<li>
								          		<a href="#">Intranet</a>
								          	</li> --}}
							        	</ul>
							      	</li>
							      	<li class="item-list">
							      		<a href="#">Soluciones</a>
							      	</li>
							      	<li class="item-list">
							      		<a href="#">Casos de estudio</a>
							      	</li>
							      	<li class="item-list">
							      		<a href="#">Escríbenos</a>
							      	</li>
						    	</ul>
				    		</li>
							<li class="header-social">
								<ul class="header-social-list right">
				    				<li class="item-social">
						          		<a class="item-social-anchor" href="#">
						          			<span class="item-social-circle icon-circle small icon-16">
						          				<i class="mdi mdi-facebook"></i>
						          			</span>
						          		</a>
						          	</li>
						          	<li class="item-social">
						          		<a class="item-social-anchor" href="#">
						          			<span class="item-social-circle icon-circle small icon-16">
						          				<i class="mdi mdi-twitter"></i>
						          			</span>
						          		</a>
						          	</li>
						          	<li class="item-social">
						          		<a class="item-social-anchor" href="#">
						          			<span class="item-social-circle icon-circle small icon-16">
						          				<i class="mdi mdi-youtube"></i>
						          			</span>
						          		</a>
						          	</li>
						          	<li class="item-social">
						          		<a class="item-social-anchor" href="#">
						          			<span class="item-social-circle icon-circle small icon-16">
						          				<i class="mdi mdi-instagram"></i>
						          			</span>
						          		</a>
						          	</li>
								</ul>
							</li>
				      		<li class="header-social-dropdown has-dropdown right">
				      			<a class="header-social-share-icon"><i class="mdi mdi-share-variant"></i></a>
				      			<ul class="dropdown header-social-dropdown-list">
						          	<li class="item-social">
						          		<a class="item-social-anchor" href="#">
						          			<span class="item-social-circle icon-circle small icon-18">
						          				<i class="mdi mdi-facebook"></i>
						          			</span>
						          		</a>
						          	</li>
						          	<li class="item-social">
						          		<a class="item-social-anchor" href="#">
						          			<span class="item-social-circle icon-circle small icon-18">
						          				<i class="mdi mdi-twitter"></i>
						          			</span>
						          		</a>
						          	</li>
						          	<li class="item-social">
						          		<a class="item-social-anchor" href="#">
						          			<span class="item-social-circle icon-circle small icon-18">
						          				<i class="mdi mdi-youtube-play"></i>
						          			</span>
						          		</a>
						          	</li>
						          	<li class="item-social">
						          		<a class="item-social-anchor" href="#">
						          			<span class="item-social-circle icon-circle small icon-18">
						          				<i class="mdi mdi-instagram"></i>
						          			</span>
						          		</a>
						          	</li>
					        	</ul>
				      		</li>
				    	</ul>
				  	</section>
				</nav>
			</div>
		</header>
		{{-- header ends here --}}
		{{-- Slider --}}
		<section id="copo-slider">
			<figure class="slick-slider-copo">
				<div class="wrap-img-slider">
					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-landing-banner.jpg" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-8 columns small-centered">
								<div class="slider-content">
									<H1 class="slick-title-1">CREA</H1>
									<H5 class="slick-title-2 paragraph-hpadding-both">Logra tus objetivos en un espacio flexible, con las herramientas necesarias</H5>
								</div>

							</div>
						</div>
					</div>
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-landing-banner.jpg" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-8 columns small-centered">
								<div class="slider-content">
									<H1 class="slick-title-1">COMPARTE</H1>
									<H5 class="slick-title-2 paragraph-hpadding-both">Logra tus objetivos en un espacio flexible, con las herramientas necesarias</H5>
								</div>

							</div>
						</div>
					</div>
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-landing-banner.jpg" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-8 columns small-centered">
								<div class="slider-content">
									<H1 class="slick-title-1">CREE</H1>
									<H5 class="slick-title-2 paragraph-hpadding-both">Logra tus objetivos en un espacio flexible, con las herramientas necesarias</H5>
								</div>
							</div>
						</div>
					</div>
				</div>
			</figure>
		</section>
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">
			{{-- practice areas --}}
			<section id="copo-practice-areas" class="section-land">
				<div class="row">
			        <div class="medium-12 columns">
						<div class="block-vpadding-top">
				            <h2 class="title-section-land text-center black-text" data-magellan-destination="copo-practice-areas">Nuestras áreas de práctica</h2>
				            <a name="copo-practice-areas"></a>
						</div>
			        </div>
			    </div>
				<div class="practice-areas-rows">
				    <div class="row">
					    <div class="mobile-12 tablet-6 tablet-push-6 columns">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/practice-areas/copo-practice-areas-empleabilidad.png" alt="">
						</div>
						<div class="mobile-12 tablet-6 tablet-pull-6 columns small-only-text-center mobile-only-text-center">
							<div class="practice-areas-text-box">
								<h3 class="title-small practice-areas-title black-text">Empleabilidad</h3>
								<p class="text-paragraph-normal practice-areas-text">Conectamos el trabajo y el talento a través de <span class="selectrain">SelecTrain</span> una plataforma de gestión y selección de recursos humanos ideal para profesionales y empresas. <span class="selectrain">SelecTrain</span> permite que los procesos de contratación se simplifiquen, para que las empresas puedan centrarse en lo que realmente importa: su equipo de trabajo.</p>
							</div>
							<a target="_blank" href="#" class="copo-practice-areas-button button small radius btn-resetc">Ver más</a>
						</div>
					</div>
				</div>
				<div class="practice-areas-rows">
					<div class="row">
						<div class="mobile-12 tablet-6 columns">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/practice-areas/copo-practice-areas-emprendimiento.png" alt="">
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
				<div class="practice-areas-rows">
					<div class="row">
						<div class="mobile-12 tablet-6 tablet-push-6 columns">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/practice-areas/copo-practice-areas-formacion.png" alt="">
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
				<div class="practice-areas-rows">
					<div class="row">
						<div class="mobile-12 tablet-6 columns">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/practice-areas/copo-practice-areas-innovacion.png" alt="">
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
			{{-- copo services --}}
			<section id="copo-services" class="section-land">
				<div class="row">
			        <div class="medium-12 columns">
			            <h2 class="title-section-land text-center black-text block-vpadding-top" data-magellan-destination="copo-services">Por qué adquirir nuestros servicios</h2>
						<a name="copo-services"></a>
			        </div>
			    </div>
				<div class="block-vpadding-bottom">
				    <div class="row">
				    	<div class="medium-12 columns">
					    	<ul class="mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-3">
					    		<li class="services-box text-center">
					    			<img class="services-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/services/copo-services-wheel.png" alt="">
					    			<div class="services-inner-box">
						    			<h6 class="services-title">Actualizaciones y mejoras constantes</h6>
						    			<p class="services-text">Estamos en constante evolución, desarrollamos nuevas funcionalidades y actualizaciones, con las últimas tendencias y estándares de experiencia de usuario.</p>
						    		</div>
					    		</li>
					    		<li class="services-box text-center">
					    			<img class="services-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/services/copo-services-tools.png" alt="">
					    			<div class="services-inner-box">
						    			<h6 class="services-title">Soporte técnico</h6>
						    			<p class="services-text">Nuestros desarrollos cuentan con un botón de ayuda donde los usuarios de tu comunidad recibiran respuesta ágil y oportuna a cada inquietud que se presente.</p>
						    		</div>
					    		</li>
					    		<li class="services-box text-center">
					    			<img class="services-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/services/copo-services-money.png" alt="">
					    			<div class="services-inner-box">
						    			<h6 class="services-title">Menor inversión</h6>
						    			<p class="services-text">Obtener un software como servicio te permite reducir  costos de licencia de hardware y software, mantenimiento y soporte.</p>
						    		</div>
					    		</li>
					    		<li class="services-box text-center">
					    			<img class="services-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/services/copo-services-people.png" alt="">
					    			<div class="services-inner-box">
						    			<h6 class="services-title">Desarrollos adaptables</h6>
						    			<p class="services-text">Operamos en un contexto Cloud que se puede escalar e integrar con otras soluciones de Software as a Service.</p>
						    		</div>
					    		</li>
					    		<li class="services-box text-center">
					    			<img class="services-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/services/copo-services-eye.png" alt="">
					    			<div class="services-inner-box">
						    			<h6 class="services-title">Uso intuitivo</h6>
						    			<p class="services-text">Diseñamos y desarrollamos espacios digitales basados en la funcionalidad que facilita el uso y manejo de todo tipo de usuario.</p>
						    		</div>
					    		</li>

					    		<li class="services-box text-center">
					    			<img class="services-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/services/copo-services-time.png" alt="">
					    			<div class="services-inner-box">
						    			<h6 class="services-title">Reducción de tiempos</h6>
						    			<p class="services-text">Nuestras plataformas se encuentra configuradas y almacenadas en servidores externos por lo cual te ahorrará tiempo en la fase de instalación y configuración del software.</p>
						    		</div>
					    		</li>
					    	</ul>
				    	</div>
				    </div>
				</div>
			</section>
			{{-- copo testimonial --}}
			<section id="copo-testimonial" class="section-land" data-stellar-background-ratio="0.5">
				<div class="row">
			        <div class="medium-12 columns">
			            <h2 class="title-section-land text-center block-vpadding-bottom white-text block-vpadding-top">Qué dicen nuestros clientes</h2>
			        </div>
			    </div>
			    <div class="row collapse">
					<div class="small-12 columns">
						<div class="content-data-list">
							<div class="tabs-content slick-carousel-content-testimonial-copo copo-testimonial-content">
							  	<div id="person-1" class="content active text-center">
							  		<div class="small-8 small-centered columns">
								    	<p class="copo-testimonial-text white-text">"Lorem ipsum dolor sit amet, consectetur adipiscing elit".</p>
								    </div>
							 	</div>
							  	<div id="person-2" class="content text-center">
							  		<div class="small-8 small-centered columns">
								    	<p class="copo-testimonial-text white-text">"Fusce tincidunt eu magna et mattis. Phasellus eu dolor sed nisi ullamcorper volutpat vel sodales dui. Maecenas at mi felis".</p>
								    </div>
							  	</div>
							  	<div id="person-3" class="content text-center">
							  		<div class="small-8 small-centered columns">
								    	<p class="copo-testimonial-text white-text">"Curabitur tincidunt, elit blandit commodo commodo, lacus sapien sagittis eros, eu fringilla ligula odio id sapien. Aliquam erat volutpat. Integer consectetur auctor turpis, a faucibus urna euismod convallis. Class aptent taciti sociosqu ad litora torquent per conubia nostra".</p>
								    </div>
							  	</div>
							  	<div id="person-4" class="content text-center">
							  		<div class="small-8 small-centered columns">
								    	<p class="copo-testimonial-text white-text">"Praesent mi diam, lacinia sit amet risus ut, ultricies dapibus diam"</p>
								    </div>
							  	</div>
							  	<div id="person-5" class="content text-center">
							  		<div class="small-8 small-centered columns">
								    	<p class="copo-testimonial-text white-text">"Sed fermentum tempor cursus. Praesent ornare fermentum eros. Maecenas viverra lacus ac quam eleifend euismod. Maecenas ac viverra lacus. Etiam mi eros, rutrum ac dui vitae, tincidunt mollis nisi."</p>
								    </div>
							  	</div>
							</div>
							<ul class="tabs slick-carousel-testimonial-copo slick-browse" data-tab>
								<li class="tab-title copo-testimonial-person-item active">
									<a class="testimonial-person-anchor" href="#person-1" aria-controls="person-1">
										<div class="text-center copo-testimonial-boxes">

											<img class="testimonial-person-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/testimonial/testimonial-person-img.png" alt="">

											<div class="copo-testimonial-person-text-box">
												<h5 class="testimonial-person-name white-text">Persona 1</h5>
												<span class="testimonial-person-position">Cargo</span>
												<span class="testimonial-person-company">Empresa</span>
											</div>

										</div>
									</a>
								</li>
								<li class="tab-title copo-testimonial-person-item">
									<a class="testimonial-person-anchor" href="#person-2" aria-controls="person-2">
										<div class="text-center copo-testimonial-boxes">
											<img class="testimonial-person-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/testimonial/testimonial-person-img.png" alt="">
											<div class="copo-testimonial-person-text-box">
												<h5 class="testimonial-person-name white-text">Persona 2</h5>
												<span class="testimonial-person-position">Cargo</span>
												<span class="testimonial-person-company">Empresa</span>
											</div>
										</div>
									</a>
								</li>
								<li class="tab-title copo-testimonial-person-item">
									<a class="testimonial-person-anchor" href="#person-3" aria-controls="person-3">
										<div class="text-center copo-testimonial-boxes">
											<img class="testimonial-person-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/testimonial/testimonial-person-img.png" alt="">
											<div class="copo-testimonial-person-text-box">
												<h5 class="testimonial-person-name white-text">Persona 3</h5>
												<span class="testimonial-person-position">Cargo</span>
												<span class="testimonial-person-company">Empresa</span>
											</div>
										</div>
									</a>
								</li>
								<li class="tab-title copo-testimonial-person-item">
									<a class="testimonial-person-anchor" href="#person-4" aria-controls="person-4">
										<div class="text-center copo-testimonial-boxes">
											<img class="testimonial-person-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/testimonial/testimonial-person-img.png" alt="">
											<div class="copo-testimonial-person-text-box">
												<h5 class="testimonial-person-name white-text">Persona 4</h5>
												<span class="testimonial-person-position">Cargo</span>
												<span class="testimonial-person-company">Empresa</span>
											</div>
										</div>
									</a>
								</li>
								<li class="tab-title copo-testimonial-person-item">
									<a class="testimonial-person-anchor" href="#person-5" aria-controls="person-5">
										<div class="text-center copo-testimonial-boxes">
											<img class="testimonial-person-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/testimonial/testimonial-person-img.png" alt="">

											<div class="copo-testimonial-person-text-box">
												<h5 class="testimonial-person-name white-text">Persona 5</h5>
												<span class="testimonial-person-position">Cargo</span>
												<span class="testimonial-person-company">Empresa</span>
											</div>
										</div>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</section>
			{{-- study cases --}}
			<section id="copo-study-cases" class="section-land">
				<div class="row">
			        <div class="medium-12 columns">
			            <h2 class="title-section-land text-center black-text block-vpadding-both">Nuestros casos de estudio</h2>
			            <p class="copo-study-cases-subtitle text-center text-paragraph-large">Donec tempus purus quis lectus sollicitudin, quis tincidunt augue pharetra. Suspendisse rhoncus nulla et lorem egestas pellentesque.</p>
			        </div>
			    </div>
			    <div class="block-vpadding-bottom">
				    <div class="row">
				    	<div class="small-12 medium-4 columns">

			    			<div class="study-cases-box">
			    				<a class="study-cases-anchor" href="">

				    				<img class="study-cases-mediumup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/study-cases-reb.jpg" alt="">

				    				<img class="study-cases-mobileup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/980x194/study-cases-redbavaria-980x194.jpg" alt="">
				    				<div class="inner-content-box">
				    					<div class="inner-text-box">
											<h5 class="title-small study-cases-company white-text">Bavaria</h5>
											<span class="study-cases-company-program white-text">Destapa Futuro</span>
										</div>
				    				</div>
				    			</a>
				    		</div>
				    	</div>
				    	<div class="small-12 medium-4 columns">

			    			<div class="study-cases-box">

			    				<a class="study-cases-anchor" href="">

				    				<img class="study-cases-mediumup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/study-cases-terpel.jpg" alt="">
				    				<img class="study-cases-mobileup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/980x194/study-cases-terpel-980x194.jpg" alt="">
				    				<div class="inner-content-box">
				    					<div class="inner-text-box">
											<h5 class="title-small study-cases-company white-text">Terpel</h5>
											<span class="study-cases-company-program white-text">Diseña el cambio</span>
										</div>
				    				</div>
				    			</a>
				    		</div>

			    			<div class="study-cases-box">

			    				<a class="study-cases-anchor" href="">

				    				<img class="study-cases-mediumup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/study-cases-innpulsa.jpg" alt="">
				    				<img class="study-cases-mobileup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/980x194/study-cases-innpulsa-980x194.jpg" alt="">
				    				<div class="inner-content-box">
				    					<div class="inner-text-box">
											<h5 class="title-small study-cases-company white-text">INNpulsa Colombia</h5>
											<span class="study-cases-company-program white-text">Programa Aldea</span>
										</div>
				    				</div>
				    			</a>
				    		</div>
				    	</div>
				    	<div class="small-12 medium-4 columns">

			    			<div class="study-cases-box">

			    				<a class="study-cases-anchor" href="">

				    				<img class="study-cases-mediumup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/study-cases-lafayette.jpg" alt="">
				    				<img class="study-cases-mobileup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/980x194/study-cases-lafayette-980x194.jpg" alt="">
				    				<div class="inner-content-box">
				    					<div class="inner-text-box">
											<h5 class="title-small study-cases-company white-text">Lafayette</h5>
											<span class="study-cases-company-program white-text">Hilando Empresa</span>
										</div>
				    				</div>
				    			</a>
				    		</div>

			    			<div class="study-cases-box">

			    				<a class="study-cases-anchor" href="">

				    				<img class="study-cases-mediumup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/study-cases-ecopetrol.jpg" alt="">
				    				<img class="study-cases-mobileup-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/study-cases/980x194/study-cases-ecopetrol-980x194.jpg" alt="">
				    				<div class="inner-content-box">
				    					<div class="inner-text-box">
											<h5 class="title-small study-cases-company white-text">Ecopetrol</h5>
											<span class="study-cases-company-program white-text">Premio a la Innovación</span>
										</div>
				    				</div>
				    			</a>
				    		</div>
				    	</div>
				    </div>
				</div>
			</section>
			{{-- copo partners --}}
			@if(isset($partners) && count($partners) > 0)
				<section id="partners-land" class="section-land partners-logos copo-partners">
					<div class="block-vpadding-bottom">
						<div class="row">
							<div class="small-12 columns">
								<h2 class="title-section-land text-center block-vpadding-bottom block-vpadding-top">Empresas que han confiado en nosotros</h2>
							</div>
						</div>
						<div class="row">
							<div class="small-12 columns">
								<ul class="list-partners">
									@if(isset($partners))
										@foreach ($partners as $partner)
											<li>
												@if($partner->url_aliado)
													<a href="{{{ $partner->url_aliado }}}" title="{{{ $partner->nombre_aliado }}}" target="_blank">
														{!! HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado) !!}
													</a>
												@else
													{!! HTML::image(($partner->logo_aliado ? $partner->logo_aliado : Config::get('tuproyecto.logo')), $partner->nombre_aliado) !!}
												@endif
											</li>
										@endforeach
									@endif
								</ul>
							</div>
						</div>
					</div>
				</section>
			@endif
			{{-- contacto --}}
			<section id="copo-contact">
				<div class="row collapse full-width col-equal-height">
					<div class="small-12 tablet-4 columns">
						<div class="contact-box">
							<div class="contact-box-content">
								<h4 class="copo-contact-title white-text">Contáctanos</h4>
								<p class="copo-contact-subtext white-text">Calle 19 # 3 -10</p>
								<p class="copo-contact-subtext white-text">Edificio Barichara Of. 1701 - Bogotá</p>
								<p class="copo-contact-subtext white-text">+57 (1) 3002430 - Cel. 316 834 25 48</p>
								<p class="copo-contact-subtext white-text">innovacion@tuproyecto.com</p>
							</div>
						</div>
					</div>
					<div class="small-12 tablet-8 columns">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d826.9271535276769!2d-74.06813512225979!3d4.603419250618028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f99a309d94e65%3A0xea7cc3b111b48df4!2sTorre+Barichara+A!5e0!3m2!1ses!2sco!4v1512157837285" width="100%" height="100%" frameborder="0" style="border:0" allowfullscreen></iframe>
					</div>
				</div>
			</section>
		</div>
		{{-- Footer --}}
		<footer class="footer" id="copo-footer-land">
			<div class="copyright-social-footer">
				<div class="row valign-middle">
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-left">
						<span class="inst-copyright">Todo el contenido © COPO Software 2017</span>
					</div>
					<div class="mobile-12 tablet-4 columns text-center">
						<a href="#">
		      				<img id="logo-bottom-inst" class="inst-logo-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/copo-logo-header.png" alt="">
		      			</a>
					</div>
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-right">
						<ul class="list-social-footer text-small-right text-mobile-center">
							<li>
								<a href="" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-facebook"></i>
								</a>
							</li>
							<li>
								<a href="" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-twitter"></i>
								</a>
							</li>
							<li>
								<a href="" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-youtube"></i>
								</a>
							</li>
							<li>
								<a href="" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-instagram"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</footer>
	</div>

{{-- <div id="wrapper-land" class="login-alert-display wrapper-{{ $institution->slug_institucion }}">

	<header id="copo-emprendimiento-header-land" class="fixed header">
		<div class="contain-top-bar sticky-top-menu">
			<nav class="top-bar" data-topbar role="navigation">
			  	<ul class="title-area">
			    	<li class="name">
			    		<h1 class="hide-for-medium-up">
			    			<a class="copo-inst-logo" href="#">
			      				<img class="inst-logo-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/emprendimientos/copo-emprendimientos-logo.png" alt="">
			      			</a>
			    		</h1>
			    	</li>
			    	<li class="toggle-topbar menu-icon"><a href="#"><span></span></a></li>
			  	</ul>
			 	<section class="left top-bar-section">
			    	<ul class="inline-list-grid no-spacing clearfix">
			    		<li class="show-for-medium-up">
				    		<div>
				      			<a class="copo-inst-logo" href="#">
				      				<img class="inst-logo-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/emprendimientos/copo-emprendimientos-logo.png" alt="">
				      			</a>
				    		</div>
			    		</li>
			    		<li class="copo-menu">
			    			<ul class="copo-menu-list inline-list-grid no-spacing clearfix">
						      	<li class="item-list active">
						      		<a href="#">Sobre nosotros</a>
						      	</li>
						      	<li class="item-list">
						      		<a href="#">Emprendimientos</a>
						      	</li>
						      	<li class="item-list">
						      		<a href="#">Soluciones</a>
						      	</li>
						      	<li class="item-list">
						      		<a href="#">Servicios</a>
						      	</li>
						      	<li class="item-list">
						      		<a href="#">Escríbenos</a>
						      	</li>
					    	</ul>
			    		</li>
			    	</ul>
			  	</section>
			</nav>
		</div>
	</header>


	banner
	<section id="copo-emprendimiento-banner">
		<figure class="content-image-banner">

			<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/copo/emprendimientos/copo-emprendimiento-banner-img.jpg" alt="">

			<div class="banner-content-main">
				<div class="row collapse align-middle">
					<div class="mobile-12 small-6 large-7 columns end">
						<div class="banner-content">
							<h2 class="banner-title-1">¡Adiós a la gestión desarticulada</h2>
							<p class="banner-title-2">Copo software es una plataforma diseñada para impulsar, acompañar y fortalecer las iniciativas de emprendimiento, innovación y desarrollo empresarial de tu compañía.</p>

							<div class="flex-video widescreen copo-emprendimiento-about-video radius ">
								<iframe width="560" height="315" src="https://www.youtube.com/embed/o6UfXHMDEns" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
							</div>
						</div>
					</div>
				</div>
			</div>

		</figure>
	</section>
</div> --}}

@stop
