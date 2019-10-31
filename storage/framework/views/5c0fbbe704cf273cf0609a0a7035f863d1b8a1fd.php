<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		<?php echo e($_seller); ?> ha aceptado tú oferta por el servico <?php echo e($_product); ?>, procede a completar tú compra.
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Completar compra', 'action' => $_url_action, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>