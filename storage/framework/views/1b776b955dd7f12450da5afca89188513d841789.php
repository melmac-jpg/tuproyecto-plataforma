<?php $__env->startSection('content'); ?>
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
	<?php if(isset($oportunidades) && !empty($oportunidades)): ?>
		<h2 class="center">OPORTUNIDADES</h2>
		<h2>Cursos recomendados</h2>
		<p class="justify">Te invitamos a desarrollar los siguientes cursos para que fortalezcas tu negocio en las áreas identificadas en la sección de Diagnóstico.</p>
		<br>
		<table style="width: 100%">
			<?php $__currentLoopData = $oportunidades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<tr>
					<td>
						<img src="<?php echo e($value->imagen_convocatoria); ?>" style="width: 180px; height: 130px"></img>
					</td>
					<td>
						<h3><?php echo e($value->nombre_convocatoria); ?></h3>
						<?php if($value->descripcion_convocatoria): ?>
							<p class="justify"> <?php echo $value->descripcion_convocatoria; ?> </p>
						<?php else: ?>
							''
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		</table>
		<?php else: ?>
		<h2 class="center">OPORTUNIDADES</h2>
		<p class="justify">No encontramos ningún programa que coincida con el resultado del diagnostico.</p>
		<br>
	<?php endif; ?>
	<div class="page_break"></div>
	<h2 class="center"><?php echo e($survey->nombre_encuesta); ?></h2>
	<?php echo $__env->make('reports.form.form', compact('survey', 'groupings', 'questions', 'subquestions'), array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', ['title' => $title, 'type' => 'PDF'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>