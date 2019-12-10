<?php $__env->startSection('content'); ?>

		<center>
			<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/cenisoft/Logo+SENA.png" style="width: 10%">
			<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/cenisoft/logo_sennova_ok_571a3aec16831.png" class="img-log-extra">
			<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/cenisoft/CPC.png" class="img-log-extra">
			<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/cenisoft/Logo+Fedesoft+Alta.png" class="img-log-extra">
		</center>

	<?php if(isset($proyect->imagen_usuario) && !is_null($proyect->imagen_usuario) && !empty($proyect->imagen_usuario)): ?>
		<center>
			<img src="<?php echo e($proyect->imagen_usuario); ?>" class="img-user">
		</center>
	<?php endif; ?>
	<p class="justify"><?php echo e($proyect->biografia_usuario); ?></p>
	<h3><strong>Industria:</strong> <?php echo e($proyect->nombre_categoria_proyecto); ?></h3>
	<?php if( $proyect->nombre_ciudad != '' ): ?>
		<h3><?php echo e($proyect->nombre_ciudad); ?>, <?php echo e($proyect->distrito_ciudad); ?> </h3>
	<?php endif; ?>
	<h2><strong>Creador:</strong></h2>
	<span><?php echo e($proyect->nombre_founder); ?></span><br>
	<span><?php echo e($proyect->ciudad_founder); ?>, <?php echo e($proyect->distrito_ciudad_founder); ?></span>
	<div class="page_break"></div>
	<h2 class="center">DIAGNÓSTICO</h2>
	<img src="<?php echo e($graph); ?>" style="width: 710px; height: 300px; border: none">
	<br><br>
	<p class="justify"><?php echo $report->data_general->texto_respuesta; ?></p>
	<div class="page_break"></div>
	<h2 class="center"><?php echo e($survey->nombre_encuesta); ?></h2>
	<?php echo $__env->make('reports.form.form', compact('survey', 'groupings', 'questions', 'subquestions'), array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', ['title' => $title, 'type' => 'PDF'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>