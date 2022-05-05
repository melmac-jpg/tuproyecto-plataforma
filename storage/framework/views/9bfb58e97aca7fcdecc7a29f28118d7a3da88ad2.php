<?php $__env->startSection('content'); ?>
	<p style="text-align:justify">
		<span> <?php echo $comment; ?> </span>
	</p>

  
  <?php echo $__env->make('emails.calltoaction', ['label' => 'Ingresar', 'action' => 'https://comunidadpropace.com/convocatoria/test-de-zarit-2', 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>