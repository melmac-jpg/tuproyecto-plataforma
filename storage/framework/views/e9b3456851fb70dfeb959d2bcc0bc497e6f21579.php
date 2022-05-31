<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		<!-- Cordialmente te informamos que tu solicitud realizada al mentor <?php echo e($_requesting); ?> ha sido aceptada para iniciar el proceso de acompañamiento. -->

		<!--<?php echo e(transtp('mentoring.processFinisihed', ['requesting' => $_requesting, 'tituloMentoria' => $_title_mentoring])); ?>-->
		Tu Mentor <?php echo e($_requesting); ?> ha finalizado la sesión de mentoria 
		<b>#<?php echo e($_sessionID); ?></b> <?php echo e($_title_mentoring); ?>, 
		ingresa al siguiente link para validar y aceptar lo realizado.
	</p>
	<ul>
		<li>Fecha y hora programada para la sesión: <b><?php echo e($_dateAndHour); ?></b></li>
		<li>Duracion registrada por el mentor: <b><?php echo e($_duration_mentoring); ?></b></li>
		<li>Descripcion de la sesión: <b><?php echo e($_description_mentoring); ?></b></li>
		<li>Codigo de la sesión: <b>#<?php echo e($_sessionID); ?></b></li>
	</ul>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Ir a procesos de mentoria', 'action' => $_url_action, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>