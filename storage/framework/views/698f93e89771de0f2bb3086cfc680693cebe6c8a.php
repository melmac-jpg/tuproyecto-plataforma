<?php $__env->startSection('content'); ?>
    <p> Prueba de texto PDF </p>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('reports.layout', ['title' => $title, 'type' => 'PDF'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>