<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		Cordialmente te informamos que tu solicitud realizada al mentor <?php echo e($_requesting); ?> de a cuerdo a su criterio de evaluacion no ha sido aceptada. Te invitamos a consultar otros Mentores para dar continuidad a tu proceso de acompañamiento.
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Revisa aquí', 'action' => $_url_action, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>