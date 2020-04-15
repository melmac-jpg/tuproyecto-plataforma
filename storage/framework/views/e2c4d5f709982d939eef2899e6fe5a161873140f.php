<?php $__env->startSection('content'); ?>
	<h2 class="center">DIAGNÓSTICO</h2>
	<img src="<?php echo e($graph); ?>" style="width: 710px; height: 300px; border: none">
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', ['title' => $title, 'type' => 'PDF'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>