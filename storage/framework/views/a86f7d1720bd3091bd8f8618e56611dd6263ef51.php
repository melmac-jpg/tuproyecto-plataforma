<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		<?php echo e($_seller); ?> ha rechazado tú oferta por el servicio <?php echo e($_product); ?>.
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>