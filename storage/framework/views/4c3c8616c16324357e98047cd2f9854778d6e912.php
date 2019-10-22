<?php $__env->startSection('content'); ?>
	<p>
		Una vez realizada la revisión a los entregables correspondientes al servicio <?php echo e($_project); ?> por parte de <?php echo e($_purchaser); ?>, nos permitimos informar que estos no cumplen con lo definido en el acuerdo de negociación, por lo cual es preciso que se ajuste lo siguiente:
	</p>
	<p>
		<strong><?php echo e($_comment); ?></strong>
	</p>
	<p>
		Por favor realizar los ajustes sugeridos por el emprendedor, modificando la información en la plataforma en los tiempos establecidos por el equipo de iNNpulsa Colombia.
	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Ajusta tus entregables aquí', 'action' => "$_url_action", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>