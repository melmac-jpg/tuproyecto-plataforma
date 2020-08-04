<header id="innpulsa-header" class="fixed header" data-magellan-expedition>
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
							<!--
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
							</li> -->
							<li class="item-list" data-magellan-arrival="innpulsa-successful-projects">
								<a href="https://emprendimientoinnpulsa.com/pagina/programas" style="color:#FFD535;">¿Cómo lo hacemos?</a>
							</li>
							<li class="item-list login">
								<a style="color:#FFD535 !important;" href="<?php echo e(route('login')); ?>">Iniciar Sesión</a>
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
