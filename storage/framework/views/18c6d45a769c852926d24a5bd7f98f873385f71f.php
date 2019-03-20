<?php $__env->startSection('content'); ?>

	<section id="evaluation-project-wrapper">

		<section id="evaluation-project-content" class="evaluation-project-content clearfix">
			
			<?php echo $__env->yieldContent('evaluator.content'); ?>
		</section>

	</section>

	
	<?php echo $__env->make('core.evaluator.form.templates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	
	<?php echo $__env->make('public.surveytemplates', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	
	<script type="text/template" id="return-evaluation-confirm-tpl">
		<p>¿Esta seguro de que quiere devolver este proyecto? Tenga en cuenta que si devuelve este proyecto quedara bloqueado por 3 meses a partir de su aceptación, el usuario sera notificado de esta acción una ves confirmada.</p>
	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>