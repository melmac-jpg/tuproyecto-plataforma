
<li class="has-dropdown">
	<a href="#" class="has-icon-notify friendship-notify" data-options="align:bottom;is_hover:false;hover_timeout:0" data-dropdown="friendship-opt-notify">
		<span class="friendship-notify-quantity notify-quantity"><i class="mdi mdi-account-plus mdi-24"></i></span>
	</a>
	<div id="friendship-opt-notify" class="friendship-opt-notify content-notifications notification-layer-dropdown content medium radius" data-dropdown-content aria-autoclose="false" aria-hidden="true">
		<ul class="settings-top-notificication">
			<li class="text-left">
				<a href="<?php echo e(route('usuario.index')); ?>" class="text-sm gray-base-text thin-text">
					<i class="mdi mdi-magnify mdi-21 vcenter icon-btn"></i>
					<span>Buscar contactos</span>
				</a>
			</li>
		</ul>
		<?php echo $__env->make('public.noresults', ['message' => '<span class="text-md">No tienes solicitudes pendientes</span>'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<ul class="notifications-list list-inner-dropdown list-separator scroll-general-v">
			
		</ul>
		<ul class="settings-bottom-notificication">
			<li class="text-right">
				<a href="<?php echo e(route('usuario.index')); ?>" class="text-sm gray-base-text thin-text">Ver todas</a>
			</li>
		</ul>
	</div>
</li>
<li class="has-dropdown">
	<a href="#" class="has-icon-notify notification-notify" data-options="align:bottom;is_hover:false;hover_timeout:0" data-dropdown="notification-opt-notify">
		<span class="general-notify-quantity notify-quantity"><i class="mdi mdi-bell mdi-24"></i></span>
	</a>
	<div id="notification-opt-notify" class="notification-opt-notify content-notifications notification-layer-dropdown content medium radius" data-dropdown-content aria-autoclose="false" aria-hidden="true">
		
		<?php echo $__env->make('public.noresults', ['message' => '<span class="text-md">No tienes notificaciones</span>'], array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
		<ul class="notifications-list list-inner-dropdown list-separator scroll-general-v">
			
		</ul>
		<ul class="settings-bottom-notificication">
			<li class="text-right">
				<a href="<?php echo e(route('notificaciones.index')); ?>" class="text-sm gray-base-text thin-text">Ver todas</a>
			</li>
		</ul>
	</div>
</li>
