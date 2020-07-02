<?php $__env->startSection('content'); ?>
	<p style="text-align:justify">
		Se agendo una reunion, ingresa
	</p>
	
	<?php echo $__env->make('emails.calltoaction', ['label' => (isset($label_action) ? $label_action : 'Conectarse'), 'action' => "$_url", 'color' => $_inst_color], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>