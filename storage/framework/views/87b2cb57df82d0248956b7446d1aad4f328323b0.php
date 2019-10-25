<?php $__env->startSection('content'); ?>
	<p>
		El día <?php echo e(date('d')); ?> de <?php echo e($_month_current); ?> el emprendedor <?php echo e($_buyer); ?> revisó los entregables del servicio <?php echo e($_product); ?>,
		por el valor de <?php echo e(number_format($_value_product, 2)); ?>, conforme a lo establecido en la guía de facturación usted recibirá en el mes de <?php echo e($_name_month); ?>

		la respuesta del resultado de revisión de entregables efectuados por ALDEA de iNNpulsa Colombia.
	</p>
	<p>
		Cordialmente

		Equipo ALDEA
	</p>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>