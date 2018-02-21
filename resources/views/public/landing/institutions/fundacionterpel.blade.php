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
		@include('public.landing.header')

		<!-- slider -->
		<section id="terpel-slider">
			<figure class="slick-slider-terpel">
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-1" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/terpel-disenaelcambio-slider-1-1920x650.png" alt="">
					<img class="slider-img img-980x650-1" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/terpel-disenaelcambio-slider-1-980x650.png" alt="">
					<img class="slider-img img-480x650-1" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/terpel-disenaelcambio-slider-1-480x650.png" alt="">
					<div class="slick-slider-content">
						<div class="row align-middle">
							<div class="small-8 tablet-6 columns small-centered">
								<div class="slider-content">
									<H1 class="slick-title-1 paragraph-hpadding-both">Hoy todos los niños tienen el derecho de graduarse con la <span>mentalidad</span></H1>
									<h2 class="slick-title-2">"YO PUEDO"</h2>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-smallup" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-2-1920x650.png" alt="">
					<img class="slider-img img-480x650-mobileonly" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-2-480x650.png" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-smallup" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-3-1920x650.png" alt="">
					<img class="slider-img img-480x650-mobileonly" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-3-480x650.png" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-smallup" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-4-1920x650.png" alt="">
					<img class="slider-img img-480x650-mobileonly" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-4-480x650.png" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-smallup" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-5-1920x650.png" alt="">
					<img class="slider-img img-480x650-mobileonly" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-5-480x650.png" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-smallup" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-6-1920x650.png" alt="">
					<img class="slider-img img-480x650-mobileonly" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-6-480x650.png" alt="">
				</div>
				<div class="wrap-img-slider">
					<img class="slider-img img-1920x650-smallup" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/1920x650/terpel-disenaelcambio-slider-7-1920x650.png" alt="">
					<img class="slider-img img-480x650-mobileonly" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/slider/480x650/terpel-disenaelcambio-slider-7-480x650.png" alt="">
				</div>
			</figure>
		</section>

		{{-- terpel-about-designforchange --}}
		<section id="terpel-about-designforchange" class="section-land block-vpadding-both">
			<div class="row">
				<div class="medium-12 columns">
					<div class="terpel-dfc-about-head-box text-center">
						<img class="terpel-dfc-logo-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/terpel-designforchange-logo.png" alt="Terpel Design for Change">
						<h1 class="title-section-land">HABLEMOS DE <span>DISEÑA EL CAMBIO</span></h1>
					</div>
				</div>
			</div>
			<div class="terpel-dfc-about-content-box">
				<div class="row">
					<div class="mobile-12 tablet-6 tablet-push-6 columns small-only-text-center mobile-only-text-center">
						<p class="title-small about-text">Es el movimiento mundial más grande de estudiantes y  profesores que está transformando el mundo con ideas innovadoras para ayudar a los demás. Surgió en la India en el año <span>2006</span> y hoy está presente en más de <span>65 países</span>.</p>
						<p class="title-small about-text">Gracias a la Fundación Terpel, niños y jóvenes de instituciones educativas oficiales, convencidos del poder que les otorga las palabras <span>¡YO PUEDO!</span> han hecho el cambio en sus comunidades para mejorar el bienestar y ayudar a que Colombia sea un mejor país para todos.</p>
					</div>

					<div class="mobile-12 tablet-6 tablet-pull-6 columns small-only-text-center mobile-only-text-center">
						<div class="flex-video widescreen vimeo about-video">
							<iframe width="560" height="315" src="https://www.youtube.com/embed/de6vKcE8jLI?rel=0&amp;showinfo=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
						</div>
					</div>
				</div>
			</div>
		</section>

		{{-- terpel-designforchange-program --}}
		<section id="terpel-designforchange-program" class="section-land block-vpadding-both">
			<div class="row">
				<div class="medium-12 columns">
					<div class="terpel-dfc-program-head-box text-center">
						<h1 class="title-section-land">CONVOCATORIA DISEÑA EL CAMBIO 2018</h1>
						<p class="designforchange-program-dates">Fecha de inicio: <span>02 de marzo</span> - Fecha de cierre: <span>5 de octubre</span></p>
						<p class="designforchange-program-text">Invitamos a estudiantes y profesores a compartir su experiencia de diseñar el cambio en su institución, barrio, vereda o ciudad. <span>Participa siguiendo estos 3 pasos:</span></p>
					</div>
				</div>
			</div>
			<div class="block-vpadding-bottom">
				<div class="row">
					<div class="mobile-12 tablet-12 medium-4 columns">
						<ul class="inline-list-grid align-center designforchange-steps-list">
							<li class="has-image">
								<img class="designforchange-steps-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/program-designforchange/designforchange-program-step1.png">
							</li>
							<li>
								<div class="designforchange-steps-text-box">
									<span class="dfc-steps-text step-1">Inicia sesión o crea tu cuenta <span>(si no te has registrado)</span></span>
								</div>
							</li>
						</ul>
					</div>
					<div class="mobile-12 tablet-12 medium-4 columns">
						<ul class="inline-list-grid align-center designforchange-steps-list">
							<li class="has-image">
								<img class="designforchange-steps-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/program-designforchange/designforchange-program-step2.png">
							</li>
							<li>
								<div class="designforchange-steps-text-box">
									<span class="dfc-steps-text step-2">Haz clic en el botón <span>"Participa"</span></span>
								</div>
							</li>
						</ul>
					</div>
					<div class="mobile-12 tablet-12 medium-4 columns">
						<ul class="inline-list-grid align-center designforchange-steps-list">
							<li class="has-image">
								<img class="designforchange-steps-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/program-designforchange/designforchange-program-step3.png">
							</li>
							<li>
								<div class="designforchange-steps-text-box">
									<span class="dfc-steps-text step-3">Diligencia 100% el <span>formulario de aplicación</span></span>
								</div>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="terpel-dfc-button-box">
				<div class="row">
					<div class="medium-12 columns">
						<div class="text-center">
							<a href="" class="button medium radius btn-lowerc designforchange-program-button">Ver video tutorial de cómo aplicar</a>
						</div>
					</div>
				</div>
			</div>
		</section>

		{{-- stages-designforchange --}}
		<section id="stages-design-for-change" class="section-land block-vpadding-both">
			<div class="row">
				<div class="mobile-12 small-10 medium-9 small-centered columns">
					<div class="text-center stages-dfc-head-box">
						<h2 class="title-section-land">FASES DE LA CONVOCATORIA</h2>
						<p class="stages-designforchange-header-text text-center">Transforma la realidad de tu comunidad y crea un mundo más humano en 4 pasos. ¡Anímate!</p>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<ul class="inline-list-grid align-center designforchange-stages-list">
						<li class="has-image">
							<img class="dfc-stages-img-1" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/stages-designforchange/designforchange-stages-step1-feel.png">
							<img class="dfc-stages-img-2" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/stages-designforchange/designforchange-stages-step1-feel-2.png">
						</li>
						<li>
							<div class="designforchange-stages-text-box">
								<h4 class="designforchange-stages-head-title stage-1">Siente</h4>
								<p class="designforchange-stages-subtitle">Piensa con el corazón cómo ayudar a los demás</p>
								<p class="designforchange-stages-text">Para poder avanzar es preciso que identifiques qué quieres cambiar y encontrar alternativas de solución.</p>
								<a href="" class="designforchange-stages-link text-left stage1-link">Ver más</a>
							</div>
						</li>
					</ul>
					<ul class="inline-list-grid align-center designforchange-stages-list">
						<li class="has-image">
							<img class="dfc-stages-img-1" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/stages-designforchange/designforchange-stages-step2-imagine.png">
							<img class="dfc-stages-img-2" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/stages-designforchange/designforchange-stages-step2-imagine-2.png">
						</li>
						<li>
							<div class="designforchange-stages-text-box">
								<h4 class="designforchange-stages-head-title stage-2">Imagina</h4>
								<p class="designforchange-stages-subtitle">Sueña con un futuro mejor para ti y tu comunidad</p>
								<p class="designforchange-stages-text">Usa el poder más grande que tienes, deja volar tu imaginación.</p>
								<a href="" class="designforchange-stages-link text-left stage2-link">Ver más</a>
							</div>
						</li>
					</ul>
					<ul class="inline-list-grid align-center designforchange-stages-list">
						<li class="has-image">
							<img class="dfc-stages-img-1" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/stages-designforchange/designforchange-stages-step3-do.png">
							<img class="dfc-stages-img-2" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/stages-designforchange/designforchange-stages-step3-do-2.png">
						</li>
						<li>
							<div class="designforchange-stages-text-box">
								<h4 class="designforchange-stages-head-title stage-3">Haz</h4>
								<p class="designforchange-stages-subtitle">Demuestra que todo es posible si lo quieres con el corazón</p>
								<p class="designforchange-stages-text">Trabaja en equipo, consigue apoyo y materializa lo que pensaste.</p>
								<a href="" class="designforchange-stages-link text-left stage3-link">Ver más</a>
							</div>
						</li>
					</ul>
					<ul class="inline-list-grid align-center designforchange-stages-list">
						<li class="has-image">
							<img class="dfc-stages-img-1" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/stages-designforchange/designforchange-stages-step4-share.png">
							<img class="dfc-stages-img-2" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/stages-designforchange/designforchange-stages-step4-share-2.png">
						</li>
						<li>
							<div class="designforchange-stages-text-box">
								<h4 class="designforchange-stages-head-title stage-4">Comparte</h4>
								<p class="designforchange-stages-subtitle">Contagia a otros con tu entusiasmo: ¡Si yo puedo, tú puedes!</p>
								<p class="designforchange-stages-text">Inspira a otros con tu experiencia, comparte tu historia para que muchos otros digan ¡YO PUEDO!</p>
								<a href="" class="designforchange-stages-link text-left stage4-link">Ver más</a>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</section>


		{{-- terpel successful projects --}}
		<section id="terpel-successful-projects" class="section-land block-vpadding-both">
			<div class="block-vpadding-bottom">
				<div class="row">
					<div class="medium-12 columns">
						<div class="text-center successful-dfc-head-box">
							<h2 class="title-section-land text-center">INSPÍRATE</h2>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="mobile-12 tablet-6 tablet-push-6 columns small-only-text-center mobile-only-text-center">
						<h4 class="white-text dfc-successful-projects-text-title">Si yo puedo, <span>TÚ PUEDES.</span></h4>
						<p class="white-text dfc-successful-projects-text-subtitle">Sé el héroe de tu comunidad y cambiemos juntos la historia de Colombia.</p>
					</div>

					<div class="mobile-12 tablet-6 tablet-pull-6 columns small-only-text-center mobile-only-text-center">
						<div class="flex-video widescreen vimeo dfc-successful-projects-video">
							<iframe width="560" height="315" src="https://www.youtube.com/embed/LEypBQa9NTs?rel=0" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="mobile-6 small-3 columns">
						<div>
							<a class="dfc-successful-projects-img-box radius" href="http://disenaelcambio.fundacionterpel.org/blog/general/proyectos-finalistas-disena-el-cambio-2017-2">
								<img class="dfc-successful-projects-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/terpel-successful-projects/dfc-proyectos-finalistas-2017.jpg" alt="">
								<h5 class="dcf-successful-projects-item-title text-center paragraph-hpadding-both">Proyectos finalistas 2017</h5>
							</a>
						</div>
					</div>
					<div class="mobile-6 small-3 columns">
						<div>
							<a class="dfc-successful-projects-img-box radius" href="http://disenaelcambio.fundacionterpel.org/blog/general/disena-el-cambio-en-otros-paises">
								<img class="dfc-successful-projects-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/terpel-successful-projects/dfc-otros-paises.jpg" alt="">
								<h5 class="dcf-successful-projects-item-title text-center paragraph-hpadding-both">Diseña el cambio en otros paÍses</h5>
							</a>
						</div>
					</div>
					<div class="mobile-6 small-3 columns">
						<div>
							<a class="dfc-successful-projects-img-box radius" href="http://disenaelcambio.fundacionterpel.org/blog/general/premiacion-2017">
								<img class="dfc-successful-projects-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/terpel-successful-projects/dfc-premiacion-2017.jpg" alt="">
								<h5 class="dcf-successful-projects-item-title text-center paragraph-hpadding-both">Premiación 2017</h5>
							</a>
						</div>
					</div>
					<div class="mobile-6 small-3 columns">
						<div>
							<a class="dfc-successful-projects-img-box radius" href="http://disenaelcambio.fundacionterpel.org/blog/general/proyecto-ganador-disena-el-cambio-2017">
								<img class="dfc-successful-projects-img" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/terpel-successful-projects/dfc-proyecto-ganador-2017.jpg" alt="">
								<h5 class="dcf-successful-projects-item-title text-center paragraph-hpadding-both">Proyecto Ganador 2017</h5>
							</a>
						</div>
					</div>
				</div>
			</div>
		</section>


		{{-- terpel designforchange faq --}}
		<section id="terpel-designforchange-faq" class="section-land block-vpadding-both">
			<div class="block-vpadding-both">
				<div class="row">
					<div class="medium-6 columns">
						<div class="terpel-dfc-faq-box">
							<h2 class="title-section-land text-left">PREGUNTAS FRECUENTES</h2>
							<p class="dfc-faq-text title-small">¿Tienes dudas con respecto a <span>Diseña el Cambio 2018</span> y el uso de nuestra plataforma?</p>
							<p class="dfc-faq-text title-small">Aquí podrás resolver cada una de ellas.</p>
							<p class="dfc-faq-text title-small">Si tienes una duda o inquietud adicional, escríbenos por el <span>botón de ayuda.</span></p>
						</div>
					</div>
					<div class="medium-6 columns">
						<div>
							<a href="http://disenaelcambio.fundacionterpel.org/blog/conoce-reto/terminos-y-condiciones" class="dfc-faq-boxes box-arrow program-terms">
								<p class="black-text">¿cuáles son los términos y condiciones de la convocatoria?</p>
							</a>
						</div>
						<div>
							<a href="http://disenaelcambio.fundacionterpel.org/aprende/cursos/arte-y-diseno/como-subir-las-evidencias-a-mi-proyecto" class="dfc-faq-boxes box-arrow project-evidence">
								<p class="black-text">¿Cómo subir las evidencias a mi proyecto?</p>
							</a>
						</div>
						<div>
							<a href="http://disenaelcambio.fundacionterpel.org/blog/conoce-reto/reconocimientos-y-premios" class="dfc-faq-boxes box-arrow program-prizes">
								<p class="black-text">¿Cuáles son los premios y reconocimientos de la convocatoria?</p>
							</a>
						</div>
						<div>
							<a href="http://disenaelcambio.fundacionterpel.org/aprende/cursos/arte-y-diseno/como-subir-el-video-de-mi-proyecto-a-youtube" class="dfc-faq-boxes box-arrow project-upload-video">
								<p class="black-text">¿Cómo subir el video de mi proyecto a YouTube?</p>
							</a>
						</div>
					</div>
				</div>
			</div>
		</section>



		{{-- terpel stats numbers --}}
		<section id="terpel-stats-numbers" class="section-land">
			<div class="block-vpadding-bottom">
				<div class="row">
					<div class="medium-12 columns">
						<div class="text-center block-vpadding-both">
							<h2 class="title-section-land text-center white-text">DISEÑA EL CAMBIO EN COLOMBIA</h2>
							<p class="title-small head-text">Durante estos 6 años hemos contribuido a un cambio positivo en las diferentes comunidades de Colombia, los niños y jóvenes se han convertido en personas líderes, brindando soluciones de desarrollo e innovación a diferentes problemáticas de su entorno.</p>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="mobile-12 small-6 tablet-3 columns">
						<div class="dfc-colombia-stats-boxes icon-mapmarker">
							<h6 class="dfc-colombia-stats-number white-text">32</h6>
							<p class="dfc-colombia-stats-item white-text text-center">DEPARTAMENTOS</p>
						</div>
					</div>

					<div class="mobile-12 small-6 tablet-3 columns">
						<div class="dfc-colombia-stats-boxes icon-projectsboard">
							<h6 class="dfc-colombia-stats-number white-text">507</h6>
							<p class="dfc-colombia-stats-item white-text text-center">PROYECTOS IMPLEMENTADOS</p>
						</div>
					</div>

					<div class="mobile-12 small-6 tablet-3 columns">
						<div class="dfc-colombia-stats-boxes icon-teaching">
							<h6 class="dfc-colombia-stats-number white-text">7.970</h6>
							<p class="dfc-colombia-stats-item white-text text-center">DOCENTES</p>
						</div>
					</div>

					<div class="mobile-12 small-6 tablet-3 columns">
						<div class="dfc-colombia-stats-boxes icon-study">
							<h6 class="dfc-colombia-stats-number white-text">221.872</h6>
							<p class="dfc-colombia-stats-item white-text text-center">ESTUDIANTES</p>
						</div>
					</div>
				</div>
			</div>
		</section>




		<section id="terpel-dfc-objective" class="section-land block-vpadding-both">
			<div class="block-vpadding-top">
				<div class="row">
					<div class="medium-6 medium-centered columns">
						<div class="text-center block-vpadding-top">
							<h2 class="title-section-land">DISEÑA EL CAMBIO</h2>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="medium-10 medium-centered columns">
						<div class="text-center">
							<h3 class="dfc-objective-subtitle text-center">COMPROMETIDO CON LOS OBJETIVOS DEL DESARROLLO SOSTENIBLE</h3>
							<img class="text-center" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/disenaelcambio-2018/dfc-desarrollo-sostenible-logo.png" alt="">
						</div>
					</div>
				</div>
			</div>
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
									<i class="mdi mdi-youtube-play"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</footer>
	</div>
