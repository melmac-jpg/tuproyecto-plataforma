<?php $__env->startSection('content'); ?>
	<p style="text-align:center">

		<!-- <?php echo e(transtp('mentoring.processAccept', ['requesting' => $_requesting, 'tituloMentoria' => $_title_mentoring])); ?> -->
		El emprendedor <b><?php echo e($_requesting); ?></b> aceptó lo realizado en la sesión <b><?php echo e($_title_mentoring); ?></b> Cod. <b><?php echo e($_codigo_mentoria); ?></b>.
		
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Ir a procesos de mentoria', 'action' => $_url_action, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>