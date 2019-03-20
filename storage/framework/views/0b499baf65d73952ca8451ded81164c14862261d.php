<?php $__env->startSection('marketplace.content'); ?>

	<div id="content-purchase-marketplace">
		<div class="row">
			<div class="small-12 columns">

				<div class="panel-purchase-marketplace panel-content">
					
					<?php if($errors->purchase->first()): ?>
						<div data-alert class="alert-box-tp alert" style="display:block">
							<i class="icon-alert"></i>
							<span><?php echo e($errors->purchase->first()); ?></span>
							<a href="#" class="close">&times;</a>
						</div>
					<?php endif; ?>	
					<div id="purchase-submenu-tabs">
						
						<ul id="purchase-tabs-filter" class="tabs-sub-nav tabs-route inline-list-grid" data-tab-init="is_hover:false">
							<li class="tab-title payment <?php echo e(in_array($action, ['shipping','payment','confirm']) ? 'active' : ''); ?>">
								<a href="<?php echo e(route('marketplace.compras.shipping.edit', ['shipping' => TuProyecto::encryptSrcParams([$purchase->codigo_compra])])); ?>" title="Envío" aria-controls="shipping-purchase">Envío</a>
							</li>
							<li class="tab-title <?php echo e(in_array($action, ['payment','confirm']) ? 'active' : ''); ?>">
								<a href="<?php echo e(route('marketplace.compras.payment.edit', ['payment' => TuProyecto::encryptSrcParams([$purchase->codigo_compra])])); ?>" title="Pago" aria-controls="payment-purchase">Pago</a>
							</li>
							<li class="tab-title <?php echo e(in_array($action, ['confirm']) ? 'active' : ''); ?>">
								<a href="<?php echo e(route('marketplace.compras.confirm.edit', ['confirm' => TuProyecto::encryptSrcParams([$purchase->codigo_compra])])); ?>" title="Revisa y confirma" aria-controls="confirm-purchase">Revisa y confirma</a>
							</li>
						</ul>
					</div>

					<div class="tabs-content section-content-purchase">
						<section class="content active" id="<?php echo e($action); ?>-purchase">
							
							<?php echo $__env->make("public/marketplace/purchase/$action", array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
						</section>
					</div>
				</div>

			</div>
		</div>
	</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('public.marketplace.marketplace', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>