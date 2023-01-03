<?php $__env->startSection('content'); ?>
	<p>
		<span><?php echo e(Lang::get('mentoring.mail.mentorconfirm.body.compensar', ['number_session' => $_sessionID])); ?>

		<a href="<?php echo e($_inst_url.$_url_user_action); ?>"><?php echo e($_name_user_action); ?></a>
		<br>
		<br>
		 	<?php echo e(Lang::get('mentoring.mail.body.time.start')); ?>

			<?php echo e($date_start); ?>

		<br>
		<br>
		 	<?php echo e(Lang::get('mentoring.mail.body.time.end')); ?>

			<?php echo e($date_end); ?>

		<br>
		<br>
			<?php echo e(Lang::get('mentoring.mail.body.time.zone')); ?>

		<br>
		<br>
		<?php echo e(Lang::get('mentoring.mail.body.site')); ?>

		<a href="<?php echo e($_lugar_evento); ?>" target="_blank" class="text-skyblue upper-text text-lg normal-text">Da click aquí</a>
		<br>
		<br>
		<?php echo e(Lang::get('mentoring.mail.doubts.contact')); ?>

		<br>
		<p style="text-align:justify">
			<?php echo e($_contactEmail); ?>

		</p>
		<br>
		
	</p>
	
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>