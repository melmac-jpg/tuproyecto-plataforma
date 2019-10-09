<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		<?php echo e($_seller); ?> ha generado un acuerdo de negociación por el servicio <?php echo e($_product); ?>.
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Revísalo aquí', 'action' => $_url_action, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>