<?php $__env->startSection('content'); ?>
	<p style="text-align:justify">
		<span> Buenas tardes a continuación puede ingresar a desarrollar el programa <b><?php echo e($program_name); ?></b>.</span>

	</p>

  <?php echo $__env->make('emails.calltoaction', ['label' => 'Ingresar', 'action' => $_inst_url.'/aprende/cursos', 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>