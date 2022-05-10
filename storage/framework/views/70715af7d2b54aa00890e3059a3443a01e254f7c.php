<?php $__env->startSection('content'); ?>
	<p>
		<p style="text-align:center">
<<<<<<< HEAD
			<?php echo transtp('mentoring.emails.evaluation.mentor.bodyMentorEvaluation', [ 'mentor' => $_mentor ]); ?>
=======
			<?php echo transtp('mentoring.emails.evaluation.mentor.bodyMentorEvaluation', [ 'usuario' => $_usuario ]); ?>
>>>>>>> master

		</p>
		<p style="text-align:center">
            <b> <?php echo e($_commentary); ?> - <?php echo e($_type_commentary); ?> </b>
		</p>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>