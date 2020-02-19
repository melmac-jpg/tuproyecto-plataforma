<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		Un empresario realizó una oferta por tú servicio.
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Revisa su oferta aquí', 'action' => "$_url_action", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>