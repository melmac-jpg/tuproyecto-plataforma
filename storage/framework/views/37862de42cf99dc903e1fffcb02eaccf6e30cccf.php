<?php $__env->startSection('content'); ?>
	<p align="justify">
		<p>Gracias por hacer parte del programa de formación a cuidadores.</p>
		<p>Usted ha finalizado la evaluación <b> <?php echo e($_survey); ?> </b> y obtuvo una puntuación total de <b> <?php echo e($_score); ?> </b> </p>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>