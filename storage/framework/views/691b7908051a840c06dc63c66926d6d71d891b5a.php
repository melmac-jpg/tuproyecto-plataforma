<div class="row">
	<div class="small-10 small-centered columns">
		<div class="wrap-icon-confirm-purchase text-center">
			<span class="confirm-purchase-circle circle-reflex-bottom">
				<i class="mdi mdi-cash-multiple"></i>
			</span>
		</div>
		<div class="description-content text-center">
			<h5 class="thin-header sky-blue-text clean-header"><?php echo transtp('marketplace.paymentMethods'); ?></h5>
		</div>
	</div>
</div>

<div class="row">
	<div class="mobile-12 mobile-centered columns">
		
		<?php if(Request::has('payment_error')): ?>
			<div data-alert class="alert-box-tp alert" style="display:block">
				<i class="icon-alert"></i>
				<span><?php echo Request::get('payment_error'); ?></span>
				<a href="#" class="close">&times;</a>
			</div>
		<?php endif; ?>

		<?php echo Form::open(['route' => ['marketplace.compras.payment.update', TuProyecto::encryptSrcParams([$purchase->codigo_compra])], 'method' => 'put', 'data-abide' => '', 'id' => 'form-purchase-payment' ]); ?>


			<?php $__currentLoopData = App\TipoPago::getTypes(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<div class="row">
					<div class="small-12 columns text-center">
						<input name="payment" id="payment-<?php echo e($type->codigo_tipo_pago); ?>" type="radio" class="payment-type" value="<?php echo e($type->codigo_tipo_pago); ?>" checked>
						<label for="payment-<?php echo e($type->codigo_tipo_pago); ?>" class="">
							<span class="text-md dark-text lighter-text"><?php echo e($type->nombre_tipo_pago); ?> <span class="light-text"><?php echo e($type->descripcion_tipo_pago ? '('.$type->descripcion_tipo_pago.')' : ''); ?></span></span>
						</label>
						<?php if($type->codigo_tipo_pago == App\TipoPago::getTypePayment('voucher') || $type->codigo_tipo_pago == App\TipoPago::getTypePayment('voucher-aldea')): ?>
							<?php if(isset($totalvoucher)): ?> $<?php echo e(number_format($totalvoucher,0,',','.')); ?> <?php endif; ?>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			<div class="content-data-list content-data-products-purchase">
				<ul class="mobile-block-grid-1 browse-list-mask list-products-purchase adaptive-images">
					<li>
						<div class="item-wrap-list radius">
							<div class="row collapse col-equal-height">
								<div class="mobile-5 medium-4 columns">
									<div class="top-item-list no-border">
										<div class="item-thumb">
											<img src="<?php echo e($product->imagen_producto); ?>" title="<?php echo e($product->nombre_producto); ?>" alt="<?php echo e($product->nombre_producto); ?>">
										</div>
									</div>
								</div>
								<div class="mobile-7 medium-8 columns">
									<div class="content-item-list text-left">
										<h5 class="title-product-purchase sky-blue-text"><?php echo e($product->nombre_producto); ?></h5>
										<p class="desc-product-purchase text-md lighter-text dark-text ellipsis"><?php echo e($product->resumen_producto); ?></p>

										<div class="bottom-item-list no-border">
											<ul class="no-bullet options-bottom-item">
												<li>
                                                    <?php if(!is_null($purchase->descuento)): ?>
                                                        <span class="text-xlg dark-text heavy-text text-line-through">
                                                            $<?php echo e(number_format($purchase->valor_total_compra,2,',','.')); ?>

                                                        </span>
                                                        <br>
                                                        <span class="gray-light-text heavy-text text-xbg">
                                                            (-<?php echo e($purchase->porcentaje_descuento); ?>%)
                                                        </span>
                                                        <span class="gray-dark-text heavy-text text-xbg">
                                                            $<?php echo e(number_format($purchase->descuento,2,',','.')); ?>

                                                            <em class="gray-light-text text-xlg normal-text">iva incluido.</em>
                                                        </span>
                                                    <?php else: ?>    
                                                        <span class="text-xlg dark-text heavy-text">
                                                            $<?php echo e(number_format($purchase->valor_total_compra,2,',','.')); ?>

                                                            <em class="gray-light-text text-xlg normal-text">iva incluido.</em>
                                                        </span>
                                                    <?php endif; ?>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="row">
				<div class="mobile-12 small-12 tablet-offset-2 tablet-4 medium-3 medium-offset-3 columns">
					<a href="<?php echo e(route('marketplace.index')); ?>" title="Volver a catálogo" class="button medium sky-blue expand btn-shadow radius btn-lowerc">Volver a catálogo</a>
				</div>
				<div class="mobile-12 small-12 tablet-4 medium-3 columns end">
                    <?php if(isset($promotion_code) && !empty($promotion_code)): ?>
					    <input name="promotion_code" type="hidden" value="<?php echo e($promotion_code); ?>">
                    <?php endif; ?>
					<?php echo Form::submit('Continuar', ['class' => 'button medium sky-blue expand btn-shadow radius']); ?>

				</div>
			</div>
		<?php echo Form::close(); ?>

	</div>
</div>
