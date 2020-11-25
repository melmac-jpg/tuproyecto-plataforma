<?php $__env->startSection('content'); ?>
	<p>
		<p style="text-align:center">
			<?php echo transtp('mentoring.emails.evaluation.mentor.bodyMentorEvaluation', [ 'emprendedor' => $_emprendedor ]); ?>

		</p>
		<p style="text-align:center">
            <b> <?php echo e($_commentary); ?> - <?php echo e($_type_commentary); ?> </b>
		</p>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>