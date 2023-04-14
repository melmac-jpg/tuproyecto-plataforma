<?php $__env->startSection('content'); ?>

	<p>
        <span># Compra <?php echo e($_id_sale); ?></span>
        <br>
        <br>
		El día <?php echo e(date('d')); ?> de <?php echo e(date('m')); ?> del <?php echo e(date('Y')); ?> el vendedor <?php echo e($_name_seller); ?> envío los entregables para su revisión.
	</p>

	<p>Puedes ingresar al marketplace haciendo click en el siguiente botón: </p>
	<?php echo $__env->make('emails.calltoaction', ['label' => 'Ir al marketplace', 'action' => "$_inst_url$_go_marketplace", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	<p>
		Cordialmente
		<br/>
		Corporación Ruta N.
	</p>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>