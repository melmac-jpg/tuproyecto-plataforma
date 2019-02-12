<?php $__env->startSection('content'); ?>

	<section id="notification-wrapper">

		<section id="notification-content" class="notification-content">
			
			<?php echo $__env->yieldContent('notification.content'); ?>
		</section>

	</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>