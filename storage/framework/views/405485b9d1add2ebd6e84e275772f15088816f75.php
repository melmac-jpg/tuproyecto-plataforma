<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		Información de la sesión finalizada.
	</p>
	<ul>
		<li># Mentoría: <b><?php echo e($_codigo_asesoria); ?></b></li>
		<li># Sesión: <b><?php echo e($_codigo_mentoria); ?></b></li>
		<li>Fecha de aceptación de la sesión: <b><?php echo e($_fecha_aceptacion); ?></b></li>
	</ul>
	<p>Categorías sugeridas:</p>
	<ul>
		<?php $__currentLoopData = $_categorias_sugeridas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			<li><?php echo e($categoria); ?></li>
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	</ul>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>