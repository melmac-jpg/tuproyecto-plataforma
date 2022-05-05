<?php $__env->startSection('content'); ?>
 
	<p style="text-align:center">
		<span><?php echo e(Lang::get('event.mail.participate.body', ['institucion'=>$_inst_name,'event' => $_event_name])); ?></span>
	</p>
	<p style="text-align:center">
		<a href="<?php echo e($_url_action); ?>" target="_blank"
			style="display:inline-block; background-color:<?php echo e($_inst_color); ?>; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
			Ver Evento
		</a>
	</p>

	<p><b>Fecha:</b> <?php echo e($_event_date); ?></p>
	<p><b>Lugar:</b> <?php echo e($_event_place); ?></p>
	<p><b>Hora:</b> <?php echo e($_event_hour); ?></p>
		
	<?php if($_url_meet): ?>
		<p style="text-align:center">
			<?php echo e(transtp('event.textMeet')); ?><br><br>
			<a href="<?php echo e($_url_meet); ?>" target="_blank"
			style="display:inline-block; background-color:<?php echo e($_inst_color); ?>; color:#FFFFFF; padding:15px 10px; text-align:center; text-decoration:none">
				Ir a la reunion
			</a>
		</p>
	<?php endif; ?>
 
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>