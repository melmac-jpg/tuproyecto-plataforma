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
	</div>
</header>
