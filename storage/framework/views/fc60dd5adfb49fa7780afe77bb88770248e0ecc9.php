<?php $__env->startSection('content'); ?>
    <p> El emprendedor identificado con el N° de postulacion <b><?php echo e($_register); ?></b> bajo el nombre <b><?php echo e($_name); ?></b> acepto la carta de compromiso </p>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>