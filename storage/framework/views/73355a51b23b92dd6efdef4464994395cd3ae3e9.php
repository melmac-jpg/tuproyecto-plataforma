<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		El empresario <?php echo e($_purchaser); ?> finalizó el servicio <?php echo e($_project); ?> del asesor <?php echo e($_seller); ?>.
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Revisa los entregables aquí', 'action' => "$_url_action", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>