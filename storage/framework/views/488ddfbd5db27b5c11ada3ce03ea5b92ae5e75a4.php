<?php $__env->startSection('content'); ?>
<section id="pricing-wrapper">
	<section id="pricing-main">
		<div class="row">
			<div class="small-12 columns">
				<h4 class="pricing-title"><?php echo transtp('pricing.title'); ?></h4>

				<!-- pricing large devices -->
				<div class="pricing-large-devices">
					<div class="panel-content radius">					
						<div class="row collapse">
						<?php if(isset($plans) && count($plans) > 0): ?>
							<div class="small-8 columns">
								<h5 class="pricing-items-list-title">QUÉ OBTIENES</h5>
								<?php if(isset($advantages)): ?>
									<ul class="pricing-items-list">
										<?php $__currentLoopData = $advantages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $advantage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<li class="pricing-item"><?php echo e($advantage->descripcion_beneficio_plan); ?></li>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</ul>
								<?php endif; ?>
							</div>
							<div class="small-4 columns">
								<div class="row collapse">
									<?php if(isset($plans)): ?>
										<?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<div class="small-6 columns end">
												<div class="pricing-plans-boxes text-center radius <?php echo e($plan->plan_sugerido ? 'premium' : ''); ?>">
													<h6 class="pricing-plans-title"><?php echo e($plan->nombre_plan); ?></h6>
													<div class="pricing-plans-head">
														<b class="price-number"><?php echo e($plan->pago_plan ? "$$plan->precio_plan" : ($plan->texto_boton_plan ? "$plan->texto_boton_plan" : 'COMPRAR')); ?></b>
														<small class="plans-payment-annual text-xsm"><?php echo e($plan->descripcion_plan); ?></small>
													</div>
													<?php if(isset($advantages)): ?>
														<?php $items = $plan->items->pluck('codigo_beneficio_plan')->toArray(); ?>
														<?php $__currentLoopData = $advantages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $advantage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
															<div class="plans-checkbox">
																<i class="mdi plans-checkbox-icon <?php echo e(in_array($advantage->codigo_beneficio_plan, $items) ? 'mdi-check' : 'mdi-close'); ?> vcenter"></i>
															</div>
														<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
													<?php endif; ?>
													<a href="<?php echo e($plan->url_boton_plan ? $plan->url_boton_plan : route('comprar.index', ['suscription' => $plan->url_plan])); ?>" class="button tiny button-inst-secondary radius"><?php echo e($plan->texto_boton_plan ? "$plan->texto_boton_plan" : 'COMPRAR'); ?></a>
												</div>
											</div>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									<?php endif; ?>
								</div>
							</div>																																
						<?php else: ?>
							<div class="small-12 columns">
								<div class="text-center white-text block-vpadding-bottom">
									<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/colabora/bloqueo-100.png" />									
								</div>
								<h3 class="text-center price-number"><?php echo transtp('pricing.subtitle'); ?></h3>
							</div>
						<?php endif; ?>
						</div>					
					</div>					
				</div>

				<!-- pricing medium-small devices -->
				<div class="pricing-ms-devices">
					<div class="row">
						<div class="small-12 columns">
						<?php if(isset($plans) && count($plans) > 0): ?>
							<ul class="accordion accordion-pricing-plans" data-accordion>
								<?php if(isset($plans)): ?>
									<?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									  	<li class="accordion-navigation accordion-pricing-plans-item <?php echo e($plan->plan_sugerido ? 'premium' : ''); ?>">
									  		<a class="accordion-plan-anchor" href="#panel_<?php echo e($plan->codigo_plan); ?>">
												<ul class="accordion-plans-head-list">
													<li class="accordion-plans-head-item head-item-title">
														<div>
													    	<h6 class="accordion-plan-name"><?php echo e($plan->nombre_plan); ?></h6>
													    	<span class="accordion-plan-price-number right"><?php echo e($plan->pago_plan ? "$$plan->precio_plan" : ($plan->texto_boton_plan ? "$plan->texto_boton_plan" : 'COMPRAR')); ?></span>
													    	<h6 class="accordion-plan-text text-xsm"><?php echo e($plan->descripcion_plan); ?></h6>
														</div>

													</li>
													<li class="accordion-plans-head-item">
														<span class="accordion-plan-more">Ver más</span>
													</li>
												</ul>
											</a>
										    <div id="panel_<?php echo e($plan->codigo_plan); ?>" class="content accordion-pricing-content">
												<?php if(isset($advantages)): ?>
													<?php $items = $plan->items->pluck('codigo_beneficio_plan')->toArray(); ?>
													<ul class="accordion-plans-content-list">
													<?php $__currentLoopData = $advantages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $advantage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
														<li class="accordion-plans-content-item accordion-icon <?php echo e(in_array($advantage->codigo_beneficio_plan, $items) ? 'icon-check' : 'icon-close'); ?>"><?php echo e($advantage->descripcion_beneficio_plan); ?></li>
													<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
													</ul>
													<a href="<?php echo e($plan->url_boton_plan ? $plan->url_boton_plan : route('comprar.index', ['suscription' => $plan->url_plan])); ?>" class="button xmedium button-inst-secondary radius expand"><?php echo e($plan->texto_boton_plan ? "$plan->texto_boton_plan" : 'COMPRAR'); ?></a>
												<?php endif; ?>
										    </div>
									  	</li>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								<?php endif; ?>
							</ul>
						<?php else: ?>
							<div class="text-center white-text block-vpadding-bottom">
								<img src="https://s3-us-west-2.amazonaws.com/static.tuproyecto.com/images/institutions/colabora/bloqueo-100.png" />									
							</div>
							<h3 class="text-center price-number"><?php echo transtp('pricing.subtitle'); ?></h3>
						<?php endif; ?>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.core.layout', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>