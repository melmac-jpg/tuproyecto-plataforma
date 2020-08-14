<header id="innpulsa-header" class="fixed header" data-magellan-expedition>
<<<<<<< HEAD
	<div class="contain-top-bar sticky-top-menu">
		<nav class="top-bar" data-topbar role="navigation">
			<ul class="title-area">
				<li class="name">
					<h1 class="hide-for-medium-up">
						<a class="innpulsa-inst-logo" href="<?php echo e(App\RegistroSesion::getCommunityRoot()); ?>">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/innpulsa/landing-octubre-2018/innpulsa-logo-header.svg" alt="">
						</a>
					</h1>
				</li>
				<li class="toggle-topbar menu-icon"><a href="#"><span></span></a></li>
			</ul>
			<section class="left top-bar-section">
				<ul class="inline-list-grid no-spacing clearfix">
					<li class="innpulsa-inst-logo">
						<a href="<?php echo e(App\RegistroSesion::getCommunityRoot()); ?>">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/innpulsa/landing-octubre-2018/innpulsa-logo-header.svg" alt="">
						</a>
					</li>
					<li class="innpulsa-menu">
						<ul class="innpulsa-menu-list inline-list-grid no-spacing clearfix">
							<li class="item-list" data-magellan-arrival="innpulsa-team">
								<a href="#innpulsa-team">Equipo de trabajo</a>
							</li>
							<li class="item-list" data-magellan-arrival="innpulsa-about">
								<a href="#innpulsa-about">¿Qué es Aldea?</a>
							</li>
							<li class="item-list" data-magellan-arrival="retos-aldea">
								<a href="#retos-aldea">Conoce los retos</a>
							</li>
							<li class="item-list" data-magellan-arrival="innpulsa-stats">
								<a href="#innpulsa-stats">Impacto</a>
							</li>
							<li class="item-list" data-magellan-arrival="innpulsa-successful-projects">
								<a href="#innpulsa-successful-projects">Casos de éxito</a>
							</li>
							<li class="item-list login">
								<a href="<?php echo e(route('login')); ?>">Iniciar Sesión</a>
							</li>
						</ul>
					</li>
					<li class="right">
						<ul class="right singin-buttons-top-menu show-for-medium-up inline-list-grid valign-center">
							<?php if(Auth::check()): ?>
								<li class="no-warp">
									<a href="<?php echo e(route('convocatoria.index')); ?>">Programas</a>
								</li>
								<li>
						    		<a href="<?php echo e(App\RegistroSesion::getHelpDesk()); ?>" target="_blank" title="Ayuda rápida" class="has-icon-notify">
										<span class=""><i class="mdi mdi-help-circle mdi-24"></i></span>
									</a>
						    	</li>
							<?php else: ?>
								<li class="no-warp login">
									<a href="<?php echo e(route('login')); ?>">Iniciar Sesión</a>
								</li>

								<li class="no-warp help">
									<a href="<?php echo e(App\RegistroSesion::getHelpDesk()); ?>" target="_blank" title="Ayuda rápida" class="has-icon-notify">
										<span class=""><i class="mdi mdi-help-circle"></i></span>
									</a>
								</li>
							<?php endif; ?>
						</ul>
					</li>
				</ul>
			</section>
		</nav>
