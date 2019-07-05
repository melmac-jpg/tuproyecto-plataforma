<?php $__env->startSection('content'); ?>
	<p>
		<span><?php echo e(Lang::get('project.mail.group.project.body')); ?> <a href="<?php echo e($_inst_url.$url_nickname); ?>" target="_blank"><?php echo e($nombre_usuario); ?></a></span>
		<br/><span><?php echo $invitation; ?></span>	
		<br/><span><?php echo e($rol); ?></span>
		<br/><span><?php echo e($confirm); ?></span>
		
		<p style="text-align:center">
			<a href="<?php echo e($_inst_url.$_url_confirm); ?>" target="_blank" 
				style="display:inline-block; background-color:<?php echo e($_inst_color); ?>; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
				Confirmar
			</a>
		</p>	
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>