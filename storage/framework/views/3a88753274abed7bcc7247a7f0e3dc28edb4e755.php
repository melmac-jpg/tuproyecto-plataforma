<?php $__env->startSection('content'); ?>
	<p align="justify">
		<span><?php echo transtp('mail.body', ['nombre_convocatoria' => $_nombre_convocatoria]); ?></span>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>