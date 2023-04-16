<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		Información de la sesión finalizada.
	</p>
	<ul>
		<li># Mentoría: <b><?php echo e($_codigo_asesoria); ?></b></li>
		<li># Sesión: <b><?php echo e($_codigo_mentoria); ?></b></li>
		<li>Etapa: <b><?php echo e($_fase); ?></b></li>
		<li>Nombre mentor: <b><?php echo e($_nombre_usuario_mentor); ?></b></li>
		<li>Nombre emprendedor: <b><?php echo e($_nombre_usuario_emprendedor); ?></b></li>
		<li>Nombre emprendimiento: <b><?php echo e($_nombre_emprendimiento); ?></b></li>

		<li>Fecha de aceptación de la sesión: <b><?php echo e($_fecha_aceptacion); ?></b></li>
	</ul>
	<p>Categorías sugeridas:</p>
	<ul>
		<?php $__currentLoopData = $_categorias_sugeridas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			<li><?php echo e($categoria); ?></li>
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	</ul>
	<p style="text-align: center">
		<a
			href="https://admincvs.rutan.co/convocatoria/634"
			target="_blank"
			type="button"
			class="button small sky-blue btn-shadow radius expand btn-clean-margin"
		>
			ASIGNAR VOUCHER
		</a>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>