=======
	<div class="contain-top-bar">
		<div id="nav-initial">
			<div id="container-nav1" class="hide-for-mobile-only">
				<div class="row full-width" id="container-responsive-1">
					<div class="small-6 columns pdleft">
						<?php if(Auth::guest()): ?>
							<a href="http://ayuda.aldeainnpulsa.com/support/home">
								<i class="mdi mdi-help-circle-outline">
								</i>
							</a>
							<button class="radius">
								<a href="<?php echo e(URL::route('login')); ?>" title="Iniciar sesión" class="small icon-login-land">
									INICIAR SESIÓN
								</a>
							</button>
						<?php else: ?>
							<div id="container-icons">
								<a href="http://ayuda.aldeainnpulsa.com/support/home">
									<i class="mdi mdi-help-circle-outline">
									</i>
								</a>
								<a href="<?php echo e(URL::route('logout')); ?>" title="<?php echo e(Lang::get('app.logout')); ?>">
									<i class="mdi mdi-power"></i>
								</a>
							</div>
						<?php endif; ?>
					</div>
					<div class="small-6 columns">
						<button class="right radius btn-postulate"><a href="<?php echo e(URL::route('convocatoria.index')); ?>">!POSTÚLATE AHORA!</a></button>
					</div>
				</div>
			</div>
			<nav class="top-bar hide-for-mobile-only" data-topbar role="navigation">
				<div class="row" style="padding: 0px 140px;position:absolute;">
					<div class="small-4 large-4 columns">
						<a href="<?php echo e(App\RegistroSesion::getCommunityRoot()); ?>">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/innpulsa/landing-octubre-2018/innpulsa-logo-header.svg" style=" width: 126px;margin-left: 30px;" alt="">
						</a>
					</div>
					<div class="small-4 large-4 columns">
						<section class="top-bar-section center-block" style="width: 60px;">
							<!-- Right Nav Section -->
							<ul>
								<li class="has-dropdown">
									<a href="#" id="hamburger"><i class="mdi mdi-menu" style="color: white;font-size: 30px;"></i></a>
									<ul class="dropdown center-block" style="background: transparent;">
										<div id="contenedor" style="width: 330px;display: block;margin: auto;height: 320px;z-index: 1000;background: #0D2467;opacity: 0.8;overflow: hidden;margin: -6px -135px;">
											<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'programas'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">¿Cómo lo hacemos?</a></li>
											<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'locosemprendimiento'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">¡Locos por el emprendimiento!</a></li>
											<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'grandesarboles'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">De pequeñas plantas a ¡Grandes árboles!</a></li>
											<!-- <li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'inspirate'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">¡Inspírate!</a></li> -->
											<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'impacto'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">Nuestro impacto</a></li>
											<!-- <li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'dosisemprendimiento'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">Dosis de emprendimiento</a></li> -->
										</div>
									</ul>
								</li>
							</ul>
							<!-- Left Nav Section -->
						</section>
					</div>
					<div class="small-4 large-4 columns no-padding">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/innpulsa/nuevo+landing/mincomercio.jpg" class="right" style="width: 160px;margin-top: 15px;margin-right: 30px;" alt="">
					</div>
				</div>
			</nav>
			<nav class="top-bar show-for-mobile-only" data-topbar role="navigation">
				<ul class="title-area">
					<li class="name">
						<a href="<?php echo e(App\RegistroSesion::getCommunityRoot()); ?>">
							<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/innpulsa/landing-octubre-2018/innpulsa-logo-header.svg" style="width: 126px;margin: 8px;" alt="">
						</a>
					</li>
					<!-- Remove the class "menu-icon" to get rid of menu icon. Take out "Menu" to just have icon alone -->
					<li class="toggle-topbar menu-icon"><a href="#"><span></span></a></li>
				</ul>

				<section class="top-bar-section">
					<!-- Right Nav Section -->
					<ul class="right">
						<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'programas'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">¿Cómo lo hacemos?</a></li>
						<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'locosemprendimiento'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">¡Locos por el emprendimiento!</a></li>
						<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'grandesarboles'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">De pequeñas plantas a ¡Grandes árboles!</a></li>
					<!-- <li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'inspirate'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">¡Inspírate!</a></li> -->
						<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'impacto'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">Nuestro impacto</a></li>
					<!-- <li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(route('landingpage', ['category' => 'pagina', 'slug' => 'dosisemprendimiento'])); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">Dosis de emprendimiento</a></li> -->
						<?php if(Auth::guest()): ?>
						<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(URL::route('login')); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">INICIAR SESION <i class="mdi mdi-login"></i> </a></li>
						<?php else: ?>
						<li class="text-center" style="list-style: none;padding: 10px;"><a href="<?php echo e(URL::route('logout')); ?>" style="color: #FFD535;font-family: 'Montserrat Medium';font-weight: bold;font-size: 12px;">SALIR <i class="mdi mdi-logout"></i> </a></li>
						<?php endif; ?>
					</ul>
				</section>
			</nav>
		</div>
>>>>>>> e1be38e90c11f002578519b2165872102e6ae9b7
	</div>
</header>
<!-- ANUNCIO
<div class="row" id="anounciement-container">
	<div id="anounciement-landing">
		<h5 class="text-center">¡ANUNCIO IMPORTANTE!</h5>
		<p class="text-justify ">Aldea cumplió tres (3) años y tres (3) meses de operación continua en los que se han
			capitalizado conocimientos, logros y lecciones aprendidas. En este periodo de tiempo, se han logrado entregar
			más $17.800 millones de pesos para beneficiar un total de 590 emprendimientos de todas las regiones del país,
			los cuales han podido potenciar sus iniciativas con más de 1600 servicios prestados por una base de asesores
			especializados. Teniendo en cuenta lo anterior, INNPULSA COLOMBIA SUSPENDE EL RETO 1 del Programa ALDEA, por
			lo cual se hará una pausa en el proceso de inscripción de emprendedores al programa, con el propósito de
			renovar los procesos inherentes al desarrollo del Primer Reto ¡Conozcámonos!, buscando sofisticar y/o
			actualizar los modelos de identificación de emprendimientos y ofrecer una experiencia de mayor valor para los
			postulantes Por lo anterior, la convocatoria de Aldea se encuentra dirigida a emprendimientos de todo el país
			de la economía naranja que se enmarcan en la clasificación de las actividades económicas (Código CIIU)
			autorizadas por el DANE para este sector. Para conocerlas haz clic
			<strong><a href="https://innpulsacolombia.com/sites/default/files/anexo_8_-_ciiu_economia_naranja_actualizado_2.xlsx">AQUÍ.</a></strong>
			Adicionalmente, si tu emprendimiento se encuentra domiciliado en la ciudad de Bogotá bajo cualquier
			actividad económica, también podrás participar del proceso de inscripción.
		</p>
	</div>
</div>
-->
