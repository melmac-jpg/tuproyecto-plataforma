<?php $__env->startSection('content'); ?>
	<p align="justify">
		<span><?php echo Lang::get('innpulsa.mail.body'); ?></span>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>