<?php $__env->startSection('content'); ?>
	<p>
		<h1><?php echo transtp('marketplace.purchase.mail.infoPurchase'); ?><h1>
		<br>
		<a href="<?php echo e($_url_product); ?>" target="_blank">
			<img src="<?php echo e($_image_product); ?>" alt="" style=" width: 70px; height: 70px;"/>
		</a>
		<br>
		<h4 class="clean-header sky-blue-text"><?php echo e($_name_product); ?></h4>

		<h3 class="clean-header sky-blue-text">Tipo De Pago</h3>
		<span class="dark-text text-lg"><?php echo e($_payment); ?></span>

		<div>
			<h3 class="clean-header sky-blue-text">Resumen Del Vendedor:</h3>
			<p style="text-align: justify">
				Los datos asociados al emprendedor/empresario son:
			</p>
			<ul>
				<li><span class="dark-text text-lg"><b>Nombre del vendeodr: </b></span> <?php echo e($_name_user_action); ?></li>
				<br>
				<li><span class="dark-text text-lg"><b>Correo electrónico: </b></span> <?php echo e($_email_seller); ?></li>
				<br>
				<li><span class="dark-text text-lg"><b>Número de contacto: </b></span> <?php echo e($_phones_seller); ?></li>
			</ul>
		</div>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>