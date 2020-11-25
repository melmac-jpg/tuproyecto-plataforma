<?php $__env->startSection('content'); ?>
	<p>
		<a href="<?php echo e($_inst_url.$_url_user_action); ?>"><?php echo e($_name_user_action); ?></a>
		<span><?php echo e(Lang::get('mentoring.mail.request.body')); ?>

		<br>
		 	<?php echo e(Lang::get('mentoring.mail.body.time.start')); ?>

			<?php echo e($date_start); ?>

		<br>
		 	<?php echo e(Lang::get('mentoring.mail.body.time.end')); ?>

			<?php echo e($date_end); ?>

		<br>
			<?php echo e(Lang::get('mentoring.mail.body.time.zone')); ?>

		<br>
			<?php echo e(Lang::get('mentoring.mail.body.site')); ?>

		  	<?php echo e($lugar_evento); ?>

		<br>
		  	<?php echo e(Lang::get('mentoring.mail.body.request.description')); ?>

		  	<?php echo e($descripcion_mentoria); ?>

		<br>
	  		<?php if(count($objetivos_mentoria) > 0): ?>
			  	<?php echo e(Lang::get('mentoring.mail.body.request.objective')); ?>

		  		<ul class="attached-list-theme">
					<?php $__currentLoopData = $objetivos_mentoria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $objetivo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			  			<li><?php echo e($objetivo->descripcion_objetivo_mentoria); ?></li>
			  		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		  		</ul>
			<?php endif; ?>
		</span>
		<br/>
		<?php echo e(Lang::get('mentoring.mail.request.confirm')); ?>

		<p><a href="<?php echo e($_inst_url.$_url_user_action_owner); ?>"><?php echo e(Lang::get('mentoring.mail.request.view')); ?></a></p>
		<?php if($_url_survey): ?>;
			<br/>
			<?php echo e(Lang::get('mentoring.mail.request.survey')); ?>

			<p><a href="<?php echo e($_inst_url.$_url_survey_action); ?>"><?php echo e(Lang::get('mentoring.mail.request.viewsurvey')); ?></a></p>
		<?php endif; ?>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>