<?php $__env->startSection('content'); ?>
    <?php echo transtp('learn.certificate.to'); ?>

    <div class="name-user">
        <?php echo e($userName); ?>

    </div>
    <?php echo transtp('learn.certificate.subject'); ?>

    <br><br><br>
    <div class="title-course">
        <b><?php echo e($course); ?></b>
    </div>
    <br><br>
    <hr  style="border: 1px solid black; width: 50%; margin-top: 25%">
    <div class="firm">
        <?php echo e(transtp('learn.certificate.nameFirm')); ?> <br>
        <?php echo e(transtp('learn.certificate.occupationFirm')); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('reports.layout-certificate', ['title' => $title, 'type' => 'PDF'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>