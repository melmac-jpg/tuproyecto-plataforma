<?php $__env->startSection('content'); ?>

	<p><?php echo e(trans('passwords.mail.body')); ?></p>
	
	<?php echo $__env->make('emails.calltoaction', ['label' => trans('passwords.mail.view'), 'action' => "$_inst_url/password/reset/$token?email=$email", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>                
	<p><?php echo trans('passwords.mail.alert'); ?></p>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>