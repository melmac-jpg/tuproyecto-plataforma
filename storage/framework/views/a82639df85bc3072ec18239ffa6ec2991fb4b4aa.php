<?php $__env->startSection('content'); ?>

	<p style="text-align:center">
		<!-- El usuario <?php echo e($_owner_mail); ?> creó <?php echo e($_title); ?>  -->
		<?php echo e(transtp('mentoring.emails.discution', ['owner_mail' => $_owner_mail, 'title' => $_title])); ?>

	</p>

	<?php echo $__env->make('emails.calltoaction', ['label' => 'Ver proceso', 'action' => "$url_discusion", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>