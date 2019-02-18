<?php $__env->startSection('content'); ?>
	<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">

		
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		
		<?php echo $__env->make('public.landing.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		
		<section id="sacudete-banner" data-stellar-offset-parent="true">
			<figure class="content-image-banner" data-stellar-background-ratio="0">
				<div class="row">
					<div class="small-12 tablet-10 medium-centered columns text-center">
						<img class="fondo-emprender-logo" src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/sacudete/sacudete-logo-banner.png" alt="">
						<h1 class="banner-title-1 white-text">Salud, cultura, deporte, tecnología y emprendimiento.</h1>
						<h4 class="banner-text white-text paragraph-hpadding-both title-small">Los SACUDETE son centros para inspirar y potenciar talentos jóvenes para construir construir país de la mano de todos para el desarrollo y la productividad.</h4>
					</div>
				</div>
			</figure>
		</section>

		
		<div id="main-land" class="main-section" data-stellar-offset-parent="true">

			
			<section id="sacudete-about" data-stellar-background-ratio="0.5">
				<div class="row">
					<div class="mobile-12 tablet-12 medium-5 columns">
						<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/landing/sacudete/sacudete-about-img.jpg" alt="">
					</div>
					<div class="mobile-12 tablet-12 medium-7 columns">
						<h3 class="title-medium about-title">Crearemos 1.400 centros SACUDETE. Salud, cultura, deporte, tecnología y emprendimiento</h3>
						<p class="text-paragraph-normal">Crearemos 1.400 centros SACUDETE (salud, cultura, deporte, tecnología y emprendimiento) como puntos de encuentro para jóvenes, en los cuales buscaremos crecer y consolidar las habilidades base, para participar de los beneficios de la Economía Naranja. A la vez que se construye ciudadanía y se previenen situaciones de embarazo adolescente, pandillas y vandalismo, entre otras.</p>
					</div>
				</div>
			</section>

			
			<?php if(isset($articles) && count($articles) > 0): ?>
				<section id="news-land" class="section-land news-land block-vpadding-both" data-stellar-background-ratio="0.5">
					
						<div class="row">
					        <div class="small-12 columns">
					            <h2 id="title-section" class="title-section-land">
					            	Inspírate
					           	</h2>
					        </div>
					    </div>
					
					<div class="row">
						<div class="mobile-12 columns">
							<div class="content-data-list">
								<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-4 large-block-grid-5 slick-news slick-browse browse-list-mask list-news-land">
									<?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<li class="item-news item-carousel">
											<div class="item-wrap-list radius news-item-land">
												<div class="top-item-list news-image-land no-border">
													<a href="<?php echo e(URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido))); ?>" title="<?php echo e($article->nombre_contenido); ?>" class="item-thumb">
														<?php echo HTML::image($article->imagen_contenido, $article->nombre_contenido); ?>

													</a>
												</div>
												<div class="content-item-list news-description-land">
													<h5 class="news-item-title ellipsis">
														<a class="news-title-anchor-land" href="<?php echo e(URL::route('blog.categoria.articulo', array($article->url_tipo_contenido, $article->url_contenido))); ?>" title="<?php echo e($article->nombre_contenido); ?>"><?php echo e($article->nombre_contenido); ?></a>
													</h5>
												</div>
												<div class="bottom-item-list">
													<span class="gray-base-text thin-text news-bottom-land"><em><?php echo e($article->fecha_contenido); ?></em></span>
												</div>
											</div>
										</li>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
						</div>
					</div>
				</section>
			<?php endif; ?>

			
			<?php if(isset($programs) && count($programs) > 0): ?>
				<section id="programs-land" class="section-land programs-land block-vpadding-both" data-stellar-background-ratio="0.5">
					<?php if(isset($parameters['title_convocatorias']) && $parameters['title_convocatorias']): ?>
						<div class="row">
							<div class="small-12 columns">
								<div class="strip-title-white">
									<h2 class="title-section-land">Fondo emprender</h2>
								</div>
							</div>
						</div>
					<?php endif; ?>

					<div class="row">
						<div class="mobile-12 columns">
							<div class="content-data-list">
								<ul class="mobile-block-grid-1 small-block-grid-2 tablet-block-grid-5 large-block-grid-6 slick-programs slick-browse browse-list-mask list-programs-land">
									<?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<li class="item-programs item-carousel">
											<div class="item-wrap-list radius programs-item-land text-center clearfix">
												<h5 class="text-left programs-call-category-title"><?php echo e($program->nombre_convocatoria); ?></h5>
												<h3 class="programs-title text-left">
													<a href="" class="title-small programs-title-anchor-land">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</a>
												</h3>
												<h6 class="text-left programs-call-date">Inicio: <b>Julio 22 de 2016</b></h6>
												<h6 class="text-left programs-call-date">Cierre: <b>Agosto 28 de 2016</b></h6>
												<a href="http://premioalainnovacion.innpulsa.com.co/convocatoria?category=1" class="button button-inst-secondary medium left radius btn-lowerc view-programs-cta">ver más</a>
											</div>
										</li>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</ul>
							</div>
						</div>
					</div>
				</section>
			<?php endif; ?>

			
			<?php echo $__env->make('public.landing.partners', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		</div>

		
		<footer class="footer" id="footer-land">
			
			<?php echo $__env->make('public.landing.sitemap', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			
			<div class="copyright-social-footer">
				<div class="row valign-middle">
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-left">
						<span class="inst-copyright">Todo el contenido &copy; <?php echo e($institution->nombre_institucion); ?> <?php echo e(date('Y')); ?></span>
					</div>
					<div class="mobile-12 tablet-4 columns text-center">
						<?php echo HTML::image((isset($parameters['imagen_footer']) ? $parameters['imagen_footer'] : Config::get('tuproyecto.logo')), 'Logo', array('id' => 'logo-bottom-inst')); ?>

					</div>
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-right">
						<ul class="list-social-footer text-small-right text-mobile-center">
							<li>
								<a href="<?php echo e(Cookie::get('_inst_facebook', Config::get('tuproyecto.social_facebook'))); ?>" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-facebook"></i>
								</a>
							</li>
							<li>
								<a href="<?php echo e(Cookie::get('_inst_twitter', Config::get('tuproyecto.social_twitter'))); ?>" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-twitter"></i>
								</a>
							</li>
							<li>
								<a href="<?php echo e(Cookie::get('_inst_youtube', Config::get('tuproyecto.social_youtube'))); ?>" target="_blank" class="icon-circle small icon-18 footer-social-icons">
									<i class="mdi mdi-youtube-play"></i>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</footer>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>