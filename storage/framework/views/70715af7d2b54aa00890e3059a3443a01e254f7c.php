<?php $__env->startSection('content'); ?>
	<p>
		<p style="text-align:center">
			<?php echo transtp('mentoring.emails.evaluation.mentor.bodyMentorEvaluation', [ 'usuario' => $_usuario, 'recomendacion_mentor' => $_commentary ]); ?>

		</p>
		<p style="text-align:center">
            
			<?php echo e(Lang::get('mentoring.mail.doubts.contact', ['email' => 'fomentoempresarial@compensar.com'])); ?>

		</p>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>