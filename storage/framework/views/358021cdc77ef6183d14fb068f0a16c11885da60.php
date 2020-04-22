<?php $__env->startSection('content'); ?>
<p>El registro en la convocatoria <b><?php echo e($program_name); ?></b> ha finalizado exitosamente.</p>
<b>Sus datos de aplicación son:</b>
<ul>
    <li>Número de aplicación: <?php echo e($program_aplication_number); ?></li>
    <li>Fecha de aplicación: <?php echo e($program_aplication_date); ?></li>
	<li>Proyecto postulado: <?php echo e($nombre_aplicante); ?></li>
</ul>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>