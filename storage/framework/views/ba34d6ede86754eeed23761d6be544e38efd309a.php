<?php $__env->startSection('content'); ?>
	<h1><?php echo transtp('marketplace.purchase.mail.titleMailConfirm'); ?><h1>
	<h3 class="clean-header sky-blue-text">Apreciado Proveedor,</h3>
	<p style="text-align: justify">
		Para la Corporación Ruta N es un gusto informarle sobre su selección, por parte de uno de nuestros beneficiarios,
		para la prestación del servicio: <b><?php echo e($_category_producto); ?></b>
	</p>
	<br><br>
	<img src="<?php echo e($_image_product); ?>" alt="" style=" width: 70px; height: 70px;"/>
	<h4 class="clean-header sky-blue-text"><?php echo e($_name_product); ?></h4>
	<div>
		<h3 class="clean-header sky-blue-text">Resumen Del Comprador:</h3>
		<p style="text-align: justify">
			Los datos asociados al emprendedor/empresario son:
		</p>
		<ul>
			<li><span class="dark-text text-lg"><b>Nombre del proyecto: </b></span> <?php echo e($_name_entity_user_action); ?></li>
			<br>
			
			<?php if($_type_entity == 61): ?>
				<li><span class="dark-text text-lg"><b>Identificación del proyecto: </span></b> <?php echo e($_identify_entity); ?></li>
				<br>
			<?php endif; ?>

			<li><span class="dark-text text-lg"><b>Correo electrónico: </b></span> <?php echo e($_email_purchaser); ?></li>
			<br>
			<li><span class="dark-text text-lg"><b>Número de contacto: </b></span> <?php echo e($_phones_purchaser); ?></li>
		</ul>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>