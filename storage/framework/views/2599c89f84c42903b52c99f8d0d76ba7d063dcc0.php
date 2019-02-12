<?php $__env->startSection('notification.content'); ?>

	
	<script type="text/template" id="notification-list-tpl">
		<div id="notification-content-main">
			<div class="row">
				<div class="small-12 columns">

					<div id="content-notification-list" class="content-notifications">
						<ul class="list-separator browse-list-notification notifications-list h-hollow-both">
							<!-- Render notifications list -->
						</ul>
						<?php echo $__env->make('public.noresults', ['message' => '<span class="text-lg">No tiene notificaciones</span>'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
					</div>

				</div>
			</div>
		</div>
	</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('core.notification.notification', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>