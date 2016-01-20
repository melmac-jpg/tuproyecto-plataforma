<div class="small-12 columns">
	<div class="row">
		{!! Form::open( ['action' => null, 'data-abide' => '', 'id' => 'form-purchase-shipping'] ) !!}
			<div class="row">
				<div class="small-12 columns text-center">
					<span>Formas de entrega</span>
				</div>
			</div>
			@foreach(App\TipoEnvio::getTypes() as $type)
				<div class="row">
					<div class="small-12 medium-6 medium-centered columns">
						<input name="shipping-type" type="radio" value="{{ $type->codigo_tipo_envio }}">
						<span class="text-xsm">{{ $type->nombre_tipo_envio }} {{ $type->descripcion_tipo_envio ? : '' }}</span>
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
