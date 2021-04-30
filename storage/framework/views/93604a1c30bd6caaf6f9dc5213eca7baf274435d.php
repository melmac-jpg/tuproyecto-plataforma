<?php $__env->startSection('content'); ?>

	<div id="wrapper-land" class="login-alert-display wrapper-<?php echo e($institution->slug_institucion); ?>">
		
		<div data-alert class="alert-box-tp">
			<i class="icon-alert"></i>
			<span></span>
			<a href="#" class="close">&times;</a>
		</div>

		
		<?php echo $__env->make('public.landing.institutions.bwee.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

		
		<?php echo $__env->make('public.landing.institutions.bwee.banner', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>


		<div id="main-land" class="main-section" data-stellar-offset-parent="true">

			
			<?php echo $__env->make('public.landing.institutions.bwee.section1', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
			<?php echo $__env->make('public.landing.institutions.bwee.section2', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		</div>

		<footer class="footer" id="footer-land">

			
			<?php echo $__env->make('public.landing.institutions.bwee.footer', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		</footer>

	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.landing.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>