<?php $__env->startSection('content'); ?>
	<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">

		
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		
		<?php echo $__env->make('public.landing.institutions.sena.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		
        <?php echo $__env->make('public.landing.institutions.sena.banner', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

        <div id="main-land" class="main-section" data-stellar-offset-parent="true">
			
			<?php echo $__env->make('public.landing.institutions.sena.benefits', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

			
			<?php echo $__env->make('public.landing.institutions.sena.about', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

			
			<?php echo $__env->make('public.landing.institutions.sena.community', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

			
			<?php echo $__env->make('public.landing.institutions.sena.contact', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
        </div>

		
		<footer class="footer" id="footer-land">
			
			<div class="copyright-social-footer">
				<div class="row valign-middle">
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-left">
						<span>® 2019 Sena · &copy; <?php echo e($institution->nombre_institucion); ?> <?php echo e(date('Y')); ?><b> | todos los derechos reservados</b></span>
					</div>
					<div class="mobile-12 tablet-4 columns text-center">
						<?php echo HTML::image((isset($parameters['imagen_footer']) ? $parameters['imagen_footer'] : Config::get('tuproyecto.logo')), 'Logo', array('id' => 'logo-bottom-inst')); ?>

					</div>
					<div class="mobile-12 tablet-4 columns mobile-text-center tablet-text-right">
						<span><a href="#">Políticas de privacidad | Términos y condiciones</a></span>
					</div>
				</div>
			</div>
		</footer>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>