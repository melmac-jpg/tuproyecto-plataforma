<?php $__env->startSection('content'); ?>
	<p style="text-align:center">
		Tienes un acuerdo de negociación por revisar.

		<?php echo $__env->make('emails.calltoaction', ['label' => 'Ver acuerdo', 'action' => $_url_admin_institution, 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
	</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>