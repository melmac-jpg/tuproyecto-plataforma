<?php $__env->startSection('content'); ?>
	<section id="help-wrapper" class="wrapper-help">
		<section id="help-content" class="help-content">
			
			<?php echo $__env->yieldContent('help.content'); ?>
		</section>
	</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>