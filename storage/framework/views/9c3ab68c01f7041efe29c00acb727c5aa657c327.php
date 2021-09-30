<?php $__env->startSection('content'); ?>
	<p>
		<h1><?php echo transtp('marketplace.purchase.mail.infoPurchase'); ?><h1>
		<br>
			<a href="<?php echo e($_url_product); ?>" target="_blank">
				<img src="<?php echo e($_image_product); ?>" alt="" style=" width: 70px; height: 70px;"/>
			</a>
		<br>
		 	<h4 class="clean-header sky-blue-text"><?php echo e($_name_product); ?></h4>
		<?php if(isset($_product_unit) && $_product_unit > 0): ?>
		<br>
			<span class="light-text text-md">Cantidad: </span>
			<span class="dark-text text-lg"><?php echo e($_product_unit); ?></span>
		<?php endif; ?>
		<br>
			<span class="dark-text text-lg">$ <?php echo e($_total_value_purchase); ?></span>
		<br>
		<h3 class="clean-header sky-blue-text">Pago</h3>
		<span class="dark-text text-lg"><?php echo e($_payment); ?></span>

		<h3 class="clean-header sky-blue-text">Envio</h3>
		<span class="dark-text text-lg"><?php echo e($_shipping); ?></span>

		<h3 class="clean-header sky-blue-text">Vendedor</h3>
		<span class="dark-text text-lg"><?php echo e($_name_entity_user_action); ?></span>
		<br>
		<span class="dark-text text-lg"><?php echo e($_name_user_action); ?></span>
		<br>
		<span class="dark-text text-lg"><?php echo e($_email_seller); ?></span>
		<br>
		<span class="dark-text text-lg"><?php echo e($_phones_seller); ?></span>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>