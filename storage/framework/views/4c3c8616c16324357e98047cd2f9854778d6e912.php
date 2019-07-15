<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		El empresario <?php echo e($_purchaser); ?> rechazo los entregables de <?php echo e($_project); ?> debido a que <?php echo e($_comment); ?>.
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Carga los entregables aquí', 'action' => "$_url_action", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>