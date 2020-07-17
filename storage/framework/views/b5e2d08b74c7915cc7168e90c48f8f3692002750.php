<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		<?php echo e(transtp('mentoring.emails.notification', ['mentored' => $_requesting, 'entity' => $_entity])); ?>

	</p>
	<p style="text-align:center"><?php echo e($_desc); ?> </p>
	<p style="text-align:center">Si deseas aceptar esta solicitud has click en el siguiente botón.</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Aceptar solicitud', 'action' => $_url_action, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	<p style="text-align:center">Si deseas rechazar esta solicitud has click en el siguiente botón. </p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Rechazar solicitud', 'action' => $_url_action_refuse, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>