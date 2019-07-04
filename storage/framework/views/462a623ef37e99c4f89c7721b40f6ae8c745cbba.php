<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		Tienes entregables por aprobar correspondientes al servicio <?php echo e($_project); ?> prestado por el asesor <?php echo e($_adviser); ?>.
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Revisa los entregables aquí', 'action' => "$_url_action", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>