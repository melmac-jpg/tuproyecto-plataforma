{{--*/ var_dump(Session::all()); /*--}}
{{-- Alerts --}}
{{-- @if(Session::has('_conerror')) --}}
	<div data-alert class="alert-box-tp alert" style="display:block">
		<i class="icon-alert"></i>
		<span>{!! Session::get('_conerror') !!}</span>
		<a href="#" class="close">&times;</a>
	</div>
{{--  @endif --}}
<div class="row">
	<div class="small-10 small-centered columns">
		<div class="wrap-icon-confirm-purchase text-center">
			<span class="confirm-purchase-circle circle-reflex-bottom">
				<i class="mdi mdi-eye"></i>
			</span>
		</div>
		<div class="description-content text-center">
			<h5 class="thin-header sky-blue-text clean-header">Revisa detalladamente confirma</h5>
		</div>
	</div>
</div>

<hr class="no-margin">

<div class="row collapse">
	<div class="mobile-11 mobile-centered columns">
		{!! Form::open(['route' => ['marketplace.compras.confirm.update', TuProyecto::encryptSrcParams([$purchase->codigo_compra])], 'method' => 'put', 'data-abide' => '', 'id' => 'form-purchase-confirm' ]) !!}
			<ul class="list-chip-info list-detail-purchase">
				<li>
					<h5 class="sky-blue-text thin-header">
						<i class="mdi mdi-barcode mdi-36 vcenter secondary"></i>
						Producto
					</h5>
					<ul class="inline-list-grid products-detail-purchase">
						<li class="has-image">
							<img src="{{ $product->imagen_producto }}" title="{{ $product->nombre_producto }}" alt="{{ $product->nombre_producto }}" class="img-product-purchase">
						</li>
						<li>
							<span class="dark-text text-lg">{{ $product->nombre_producto }}</span>
							<br />
							<span class="light-text text-md">{{ $product->resumen_producto }}</span>
						</li>
					</ul>
				</li>
				<li>
					<h5 class="sky-blue-text thin-header">
						<i class="mdi mdi-package-variant mdi-36 vcenter secondary"></i>
						Envío
					</h5>
					<div>
						<span class="text-md dark-text lighter-text">{{ $shipping->nombre_tipo_envio }} <span class="light-text">{{ $shipping->descripcion_tipo_envio }}</span></span>
					</div>
				</li>
				<li>
					<h5 class="sky-blue-text thin-header">
						<i class="mdi mdi-cash-multiple mdi-36 vcenter secondary"></i>
						Pago
					</h5>
					<div>
						<span class="text-md dark-text lighter-text">{{ $payment->nombre_tipo_pago }} <span class="light-text">{{ $payment->descripcion_tipo_pago }}</span></span>
					</div>
				</li>
				<li>
					<h5 class="sky-blue-text thin-header">
						<i class="mdi mdi-tag-text-outline mdi-36 vcenter secondary"></i>
						Precio
					</h5>
					<table class="table-content">
						<tr>
							<td class="text-left dark-text bold-text">${{ $purchase->valor_total_compra }}</td>
							<td class="text-center dark-text bold-text">{{ $purchase->unidad_producto > 0 ? "$purchase->unidad_producto": ''}}</td>
							<td class="text-right dark-text bold-text">${{ $purchase->unidad_producto > 0 ? ($purchase->unidad_producto * $purchase->valor_total_compra): $purchase->valor_total_compra}}</td>
						</tr>
						<tr>
							<th class="text-left light-text">Unidad</th>
							<th class="text-center light-text">{{ $purchase->unidad_producto > 0 ? 'Cantidad': ''}}</th>
							<th class="text-right light-text">Total</th>
						</tr>
					</table>
				</li>
			</ul>
			<div class="row">
				<div class="small-12 tablet-4 tablet-centered columns">
					{!! Form::submit('Confirmar', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</div>
</div>
