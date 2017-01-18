<div class="row">
	<div class="small-10 small-centered columns">
		<div class="wrap-icon-confirm-purchase text-center">
			<span class="confirm-purchase-circle circle-reflex-bottom">
				<i class="mdi mdi-cash-multiple"></i>
			</span>
		</div>
		<div class="description-content text-center">
			<h5 class="thin-header sky-blue-text clean-header">Medios de pago</h5>
		</div>
	</div>
</div>

<div class="row">
	<div class="mobile-12 mobile-centered columns">
		{!! Form::open(['route' => ['marketplace.compras.payment.update', TuProyecto::encryptSrcParams([$purchase->codigo_compra])], 'method' => 'put', 'data-abide' => '', 'id' => 'form-purchase-payment' ]) !!}

			@foreach(App\TipoPago::getTypes() as $type)
				<div class="row">
					<div class="small-12 columns text-center">
						<input name="payment-type" id="payment-type-{{ $type->codigo_tipo_pago }}" type="radio" class= "payment" value="{{ $type->codigo_tipo_pago }}" {{ session("payment_$purchase->codigo_compra") == $type->codigo_tipo_pago ? 'checked' : ''  }}>
						<label for="payment-type-{{ $type->codigo_tipo_pago }}" class="">
							<span class="text-md dark-text lighter-text">{{ $type->nombre_tipo_pago }} <span class="light-text">{{ $type->descripcion_tipo_pago ? '('.$type->descripcion_tipo_pago.')' : '' }}</span></span>
						</label>
						@if($type->codigo_tipo_pago == App\TipoPago::getTypePayment('voucher'))
							@if(isset($totalvoucher))
								{{ $totalvoucher}}
							@endif
						@endif
					</div>
				</div>
			@endforeach
			<div class="content-data-list content-data-products-purchase">
				<ul class="mobile-block-grid-1 browse-list-mask list-products-purchase adaptive-images">
					<li>
						<div class="item-wrap-list radius">
							<div class="row collapse col-equal-height">
								<div class="mobile-5 medium-4 columns">
									<div class="top-item-list no-border">
										<div class="item-thumb">
											<img src="{{ $product->imagen_producto }}" title="{{ $product->nombre_producto }}" alt="{{ $product->nombre_producto }}">
										</div>
									</div>
								</div>
								<div class="mobile-7 medium-8 columns">
									<div class="content-item-list text-left">
										<h5 class="title-product-purchase sky-blue-text">{{ $product->nombre_producto }}</h5>
										<p class="desc-product-purchase text-md lighter-text dark-text ellipsis">{{ $product->resumen_producto }}</p>

										<div class="bottom-item-list no-border">
											<ul class="no-bullet options-bottom-item">
												<li>
													<span class="text-xlg dark-text heavy-text">$ {{ $purchase->valor_total_compra }}</span>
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
				<div class="mobile-12 small-11 tablet-4 medium-3 tablet-centered columns">
					{!! Form::submit('Continuar', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</div>
</div>
