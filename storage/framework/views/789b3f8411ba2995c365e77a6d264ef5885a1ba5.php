<?php if(isset($groupings) && count($groupings) > 0): ?>
	<?php $__currentLoopData = $groupings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<?php if(isset($questions[$group->codigo_grupo_pregunta_encuesta]) && $group->codigo_grupo_pregunta_encuesta != 633): ?>
			<?php echo $__env->make('emails.diagnosis.siinovapdf.questions_2', [
				'preguntas' => $questions[$group->codigo_grupo_pregunta_encuesta],
				'subpreguntas' => $subquestions
			], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<?php endif; ?>
	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>