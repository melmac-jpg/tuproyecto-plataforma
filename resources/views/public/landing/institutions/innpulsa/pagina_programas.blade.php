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

			{{-- miga de pan  --}}

			<div class="full-width" id="banner-impact-page">
				<div class="xlage-8 medium-10 small-12 xlarge-offset-2 medium-offset-1 small-offset-0 columns container-breadcum">
					<h3 class="title-breadcum-impact-page">
						Convocatorias
					</h3>
					<small class="paragraph-breadcum-impact-page">
						Inicio / Convocatorias
					</small>
				</div>
			</div>


			{{-- tabs con imagenes --}}
			<div class="rows" id="container-tabs">
				<ul class="tabs" data-tab>
					<li class="small-3 tablet-6 medium-3 columns tab-title active" role="presentation" id="tb1">
						<div id="contain-reverse1">
							<div class="container-items tablet-10 medium-12 center-block">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-aldea%402x.png" alt="">
							</div>
							<p class="text-center">
								Acompañamiento a la medida para superar las barreras que frenan tu crecimiento.
							</p>
						</div>
						<a class="text-center center-block button-know-more" href="#panel2-1" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-4">Conoce más</a>
					</li>
					<li class="small-3 tablet-6 medium-3 columns tab-title" role="presentation"  id="tb2">
						<div id="contain-reverse2">
							<div class="container-items2 tablet-10 medium-12 center-block">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-acelera%402x.png" alt="">
							</div>
							<p class="text-center">
								Habilidades gerenciales, blandas y liderazgo para acelerar tu crecimiento.
							</p>
						</div>
						<a class="text-center center-block button-know-more" href="#panel2-2" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-4">Conoce más</a>
					</li>
					<li class="small-3 tablet-6 medium-3 columns tab-title" role="presentation"  id="tb3">
						<div id="contain-reverse3">
							<div class="container-items2 tablet-10 medium-12 center-block">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-empodera%402x.png" alt="">
							</div>
							<p class="text-center">
								Herramientas clave para potenciar tu modelo de negocio y desarrollar un plan de crecimiento ganador.
							</p>
						</div>
						<a class="text-center center-block button-know-more" href="#panel2-3" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-4">Conoce más</a>
					</li>
					<li class="small-3 tablet-6 medium-3 columns tab-title" role="presentation"  id="tb4">
						<div id="contain-reverse4">
							<div class="container-items2 tablet-10 medium-12 center-block">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-atipicos%402x.png" alt="">
							</div>
							<p class="text-center">
								Conexiones de valor para crecer de manera extraordinaria.
							</p>
						</div>
						<a class="text-center center-block button-know-more" href="#panel2-4" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-4">Conoce más</a>
					</li>
				</ul>
			</div>


			{{-- contenido de tabs --}}

			<div class="tabs-content" id="container-info-tabs">

				{{-- contenedor Emprendimientos de alto impacto --}}

				<section role="tabpanel" aria-hidden="false" class="content no-padding" id="panel2-1">
					<div class="rows">
						<div class="container-youtube hide-for-mobile-only">
							<iframe class="full-width" height="450" src="https://www.youtube.com/embed/UBwy4PlaQRw"  allowfullscreen></iframe>
						</div>
						<h2 id="text-how-do" class="text-center">¿Cómo lo hacemos?</h2><br><br>
						<div id="contain-img1">
							{{-- Contenedor de imagen 1  ---}}
							<div id="container-img1-page2" class="small-7 columns">

							</div>
							{{-- Contenedor de la informacion 1  ---}}
							<div class="small-5 columns container-img-info-page2">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-aldea-blanco%402x.png" class="center-block" alt="">
								<h2 class="white-text text-info-page2">
									ALDEA busca el crecimiento de emprendedores para que se conviertan en los grandes empresarios de Colombia por medio de  tres etapas en las que pueden superar los obstáculos que les impiden crecer.
								</h2>
							</div>
						</div>

						{{-- Quienes pueden participar --}}

						<div class="container-infoextra-page2 row full-width col-equal-height">
							<div class="small-6 columns">
								<div class="row">
									<div class="small-10 small-offset-2 columns">
										<h2 class="text-center title-infofull1-page2">
											Quienes pueden participar
										</h2>
									</div>
									<div class="small-1 small-offset-2 columns">
										<i class="mdi mdi-plus mdi-36px plus-fav"></i>
									</div>
									<div class="small-9 columns">
										<p class="text-infofull1-page2">
											✔ Emprendimientos con un modelo de negocio innovador y con alto potencial de crecimiento. <br><br>   ✔ Equipo emprendedor con mínimo dos personas (preferiblemente heterogéneo).  <br><br> ✔ Emprendimientos con potencial de escala. Es decir, que proyectan vender en mercados nacionales e internacionales.  <br><br> ✔ Emprendimientos que tengan menos de 7 años de operación comercial. <br><br>  ✔ Emprendimientos con ventas iguales o superiores a COP 100 millones durante el año de la postulación o acumulados en el último año de cierre financiero.ales o superiores a COP 100 millones durante el año de la postulación o acumulados en el último año de cierre financiero.
										<br><br>
										</p>
									</div>
								</div>
							</div>
							<div class="small-6 columns container-img-people">
								<div class="img-people hide-for-mobile-only">

								</div>
							</div>
						</div>

						{{-- Beneficios del programa --}}

						<div class="container2-infoextra-page2 row full-width col-equal-height">
							<div class="small-6 columns">
								<div class="img-benefits">
									<h2 id="benefits-programs-title" class="text-right">Beneficios <br> del programa</h2>
								</div>
							</div>
							<div class="small-6 columns">

								<div class="row spacing-top-benefits">
									<div class="small-1 columns">
										<i class="mdi mdi-plus mdi-36px"></i>
									</div>
									<div class="small-11 columns">
										<p class="text-infofull1-page2">
											<strong>✔ Recibir Feedback:</strong> De expertos en el marco del segundo reto del programa. <br><br> <strong>✔ Identificar Obstáculos:</strong> Que impiden el crecimiento.
											<br><br> <strong>✔ Recibir llaves de acceso:</strong> (voucher) por COP 20, 40 o 60 millones para redimir en asesorías especializadas de nuestro Marketplace.
											<br><br> <strong>✔ Recibir Asesoría Especializada:</strong> y a la medida de las necesidades o brechas encontradas.
											<br><br> <strong>✔ Ser parte de la comunidad:</strong> de emprendedores de alto impacto del país. <br><br> <strong>✔ Seleccionar el Asesor:</strong> Según el tipo de servicio habilitado.
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>

				{{-- contenedor Acelera Region --}}

				<section role="tabpanel" aria-hidden="false" class="content no-padding" id="panel2-2">
					<div class="rows">
						<div class="container-youtube hide-for-mobile-only">
							<iframe class="full-width" height="450" src="https://www.youtube.com/embed/UBwy4PlaQRw"  allowfullscreen></iframe>
						</div>
						<h2 id="text-how-do" class="text-center">¿Cómo lo hacemos?</h2><br><br>
						<div id="contain-img2">
							{{-- Contenedor de imagen 1  ---}}
							<div id="container-img2-page2" class="small-7 columns">

							</div>
							{{-- Contenedor de la informacion 1  ---}}
							<div class="small-5 columns container-img-info-page2">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/acelera.png" class="center-block" alt="">
								<h2 class="white-text text-info-page2">
									Es el programa que busca acelerar el crecimiento de emprendimientos
									innovadores en etapa temprana en las regiones de Colombia. Se enfoca en emprendimientos con potencial de crecimiento rápido, rentable y sostenido.
								</h2>
							</div>
						</div>

						{{-- Quienes pueden participar --}}

						<div class="container-infoextra-page2 row full-width col-equal-height">
							<div class="small-6 columns">
								<div class="row">
									<div class="small-10 small-offset-2 columns">
										<h2 class="text-center title-infofull1-page2">
											Quienes pueden participar
										</h2>
									</div>
									<div class="small-1 small-offset-2 columns">
										<i class="mdi mdi-plus mdi-36px plus-fav"></i>
									</div>
									<div class="small-9 columns">
										<p class="text-infofull1-page2">
											✔ Persona natural o jurídica <br><br>
											✔ Emprendimientos con un máximo de 5 años de operación<br><br>
											✔ Ventas de $5M hasta $400M anuales <br><br>
											✔ Deben estar ubicados en una de las regiones definidas Quindío, Santander, Bolívar, Tolima, Caldas, Huila, San Andrés-Providencia y Santa Catalina y Valle del Cauca
										</p>
									</div>
								</div>
							</div>
							<div class="small-6 columns container-img-people">
								<div class="img-people hide-for-mobile-only">

								</div>
							</div>
						</div>

						{{-- Beneficios del programa --}}

						<div class="container2-infoextra-page2 row full-width col-equal-height">
							<div class="small-6 columns">
								<div class="img-benefits">
									<h2 id="benefits-programs-title" class="text-right">Beneficios <br> del programa</h2>
								</div>
							</div>
							<div class="small-6 columns">
								<div class="row spacing-top-benefits">
									<div class="small-1 columns">
										<i class="mdi mdi-plus mdi-36px"></i>
									</div>
									<div class="small-11 columns">
										<p class="text-infofull2-page2">
											✔ Alistamiento financiero
											<br><br> ✔ Asesoría estratégica en Modelo de negocio
											<br><br> ✔ Entrenamiento comercial – Marketing digital
											<br><br> ✔ Bootcamps de Prototipado y validación de productos y servicios
											<br><br> ✔ Entrenamiento: Valientes Liderazgo extremo
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>

				{{-- contenedor Empodera --}}

				<section role="tabpanel" aria-hidden="false" class="content no-padding" id="panel2-3">
					<div class="rows">

						{{-- Video en youtube --}}


						<div class="container-youtube hide-for-mobile-only">
							<iframe class="full-width" height="450" src="https://www.youtube.com/embed/UBwy4PlaQRw"  allowfullscreen></iframe>
						</div>
						<h2 id="text-how-do" class="text-center">¿Cómo lo hacemos?</h2><br><br>
						<div id="contain-img3">
							{{-- Contenedor de imagen 1  ---}}
							<div id="container-img3-page2" class="small-7 columns">

							</div>
							{{-- Contenedor de la informacion 1  ---}}
							<div class="small-5 columns container-img-info-page2">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/Empodera.png" class="center-block" alt="">
								<h2 class="white-text text-info-page2">
									Potenciamos emprendimientos innovadores, con equipos heterogéneos , a través de contenidos en liderazgo, finanzas, estrategia comercial y negociación, que permitirán elevar el potencial directivo de las mujeres en las empresas.
								</h2>
							</div>
						</div>

						{{-- Quienes pueden participar --}}


						<div class="container-infoextra-page2 row full-width col-equal-height">
							<div class="small-6 columns">
								<div class="row">
									<div class="small-10 small-offset-2 columns">
										<h2 class="text-center title-infofull1-page2">
											Quienes pueden participar
										</h2>
									</div>
									<div class="small-1 small-offset-2 columns">
										<i class="mdi mdi-plus mdi-36px plus-fav"></i>
									</div>
									<div class="small-9 columns">
										<p class="text-infofull1-page2">
											-Emprendimientos con un modelo de negocio innovador y con alto potencial de crecimiento.
											<br><br>
											-Equipo emprendedor con mínimo dos personas (preferiblemente heterogéneo).
											<br><br>
											-Emprendimientos con potencial de escala. Es decir, que proyectan vender en mercados nacionales e internacionales.
											<br><br>
											-Emprendimientos que tengan menos de 7 años de operación comercial.
											<br><br>
											-Emprendimientos con ventas iguales o superiores a COP 100 millones durante el año de la postulación o acumulados en el último año de cierre financiero.
											<br><br>
										</p>
									</div>
								</div>
							</div>
							<div class="small-6 columns container-img-people">
								<div class="img-people hide-for-mobile-only">

								</div>
							</div>
						</div>


						{{-- Beneficios del programa --}}


						<div class="container2-infoextra-page2 row full-width col-equal-height">
							<div class="small-6 columns">
								<div class="img-benefits">
									<h2 id="benefits-programs-title" class="text-right">Beneficios <br> del programa</h2>
								</div>
							</div>
							<div class="small-6 columns">
								<div class="row spacing-top-benefits">
									<div class="small-1 columns">
										<i class="mdi mdi-plus mdi-36px"></i>
									</div>
									<div class="small-11 columns">
										<p class="text-infofull1-page2">
											-Emprendimientos con un modelo de negocio innovador y con alto potencial de crecimiento.
											<br><br>
											-Equipo emprendedor con mínimo dos personas (preferiblemente heterogéneo).
											<br><br>
											-Emprendimientos con potencial de escala. Es decir, que proyectan vender en mercados nacionales e internacionales.
											<br><br>
											-Emprendimientos que tengan menos de 7 años de operación comercial.
											<br><br>
											-Emprendimientos con ventas iguales o superiores a COP 100 millones durante el año de la postulación o acumulados en el último año de cierre financiero.
											<br><br>
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>

				{{-- contenedor Atipicos --}}

				<section role="tabpanel" aria-hidden="false" class="content no-padding" id="panel2-4">
					<div class="rows">


						<div class="container-youtube hide-for-mobile-only">
							<iframe class="full-width" height="450" src="https://www.youtube.com/embed/UBwy4PlaQRw"  allowfullscreen></iframe>
						</div>
						<h2 id="text-how-do" class="text-center">¿Cómo lo hacemos?</h2><br><br>
						<div id="contain-img4">
							{{-- Contenedor de imagen 1  ---}}
							<div id="container-img4-page2" class="small-7 columns">

							</div>
							{{-- Contenedor de la informacion 1  ---}}
							<div class="small-5 columns container-img-info-page2">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/ati%CC%81picos.png" class="center-block" alt="">
								<h2 class="white-text text-info-page2">
									Comunidad que genera conexiones y conocimiento para apalancar el crecimiento de los emprendedores innovadores en Colombia. La puerta a las conexiones y la colaboración.
								</h2>
							</div>
						</div>

						{{-- Quienes pueden participar --}}

						<div class="container-infoextra-page2 row full-width col-equal-height">
							<div class="small-6 columns">
								<div class="row">
									<div class="small-10 small-offset-2 columns">
										<h2 class="text-center title-infofull1-page2">
											Quienes pueden participar
										</h2>
									</div>
									<div class="small-1 small-offset-2 columns">
										<i class="mdi mdi-plus mdi-36px plus-fav"></i>
									</div>
									<div class="small-9 columns">
										<p class="text-infofull1-page2">
											✔ Emprendedores ya beneficiados de los programas de la Vicepresidencia de Aceleración de iNNpulsa Colombia con productos y servicios innovadores con diferencial en el mercado.
											<br> <br>

											✔ Visión emprendedora: proyectan un crecimiento sostenido y en aumento para la conquista de mercados nacionales e internacionales.
											<br> <br>

											✔ ADN Emprendedor ATÍPICO: energía, optimismo, colaboración, pasión, confianza, creatividad, ambición y hacer que las cosas sucedan.
											<br> <br>
										</p>
									</div>
								</div>
							</div>
							<div class="small-6 columns container-img-people">
								<div class="img-people hide-for-mobile-only">

								</div>
							</div>
						</div>

						{{-- Beneficios del programa --}}


						<div class="container2-infoextra-page2 row full-width col-equal-height">
							<div class="small-6 columns">
								<div class="img-benefits">
									<h2 id="benefits-programs-title" class="text-right">Beneficios <br> del programa</h2>
								</div>
							</div>
							<div class="small-6 columns">
								<div class="row spacing-top-benefits">
									<div class="small-1 columns">
										<i class="mdi mdi-plus mdi-36px"></i>
									</div>
									<div class="small-11 columns">
										<p   class="text-infofull2-page2">
											✔ Ser parte de espacios de conexión con clientes reales a nivel nacional. <br><br>

											✔ Tener direccionamiento estratégico de expertos <br><br>

											✔ Conectar y colaborar con otros emprendedores y explorar oportunidades de negocio. <br><br>

											✔ Acceder a conexiones de crecimiento para que alcanzar el máximo potencial de sus emprendimientos.
											<br><br>
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
			</div>
			<button class="center-block radius btn-postulate"><a href="{{ URL::route('convocatoria.index') }}">!POSTÚLATE AHORA!</a></button>
		</div>
		{{-- Footer --}}
		<footer class="footer" id="footer-land">
			{{-- Sitemap footer --}}
			@include('public.landing.sitemap')
			{{-- Social and copyright footer --}}
		</footer>
	</div>
@stop

