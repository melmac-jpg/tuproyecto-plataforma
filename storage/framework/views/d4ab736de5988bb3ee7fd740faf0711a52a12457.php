<?php $__env->startSection('content'); ?>
	<div>
		<p style="text-align:center">Bienvenido</p>
		<p><span><?php echo e(trans('user.mail.welcome')); ?></span></p>
		<p align="justify"><span><?php echo $body; ?></span></p>

		<?php echo $__env->make('emails.calltoaction', ['label' => trans('app.confirm.mail.confirm'), 'action' => $_inst_url.$_url_action, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>