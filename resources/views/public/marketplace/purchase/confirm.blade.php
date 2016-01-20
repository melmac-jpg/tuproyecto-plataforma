<div class="small-12 columns">
	<div class="row">
		{!! Form::open(['route' => ['marketplace.compras.confirm.update', TuProyecto::encryptSrcParams([$purchase->codigo_compra])], 'method' => 'put', 'data-abide' => '', 'id' => 'form-purchase-confirm' ]) !!}
			<div class="row">
				<div class="small-12 columns text-center">
					<span>Revisa y confirma</span>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<img src="{{ $product->imagen_producto }}" title="{{ $product->nombre_producto }}" alt="{{ $product->nombre_producto }}" class="img size40">
					<span class="text-xsm">{{ $product->nombre_producto }}</span> <br>
					<span class="text-xsm">{{ $product->resumen_producto }}</span>	
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<span class="text-xsm">{{ $shipping->nombre_tipo_envio }} {{ $shipping->descripcion_tipo_envio ? : '' }}</span>
				</div>
			</div>
			<div class="row">
				<div class="small-12 columns">
					<span class="text-xsm">{{ $payment->nombre_tipo_pago }} {{ $payment->descripcion_tipo_pago ? : '' }}</span>
				</div>
			</div>
			<div class="row">
				<div class="small-12 medium-6 medium-centered columns">
					{!! Form::submit('Confirmar', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</div>
</div>