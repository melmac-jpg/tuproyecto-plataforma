<?php $__env->startSection('content'); ?>
	<p>
		<span><?php echo e(Lang::get('mentoring.mail.mentorconfirm.body')); ?>

		<a href="<?php echo e($_inst_url.$_url_user_action); ?>"><?php echo e($_name_user_action); ?></a>
		<br>
		 	<?php echo e(Lang::get('mentoring.mail.body.time.start')); ?>

			<?php echo e($date_start); ?>

		<br>
		 	<?php echo e(Lang::get('mentoring.mail.body.time.end')); ?>

			<?php echo e($date_end); ?>

		<br>
			<?php echo e(Lang::get('mentoring.mail.body.time.zone')); ?>

		<br>
		<?php if(isset($lugar_evento) && !empty($lugar_evento)): ?>
		<?php echo e(Lang::get('mentoring.mail.body.site')); ?>

			  <?php echo e($lugar_evento); ?>

		<?php else: ?>
		<?php echo e(Lang::get('mentoring.mail.body.site')); ?>

				virtual
		<?php endif; ?>
		<br>
	</p>
	<?php if(isset($_url) && !empty($_url)): ?>
		<p style="text-align:justify">
			Se agendó una reunión, puedes ingresar mediante el siguiente link:
		</p>
		<?php echo $__env->make('emails.calltoaction', ['label' => (isset($label_action) ? $label_action : 'Conectarse'), 'action' => "$_url", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>