<?php $__env->startSection('content'); ?>
  <p># Evaluación: <?php echo $_id_eval_result ?></p>
  <p>Fecha emisión: <?php echo date('d-m-Y') ?></p>
  <p>Descarga el reporte para ver el diganóstico obtenido.</p>
  <?php echo $__env->make('emails.calltoaction', [
                                    'label' => 'Descargar',
                                    'action' => "$_fileurl",
                                    'color' => $_inst_color
                                    ], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>