@stop






































<!-- descripción de institución -->
{{-- <section id="institution-description" class="section-land block-vpadding-both">
	<div class="strip-title-white title-section-land text-center paragraph-vpadding-both">
		<a href="http://www.dfcworld.com/SITE" target="_blank"><img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/terpel/design-for-change-colombia-logo.png" alt=""></a>
		<h2 class="title-section-land paragraph-vpadding-top">Diseña el cambio</h2>
	</div>
	<div class="row">
		<div class="medium-12 columns">
			<p class="text-paragraph-normal text-center">Es el movimiento mundial más grande de estudiantes y profesores que está transformando el mundo con ideas innovadoras para ayudar a los demás. Surgió en la <a href="http://www.dfcworld.com/" target="_blank">India</a> y hoy está presente en 42 países. En Colombia, niños, niñas y jóvenes de instituciones educativas oficiales, convencidos del poder que les otorga las palabras ¡YO PUEDO! han hecho el cambio en sus comunidades para mejorar el bienestar de su comunidad y ayudar a que Colombia sea un mejor país para todos.<br><br>La Fundación Terpel convoca todos los años a los estudiantes y profesores que quieren compartir su experiencia de diseñar el cambio en su institución, barrio, vereda o ciudad siguiendo los 4 pasos <em class="feel">SIENTE</em>, <em class="imagine">IMAGINA</em>, <em class="do">HAZ </em>y <em class="share">COMPARTE</em> e inspirar a otros estudiantes de Colombia y el mundo con sus historias para que ellos también descubran que todos los niños, niñas, y jóvenes, sin excepción, tienen el potencial para cambiar el mundo que los rodea y trabajando juntos pueden contribuir a que su comunidad éste mejor. Únete al movimiento de diseña el cambio, inscribe tu proyecto.</p>
		</div>
	</div>
</section> --}}
<!-- registro -->
{{-- <section id="institution-register" class="block-vpadding-both">
	<div class="row">
		<div class="mobile-12 tablet-12 medium-4 columns">
			<div class="flex-video widescreen vimeo reg-video">
				<iframe width="380" height="220" src="https://www.youtube.com/embed/7Rr9EHIZSBs?rel=0&showinfo=0&amp;controls=0" frameborder="0" allowfullscreen></iframe>
			</div>
		</div>
		<div class="mobile-12 tablet-12 medium-8 columns">
			<h3 class="title-medium reg-title">Reto Diseña el Cambio 2017</h3>

			<p class="text-paragraph-normal inst-reg-paragraph">Para participar este año, el grupo de estudiantes debe seguir los 4 pasos de <a href="http://disenaelcambio.fundacionterpel.org/blog/metodologia/metodologia" target="_blank">DISEÑA EL CAMBIO </a>e inscribir el proyecto que representará a la institución en Diseña el Cambio Colombia- Fundación Terpel. Pueden participar los estudiantes de la institución de diferentes grados o solo los de un curso, y con el apoyo del profesor y <a href="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/documents/terpel/Cartilla_profesores.pdf" target="_blank" download="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/documents/terpel/Cartilla_profesores.pdf">esta guía</a> realizarán cada paso. Las evidencias de las actividades hechas en los pasos las van subiendo en ésta plataforma mientras van avanzando en el desarrollo del proyecto.</p>

			<p class="text-paragraph-normal"><a href="calendario"><em class="challenge-register-date"><b>Calendario 2017:</b> apertura de inscripción de proyectos: 10 de marzo.</em></a><br><a href="calendario"><em class="challenge-register-date"><b>Cierre del registro:</b> 21 de septiembre<br></em></a><a href="calendario"><em class="challenge-register-date"><b>Registro evidencia de proyectos:</b> marzo 10 a septiembre 21</em></a></p>

			<a href="http://disenaelcambio.fundacionterpel.org/register" class="button large thin-text terpel-magenta radius btn-lowerc">REGISTRA TU INSTITUCIÓN</a>
			<h4 class="text-paragraph-small paragraph-vpadding-top">Si tienes problemas para diligenciar el formulario en línea puedes <a class="reg-form-download" href="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/documents/terpel/VF_Formulario_inscripcion_2017.docx">descargar aquí el Formulario de Registro</a> y una vez diligenciado por favor envíalo con las evidencias al correo <b><a href="mailto:disenaelcambio@terpel.com" target="_top">disenaelcambio@terpel.com<a/></b></h4>
		</div>
	</div>
</section> --}}
<!-- etapas - design for change -->
{{--<section id="stages-design-for-change" class="section-land block-vpadding-both">
	<div class="strip-title-white title-section-land text-center paragraph-vpadding-both">
		<h2 class="title-section-land">Proceso para realizar la aventura</h2>
	</div>
	<div class="row">
		<div class="small-12 columns">
			<ul class="mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-4">
				<li>
					<div class="text-center stages-boxes">
						<a href="blog/general/siente" title="Ver más">
							<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-feel.png">
							<h5 class="title-large feel-color">Siente</h5>
						</a>
						<p class="text-paragraph-medium paragraph-hpadding-both stages-dfc-text"><em class="stages-dfc-slogans">Piensa con el corazón cómo ayudar a los demás</em><br><br>Para poder avanzar es preciso que identifiques qué quieres cambiar y encontrar alternativas de solución.</p>
					</div>
				</li>
				<li>
					<div class="text-center stages-boxes">
						<a href="blog/general/imagina" title="Ver más">
							<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-imagine.png">
							<h5 class="title-large imagine-color">Imagina</h5>
						</a>
						<p class="text-paragraph-medium paragraph-hpadding-both stages-dfc-text"><em class="stages-dfc-slogans">Sueña con un futuro mejor para ti y tu comunidad</em><br><br>Usa el poder más grande que tienes, deja volar tu imaginación.</p>
					</div>
				</li>
				<li>
					<div class="text-center stages-boxes">
						<a href="blog/general/haz" title="Ver más">
							<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-do.png">
							<h5 class="title-large do-color">Haz</h5>
						</a>
						<p class="text-paragraph-medium paragraph-hpadding-both stages-dfc-text"><em class="stages-dfc-slogans">Demuestra que todo es posible si lo quieres con el corazón</em><br><br>Trabaja en equipo, consigue apoyo y materializa lo que pensaste.</p>
					</div>
				</li>
				<li>
					<div class="text-center stages-boxes">
						<a href="blog/general/comparte" title="Ver más">
							<img src="http://static.tuproyecto.com/images/landing/terpel/terpel-icon-share.png">
							<h5 class="title-large share-color">Comparte</h5>
						</a>
						<p class="text-paragraph-medium paragraph-hpadding-both stages-dfc-text"><em class="stages-dfc-slogans">Contagia a otros con tu entusiasmo: ¡Si yo puedo, tú puedes!</em><br><br>Inspira a otros con tu experiencia, comparte tu historia para que muchos otros digan ¡YO PUEDO!</p>
					</div>
				</li>
			</ul>
		</div>
	</div>
</section> --}}
{{-- proyectos destacados --}}
{{-- <section id="entrepreneurship" class="section-land block-vpadding-both">
	<div class="title-section-land text-center paragraph-vpadding-both">
		<h2 class="title-section-land">Proyectos destacados</h2>
	</div>
	<div class="row">
		<div class="small-12 columns">
			<ul class="mobile-block-grid-1 tablet-block-grid-2 small-block-grid-2 medium-block-grid-4">
				<li>
					<div class="text-left entrepreneurship-box">
						<div class="flex-video widescreen vimeo">
							<iframe width="380" height="220" src="https://www.youtube.com/embed/-wgTERdDs_c?rel=0&showinfo=0&amp;controls=0" frameborder="0" allowfullscreen></iframe>
						</div>
						<h4 class="entrepreneurship-title color-magenta title-small">2012 - La fórmula química de la felicidad</h4>
						<h6 class="entrepreneurship-place-institution-name"><span>Institución Educativa Simón Bolívar</span><br>
						Municipio de Cúcuta, Norte de Santander.</h6>
						<p class="text-paragraph-medium paragraph-hpadding-right">Este proyecto nació de la preocupación de los niños de la IE Simón Bolívar por el daño ambiental generado al desechar el aceite de cocina usado, ante lo cual decidieron usar el laboratorio de química de su colegio para fabricar productos a partir de la utilización del aceite y luego enseñaron lo aprendido a las madres de su comunidad.</p>
					</div>
				</li>
				<li>
					<div class="text-left entrepreneurship-box">
						<div class="flex-video widescreen vimeo">
							<iframe width="380" height="220" src="https://www.youtube.com/embed/wDLFI1ZjUrw?rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
						</div>
						<h4 class="entrepreneurship-title color-do title-small">2013 - Cuando la palabra vive</h4>
						<h6 class="entrepreneurship-place-institution-name"><span>Institución Etnoeducativa Bilingüe Inga</span><br>
						Mocoa, Putumayo</h6>
						<p class="text-paragraph-medium paragraph-hpadding-right">Los niños de la IE Bilingüe Inga Mocoa identificaron que su comunidad estaba perdiendo su identidad cultural y desarrollaron un nuevo modelo pedagógico propio de la cultura Inga para recuperarla, trabajando con el apoyo de los ancianos, las Mamas y Taitas.</p>
					</div>
				</li>
				<li>
					<div class="text-left entrepreneurship-box">
						<div class="flex-video widescreen vimeo">
							<iframe width="380" height="220" src="https://www.youtube.com/embed/Lc94nYDZ4CA?rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
						</div>
						<h4 class="entrepreneurship-title color-imagine title-small">2014 - "Cigabiónica"</h4>

						<h6 class="entrepreneurship-place-institution-name"><span>Institución Educativa Rural Hojas Anchas</span><br>
						Supía, Caldas</h6>
						<p class="text-paragraph-medium paragraph-hpadding-right">Los niños de la IE Hojas Anchas diseñaron y fabricaron un avión con materiales reciclados para reforestar las zonas montañosas cercanas, afectadas por la minería de oro a cielo abierto, logrando recuperar en 4 meses parte del paisaje cultural cafetero.</p>
					</div>
				</li>
				<li>
					<div class="text-left entrepreneurship-box">
						<div class="flex-video widescreen vimeo">
							<iframe width="380" height="220" src="https://www.youtube.com/embed/p5Vy2qwg504?rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
						</div>
						<h4 class="entrepreneurship-title color-terpel-purple title-small">2015 - Utilización de residuos de la industria cafetera.</h4>
						<h6 class="entrepreneurship-place-institution-name"><span>Institución Educativa Rural El Naranjal</span><br>
						El Naranjal, municipio de Quimbaya, Quindío</h6>
						<p class="text-paragraph-medium paragraph-hpadding-right">Los niños de la IE El Naranjal crearon leños ecológicos no contaminantes, con el fin de disminuir el impacto negativo de los residuos del procesamiento del café en el medio ambiente y además reemplazar la madera y el carbón para la combustión.</p>
					</div>
				</li>
			</ul>
		</div>
	</div>
</section> --}}
<!-- cifras -->
{{-- <section id="stats-numbers" class="section-land block-vpadding-both">
	<div class="title-section-land text-center paragraph-vpadding-both">
		<h2 class="title-section-land">Diseña el Cambio en Colombia</h2>
	</div>
	<div class="row">
		<div class="small-12 columns">
			<ul class="mobile-block-grid-1 tablet-block-grid-2 medium-block-grid-4">
				<li>
					<div class="text-center">
						<label class="numbers-departamentos">32</label>
						<h5 class="title-small stats-numbers-title">Departamentos</h5>
						<i class="mdi mdi-google-maps terpel-stats-icons-do vtop"></i>
					</div>
				</li>
				<li>
					<div class="text-center">
						<label class="numbers-instituciones-educativas">376</label>
						<h5 class="title-small stats-numbers-title">Proyectos implementados</h5>
						<i class="mdi mdi-clipboard-text terpel-stats-icons-feel vtop"></i>
					</div>
				</li>
				<li>
					<div class="text-center">
						<label class="numbers-profesores">5.782</label>
						<h5 class="title-small stats-numbers-title">Docentes</h5>
						<i class="mdi mdi-presentation terpel-stats-icons-imagine vtop"></i>
					</div>
				</li>
				<li>
					<div class="text-center">
						<label class="numbers-kids">176.018</label>
						<h5 class="title-small stats-numbers-title">Estudiantes</h5>
						<i class="mdi mdi-school terpel-stats-icons-share vtop"></i>
					</div>
				</li>
			</ul>
		</div>
	</div>
</section> --}}
