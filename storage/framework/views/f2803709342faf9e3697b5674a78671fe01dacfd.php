<?php $__env->startSection('content'); ?>
	<section id="survey-wrapper">
		<section id="survey-content" class="survey-content">
			
		</section>
		<?php echo $__env->yieldContent('survey.content'); ?>
	</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>