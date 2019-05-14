<?php $__env->startSection('content'); ?>

	<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">
		
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		<?php if($modules->where('codigo_modulo', App\Modulo::getModule('header'))->first() instanceof App\VisibilidadInstitucion): ?>
			
			<?php echo $__env->make('public.landing.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php endif; ?>

		<?php if($modules->where('codigo_modulo', App\Modulo::getModule('banner'))->first() instanceof App\VisibilidadInstitucion): ?>
			<div id="banner-land-top">
				<?php if($institution->carrousel_institucion): ?>
	 				<figure class="slick-slider-banner">
						<?php $__currentLoopData = $images_carrusel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imagen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<div class="wrap-img-slider">
								<img src="<?php echo e($imagen->direccion_adjunto); ?>" alt="<?php echo e($imagen->nombre_adjunto); ?>">
							</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</figure>
				<?php else: ?>
					<figure class="content-image-banner" <?php echo (isset($parameters['parallax_banner']) && $parameters['parallax_banner'] ? 'data-stellar-background-ratio="0.5"' : ''); ?>>
					</figure>
				<?php endif; ?>

				<div class="content-banner">
					<div class="row">
						<div class="mobile-12 medium-11 medium-centered columns">
							<div class="text-content-banner panel-content radius text-center">
								<div class="text-banner text-center"><?php echo (isset($parameters['text_banner']) ? $parameters['text_banner'] : ''); ?></div>
							</div>
						</div>
					</div>
				</div>

				<?php if($institution->video_institucion && !$institution->carrousel_institucion): ?>
					<a href="#" data-reveal-id="modal-video-landing" class="play-video-land">
						<i class="icon-play-land mdi mdi-play-circle"></i>
						<span>Ver video</span>
					</a>
					<div id="modal-video-landing" class="reveal-modal-ground full clearfix" data-reveal>
						
						<div class="content-modal">
							<div id="container-video-land" class="flex-player full-player">
								<video id="player-video-landing" class="" controls preload="auto" showinfo="0" width="640" height="264">
									<source type="video/youtube" src="<?php echo e($institution->video_institucion); ?>" />
									<object class="" width="640" height="264" type="application/x-shockwave-flash"
										data="<?php echo asset('js/vendor/flashmediaelement.swf'); ?>">
										<param name="movie" value="<?php echo asset('js/vendor/flashmediaelement.swf'); ?>" />
										<param name="allowfullscreen" value="true" />
										<param name="allowScriptAccess" value="always">
										<param name="allowNetworking" value="all">
										<param name="wmode" value="opaque">
										<param name="bgcolor" value="#000000">
										<param name="flashvars" value="" />

										
									</object>
								</video>
							</div>
						</div>
						<a class="close content-close close-reveal-modal">&#215;</a>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div id="main-land" class="main-section" data-stellar-offset-parent="true">
			<?php if(isset($modules)): ?>
				<?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<?php if($module->name == 'cifras'): ?>
						<?php echo $__env->make('public.landing.statistics', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php elseif($module->name == 'entidades'): ?>
						<?php echo $__env->make('public.landing.projects', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php elseif($module->name == 'beneficios'): ?>
						<?php echo $__env->make('public.landing.advantage', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php elseif($module->name == 'aliados'): ?>
						<?php echo $__env->make('public.landing.partners', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php elseif($module->name == 'blog'): ?>
						<?php echo $__env->make('public.landing.news', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php elseif($module->name == 'eventos'): ?>
						<?php echo $__env->make('public.landing.events', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php elseif($module->name == 'convocatorias'): ?>
						<?php echo $__env->make('public.landing.programs', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					<?php elseif($module->bloque_texto_modulo == true): ?>
						<?php echo (isset($parameters["text_{$module->name}"]) ? $parameters["text_{$module->name}"] : ''); ?>

					<?php endif; ?>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			<?php endif; ?>
			
		</div>

		
		<footer class="footer" id="footer-land">
			<?php if($modules->where('codigo_modulo', App\Modulo::getModule('sitemap'))->first() instanceof App\VisibilidadInstitucion): ?>
				
				<?php echo $__env->make('public.landing.sitemap', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			<?php endif; ?>
			
			<?php echo $__env->make('public.landing.footer', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		</footer>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>