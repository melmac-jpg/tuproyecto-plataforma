<div class="small-12 columns">
	<div class="row">
		{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-shipping'] ) !!}
			<div class="row">
				<div class="small-12 columns text-center">
					<span>Medios de pago</span>
				</div>
			</div>

			@foreach(App\TipoPago::getTypes() as $type)
				<div class="row">
					<div class="small-12 medium-6 medium-centered columns">
						<input name="shipping-type" type="radio" value="{{ $type->codigo_tipo_pago }}" checked="checked">
						<span class="text-xsm">{{ $type->nombre_tipo_pago }} {{ $type->descripcion_tipo_pago ? : '' }}</span>
					</div>
				</div>
			@endforeach
			<div class="row">
				<div class="small-12 columns">
					<img src="{{ $product->imagen_producto }}" title="{{ $product->nombre_producto }}" alt="{{ $product->nombre_producto }}" class="img size40">
					<span class="text-xsm">{{ $product->nombre_producto }}</span> <br>
					<span class="text-xsm">{{ $product->resumen_producto }}</span>	
				</div>
			</div>
			<div class="row">
				<div class="small-12 medium-6 medium-centered columns">
					{!! Form::submit('Continuar', ['class' => 'button medium sky-blue expand btn-shadow radius']) !!}
				</div>
			</div>
		{!! Form::close() !!}
	</div>
</div>