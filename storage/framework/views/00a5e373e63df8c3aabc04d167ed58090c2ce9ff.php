<?php $__env->startSection('content'); ?>
	<div>
		<p><span><?php echo e(Lang::get('user.mail.welcome')); ?></span></p>
		<p align="justify"><span><?php echo $change_password; ?></span></p>
		<p style="text-align:center">
			<a href="<?php echo e($_inst_url); ?>/password/remind" target="_blank" 
				style="display:inline-block; background-color:<?php echo e($_inst_color); ?>; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
				<?php echo e(Lang::get('reminders.change')); ?>

			</a>
		</p>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>