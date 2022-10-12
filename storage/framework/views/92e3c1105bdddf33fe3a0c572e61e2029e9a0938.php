<?php $__env->startSection('content'); ?>
	<p style="text-align:justify">
        <?php echo e($_text1); ?>

	</p>
    <p style="text-align:justify">
        <?php echo e($_text2); ?>

	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>