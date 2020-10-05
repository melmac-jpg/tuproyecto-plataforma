<?php $__env->startSection('content'); ?>
	<p align="justify">
		<span>Tu puntaje obtenido en esta encuesta fue de <b> <?php echo e($_score); ?> </b></span>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>