<?php $__env->startSection('survey.content'); ?>
	<?php echo $__env->make('public.surveytemplates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core.survey.survey', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>