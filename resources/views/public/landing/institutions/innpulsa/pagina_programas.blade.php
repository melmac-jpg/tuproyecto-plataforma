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

		<div class="full-width" style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/Breadc-innpulsa-18%402x.png);
										background-size: cover;
										height: 235px;">
			<div class="small-8 small-offset-2 columns" style="padding: 160px 0px 0px 133px;">
				<h3 style="font-family: 'Montserrat Bold';
								color: white;">
					Convocatorias
				</h3>
				<small style="font-family: 'Montserrat Regular';
								color: white;">
					Inicio / Convocatorias
				</small>
			</div>
		</div>


		{{-- tabs --}}


		<div class="row" id="container-tabs">

			<ul class="tabs slick-slider-cenisoft-events" data-tab role="tablist" style="overflow: hidden;">
				<li class="tab-title active small-3 columns" role="presentation">
					<div class="container-items tablet-5 medium-12 center-block">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-aldea%402x.png" style="width: 80%;" class="center-block" alt="">
					</div>
					<p class="text-center">
						Acompañamiento a la medida para superar las barreras que frenan tu crecimiento.
					</p>
					<a class="text-center center-block" href="#panel2-1" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-4">Conoce más</a>
				</li>
				<li class="tab-title small-3 columns" role="presentation">
					<div class="container-items2 tablet-5 medium-12 center-block">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-acelera%402x.png" alt="">
					</div>
					<p class="text-center">
						Habilidades gerenciales, blandas y liderazgo para acelerar tu crecimiento.
					</p>
					<a class="text-center center-block" href="#panel2-2" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-4">Conoce más</a>
				</li>
				<li class="tab-title small-3 columns" role="presentation">
					<div class="container-items2 tablet-5 medium-12 center-block">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-empodera%402x.png" alt="">
					</div>
					<p class="text-center">
						Herramientas clave para potenciar tu modelo de negocio y desarrollar un plan de crecimiento ganador.
					</p>
					<a class="text-center center-block" href="#panel2-3" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-4">Conoce más</a>
				</li>
				<li class="tab-title small-3 columns" role="presentation">
					<div class="container-items2 tablet-5 medium-12 center-block">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/logo-atipicos%402x.png" alt="">
					</div>
					<p class="text-center">
						Conexiones de valor para crecer de manera extraordinaria.
					</p>
					<a class="text-center center-block" href="#panel2-4" role="tab" tabindex="0" aria-selected="true" aria-controls="panel2-4">Conoce más</a>
				</li>
			</ul>
		</div>

		{{-- content tabs --}}

		<div class="tabs-content" id="container-info-tabs">

			{{-- contenedor Emprendimientos de alto impacto --}}

			<section role="tabpanel" aria-hidden="false" class="content" id="panel2-1">
				<div class="rows">
					<div style="background: black; padding: 0px 200px;">
					<iframe class="full-width" height="600" src="https://www.youtube.com/embed/UBwy4PlaQRw"  allowfullscreen></iframe>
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

					<div class="container-infoextra-page2 row full-width">
						<div class="small-5 small-offset-1 columns">
							<h2 class="text-center title-infofull1-page2">
								Quienes pueden participar
							</h2>
							<p class="text-infofull1-page2">
								✔ Emprendimientos con un modelo de negocio innovador y con alto potencial de crecimiento. <br><br>   ✔ Equipo emprendedor con mínimo dos personas (preferiblemente heterogéneo).  <br><br> ✔ Emprendimientos con potencial de escala. Es decir, que proyectan vender en mercados nacionales e internacionales.  <br><br> ✔ Emprendimientos que tengan menos de 7 años de operación comercial. <br><br>  ✔ Emprendimientos con ventas iguales o superiores a COP 100 millones durante el año de la postulación o acumulados en el último año de cierre financiero.ales o superiores a COP 100 millones durante el año de la postulación o acumulados en el último año de cierre financiero.
								<br><br>
							</p>
						</div>
						<div class="small-6 columns">
							<div style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/IMG_04+MASAI.png); height:650px;transform: translateX(15px);">

							</div>
						</div>
					</div>

					{{-- Beneficios del programa --}}

					<div class="container-infoextra-page2 row full-width col-equal-height" style="background: #EBEBEB;">
						<div class="small-6 columns">
							<div style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/innpulsa-asesoria%402x.png);background-size:cover;background-position: center; height:560px;transform: translateX(-15px);">
								<h2 id="text-how-do" class="text-right">Beneficios <br> del programa</h2>
							</div>
						</div>
						<div class="small-6 columns">
							<p class="text-infofull1-page2">
								<strong>✔ Recibir Feedback:</strong> De expertos en el marco del segundo reto del programa. <br><br> <strong>✔ Identificar Obstáculos:</strong> Que impiden el crecimiento.
								<br><br> <strong>✔ Recibir llaves de acceso:</strong> (voucher) por COP 20, 40 o 60 millones para redimir en asesorías especializadas de nuestro Marketplace.
								<br><br> <strong>✔ Recibir Asesoría Especializada:</strong> y a la medida de las necesidades o brechas encontradas.
								<br><br> <strong>✔ Ser parte de la comunidad:</strong> de emprendedores de alto impacto del país. <br><br> <strong>✔ Seleccionar el Asesor:</strong> Según el tipo de servicio habilitado.
							</p>
						</div>

						{{-- Boton postulate --}}

						<div class="small-12">
							<button class="center-block radius btn-postulate"><a href="{{ URL::route('convocatoria.index') }}">!POSTÚLATE AHORA!</a></button>
						</div>
					</div>












				</div>
			</section>

			{{-- contenedor Acelera Region --}}

			<section role="tabpanel" aria-hidden="false" class="content" id="panel2-2">
				<div class="rows">
					<div style="background: black; padding: 0px 200px;">
						<iframe class="full-width" height="600" src="https://www.youtube.com/embed/UBwy4PlaQRw"  allowfullscreen></iframe>
					</div>
					<h2 id="text-how-do" class="text-center">¿Cómo lo hacemos?</h2><br><br>
					<div id="contain-img2">
						<div id="container-img2-page2" class="small-7 columns">

						</div>
						<div class="small-5 columns container-img-info-page2" style="background: #96D23A !important;">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/acelera.png" class="center-block" alt="">
							<h2 class="white-text text-info-page2">
								Es el programa que busca acelerar el crecimiento de emprendimientos
								innovadores en etapa temprana en las regiones de Colombia. Se enfoca en emprendimientos con potencial de crecimiento rápido, rentable y sostenido.
							</h2>
						</div>
					</div>



					{{-- Quienes pueden participar --}}

					<div class="container-infoextra-page2 row full-width">
						<div class="small-5 small-offset-1 columns">
							<h2 class="text-center title-infofull1-page2">
								Quienes pueden participar
							</h2>
							<p class="text-infofull1-page2">
							✔ Persona natural o jurídica <br><br>
							✔ Emprendimientos con un máximo de 5 años de operación<br><br>
							✔ Ventas de $5M hasta $400M anuales <br><br>
							✔ Deben estar ubicados en una de las regiones definidas Quindío, Santander, Bolívar, Tolima, Caldas, Huila, San Andrés-Providencia y Santa Catalina y Valle del Cauca
							</p>
						</div>
						<div class="small-6 columns">
							<div style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/IMG_04+MASAI.png); height:650px;transform: translateX(15px);">

							</div>
						</div>
					</div>

					{{-- Beneficios del programa --}}

					<div class="container-infoextra-page2 row full-width col-equal-height" style="background: #EBEBEB;">
						<div class="small-6 columns">
							<div style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/innpulsa-asesoria%402x.png);background-size:cover;background-position: center; height:560px;transform: translateX(-15px);">
								<h2 id="text-how-do" class="text-right">Beneficios <br> del programa</h2>
							</div>
						</div>
						<div class="small-6 columns">
							<p class="text-infofull2-page2">
								✔ Alistamiento financiero
								<br><br> ✔ Asesoría estratégica en Modelo de negocio
								<br><br> ✔ Entrenamiento comercial – Marketing digital
								<br><br> ✔ Bootcamps de Prototipado y validación de productos y servicios
								<br><br> ✔ Entrenamiento: Valientes Liderazgo extremo
							</p>
						</div>

						{{-- Boton postulate --}}

						<div class="small-12">
							<button class="center-block radius btn-postulate"><a href="{{ URL::route('convocatoria.index') }}">!POSTÚLATE AHORA!</a></button>
						</div>
					</div>
				</div>
			</section>

			{{-- contenedor Empodera --}}

			<section role="tabpanel" aria-hidden="false" class="content" id="panel2-3">
				<div class="rows">

					{{-- Video en youtube --}}

					<div style="background: black; padding: 0px 200px;">
						<iframe class="full-width" height="600" src="https://www.youtube.com/embed/UBwy4PlaQRw"  allowfullscreen></iframe>
					</div>

					{{-- Como lo hacemos --}}

					<h2 id="text-how-do" class="text-center">¿Cómo lo hacemos?</h2><br><br>
					<div id="contain-img3">
						<div id="container-img3-page2" class="small-7 columns">

						</div>
						<div class="small-5 columns container-img-info-page2" style="background: #DD2E37 !important;">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/Empodera.png" class="center-block" alt="">
							<h2 class="white-text text-info-page2">
								Potenciamos emprendimientos innovadores, con equipos heterogéneos , a través de contenidos en liderazgo, finanzas, estrategia comercial y negociación, que permitirán elevar el potencial directivo de las mujeres en las empresas.
							</h2>
						</div>
					</div>

					{{-- Quienes pueden participar --}}

					<div class="container-infoextra-page2 row full-width">
						<div class="small-5 small-offset-1 columns">
							<h2 class="text-center title-infofull1-page2">
								Quienes pueden participar
							</h2>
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
						<div class="small-6 columns">
							<div style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/IMG_04+MASAI.png); height:650px;transform: translateX(15px);">

							</div>
						</div>
					</div>

					{{-- Beneficios del programa --}}

					<div class="container-infoextra-page2 row full-width col-equal-height" style="background: #EBEBEB;">
						<div class="small-6 columns">
							<div style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/innpulsa-asesoria%402x.png);background-size:cover;background-position: center; height:560px;transform: translateX(-15px);">
								<h2 id="text-how-do" class="text-right">Beneficios <br> del programa</h2>
							</div>
						</div>
						<div class="small-6 columns">
							<h2 class="text-center title-infofull1-page2">
								Quienes pueden participar
							</h2>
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

						{{-- Boton postulate --}}

						<div class="small-12">
							<button class="center-block radius btn-postulate"><a href="{{ URL::route('convocatoria.index') }}">!POSTÚLATE AHORA!</a></button>
						</div>
					</div>

				</div>
			</section>

			{{-- contenedor Atipicos --}}

			<section role="tabpanel" aria-hidden="false" class="content" id="panel2-4">
				<div class="rows">
					<div style="background: black; padding: 0px 200px;">
						<iframe class="full-width" height="600" src="https://www.youtube.com/embed/UBwy4PlaQRw"  allowfullscreen></iframe>
					</div>
					<h2 id="text-how-do" class="text-center">¿Cómo lo hacemos?</h2><br><br>


					{{-- Convocatoria atipico --}}


					<div id="contain-img4">
						<div class="small-7 columns" id="container-img4-page2">
						</div>
						<div class="small-5 columns container-img-info-page2" style="background: #F5E130 !important;">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/ati%CC%81picos.png" class="center-block" alt="">
							<h2 class="white-text text-info-page2">
								Comunidad que genera conexiones y conocimiento para apalancar el crecimiento de los emprendedores innovadores en Colombia. La puerta a las conexiones y la colaboración.
							</h2>
						</div>
					</div>
						
					{{-- Quienes pueden participar --}}

					<div class="container-infoextra-page2 row full-width">
						<div class="small-5 small-offset-1 columns">
							<h2 class="text-center title-infofull1-page2">
								Quienes pueden participar
							</h2>
							<p class="text-infofull1-page2">
								✔ Emprendedores ya beneficiados de los programas de la Vicepresidencia de Aceleración de iNNpulsa Colombia con productos y servicios innovadores con diferencial en el mercado.
								<br> <br>

								✔ Visión emprendedora: proyectan un crecimiento sostenido y en aumento para la conquista de mercados nacionales e internacionales.
								<br> <br>

								✔ ADN Emprendedor ATÍPICO: energía, optimismo, colaboración, pasión, confianza, creatividad, ambición y hacer que las cosas sucedan.
								<br> <br>
							</p>
						</div>
						<div class="small-6 columns">
							<div style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/IMG_04+MASAI.png); height:650px;transform: translateX(15px);">

							</div>
						</div>
					</div>

					{{-- Beneficios del programa --}}

					<div class="container-infoextra-page2 row full-width col-equal-height" style="background: #EBEBEB;">
						<div class="small-6 columns">
							<div style="background: url(https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/innpulsa2020/announciement+inside+page/innpulsa-asesoria%402x.png);background-size:cover;background-position: center; height:560px;transform: translateX(-15px);">
								<h2 id="text-how-do" class="text-right">Beneficios <br> del programa</h2>
							</div>
						</div>
						<div class="small-6 columns">
							<p   class="text-infofull2-page2">
								✔ Ser parte de espacios de conexión con clientes reales a nivel nacional. <br><br>

								✔ Tener direccionamiento estratégico de expertos <br><br>

								✔ Conectar y colaborar con otros emprendedores y explorar oportunidades de negocio. <br><br>

								✔ Acceder a conexiones de crecimiento para que alcanzar el máximo potencial de sus emprendimientos.
								<br><br>
							</p>
						</div>

						{{-- Boton postulate --}}

						<div class="small-12">
							<button class="center-block radius btn-postulate"><a href="{{ URL::route('convocatoria.index') }}">!POSTÚLATE AHORA!</a></button>
						</div>
					</div>

				</div>
			</section>
		</div>
		{{-- Footer --}}
		<footer class="footer" id="footer-land">
			{{-- Sitemap footer --}}
			@include('public.landing.sitemap')
			{{-- Social and copyright footer --}}
		</footer>
	</div>
@stop

